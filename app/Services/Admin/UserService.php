<?php

namespace App\Services\Admin;

use App\Models\User;
use App\Models\UserDetail;
use Illuminate\Support\Str;
use App\Models\UserPassword;
use App\Traits\HasBasicCrud;
use App\Traits\HasFileUpload;
use App\Traits\HasBasicSearch;
use Illuminate\Support\Facades\DB;
use App\Jobs\SendResetPasswordEmail;
use App\Traits\Http\HasHttpResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\Pagination\LengthAwarePaginator;

/**
 * Class UserService.
 */
class UserService
{
    use HasBasicCrud, HasHttpResponse, HasFileUpload, HasBasicSearch;

    protected $model;

    protected $userDetail;

    protected $userPasswords;

    public function __construct(User $user, UserDetail $userDetail, UserPassword $userPassword)
    {
        $this->model = $user;

        $this->userDetail = $userDetail;

        $this->userPasswords = $userPassword;
    }

    public function searchUser(array $relation = [], int $perPage, ?string $query = null, array $searchableColumns = [], array $data): LengthAwarePaginator
    {
        $queryBuilder = $this->model->with($relation)->where('is_admin', $data['is_admin'])->where('is_company', $data['is_company'])->where('id', '!=', auth()->id())->where('id', '!=', 1);

        if (!empty($query) && !empty($searchableColumns)) {
            $queryBuilder->where(function ($q) use ($query, $searchableColumns) {
                foreach ($searchableColumns as $column) {
                    $q->orWhere($column, 'like', '%' . $query . '%');
                }
            });
        }

        return $queryBuilder->latest()->paginate($perPage);
    }

    public function createWithFileUploadUser(array $data, string $fieldFileName)
    {
        return $this->handleResult(function () use ($data, $fieldFileName) {
            $randomPassword = Str::random(10);

            // Create the user
            $user = $this->model->create([
                'email' => $data['email'],
                'username' => $data['username'],
                'is_admin' => true
            ]);

            if (isset($data[$fieldFileName])) {
                $data[$fieldFileName] = $this->checkFile($data, $fieldFileName);
            } else {
                $data[$fieldFileName] = 'https://ui-avatars.com/api/?background=random&name=' . $data['first_name'] . '+' . $data['last_name'];
            }

            // Create relation model entry
            $userDetail = $this->userDetail->create([
                'user_id' => $user->id,
                'first_name' => $data['first_name'],
                'middle_name' => $data['middle_name'] ?? null,
                'last_name' => $data['last_name'] ?? null,
                'phone' => $data['phone'],
                'gender' => $data['gender'],
                'birth_date' => $data['birth_date'],
                'country' => $data['country'],
                'image' => $data[$fieldFileName],
                'is_admin' => 1
            ]);

            // Assign role to the user
            $user->assignRole($data['role']);

            // Store the password in userPassword model
            $this->userPasswords->create([
                'user_id' => $user->id,
                'password' => bcrypt($randomPassword)
            ]);

            // Attach password to the user object
            $user->password_plain = $randomPassword;

            return [
                'user' => $user,
                'user_detail' => $userDetail
            ];
        });
    }

    public function updateWithFileUploadUser(array $data, string $uuid, string $fieldFileName)
    {
        return $this->handleResult(function () use ($data, $uuid, $fieldFileName) {
            // Find the user
            $user = $this->findByUuid($uuid);

            $userDetail = $this->userDetail->where('user_id', $user->id)->first();

            // Update the user
            $user->update($data);

            if (isset($data[$fieldFileName])) {
                $data[$fieldFileName] = $this->checkFile($data, $fieldFileName, $userDetail);
            }

            // Update relation model entry
            $userDetail->update([
                'first_name' => $data['first_name'],
                'middle_name' => $data['middle_name'] ?? null,
                'last_name' => $data['last_name'] ?? null,
                'phone' => $data['phone'],
                'gender' => $data['gender'],
                'birth_date' => $data['birth_date'],
                'country' => $data['country'],
                'image' => $data[$fieldFileName] ?? $userDetail->image
            ]);

            // Assign role to the user
            $user->syncRoles([$data['role']]);

            return [
                'user' => $user,
                'user_detail' => $userDetail
            ];
        });
    }

    public function deleteWithFileUploadUser(string $uuid, string $fieldFileName)
    {
        return $this->handleResult(function () use ($uuid, $fieldFileName) {
            // Find the user
            $user = $this->findByUuid($uuid);

            $userDetail = $this->userDetail->where('user_id', $user->id)->first();

            $this->handleResourceNotExist($userDetail);

            if (!is_null($userDetail->$fieldFileName) && Storage::exists($userDetail->$fieldFileName)) {
                Storage::delete($userDetail->$fieldFileName);
            }

            $user->delete();
        });
    }

    public function resetPassword(string $uuid)
    {
        return $this->handleResult(function () use ($uuid) {
            // Find the user
            $user = $this->findByUuid($uuid);

            // Generate a random password
            $randomPassword = Str::random(10);

            // Update the password in userPassword model
            $this->userPasswords->create([
                'user_id' => $user->id,
                'password' => bcrypt($randomPassword)
            ]);

            // Dispatch email job to queue
            SendResetPasswordEmail::dispatch($user, $randomPassword);

            // Attach the plain password to the user object
            $user->password_plain = $randomPassword;

            // Return the new password as JSON response
            return ['new_password' => $randomPassword];
        });
    }

    protected function handleResult(callable $callback)
    {
        DB::beginTransaction();

        try {
            $result = $callback();
            DB::commit();
            return $result;
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function checkFile(array $data, string $fieldFileName, $modelName = null)
    {
        if (isset($data[$fieldFileName])) {
            $file = $data[$fieldFileName];

            if ($modelName && $modelName->{$fieldFileName}) {
                Storage::delete($modelName->{$fieldFileName});
            }

            $filePaths = $this->storeFiles([$file], $fieldFileName, $this->userDetail);
            $data[$fieldFileName] = $filePaths[0];
        }

        return $data[$fieldFileName] ?? null;
    }
}
