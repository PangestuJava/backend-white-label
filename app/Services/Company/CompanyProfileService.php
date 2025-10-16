<?php

namespace App\Services\Company;

use Exception;
use App\Models\User;
use App\Models\Company;
use App\Models\UserPassword;
use App\Traits\HasBasicCrud;
use App\Traits\HasFileUpload;
use App\Traits\HasHashedPassword;
use Illuminate\Support\Facades\DB;
use App\Traits\Http\HasHttpResponse;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

/**
 * Class CompanyProfileService.
 */
class CompanyProfileService
{
    use HasBasicCrud, HasHttpResponse, HasFileUpload, HasHashedPassword;

    protected $model;

    protected $user;

    public function __construct(Company $company, User $user)
    {
        $this->model = $company;

        $this->user = $user;
    }

    public function updateCompany(array $data, string $uuid)
    {
        try {
            DB::beginTransaction();

            // Ambil data perusahaan berdasarkan UUID
            $company = $this->findByUuidWithRelation($uuid, ['user', 'user.userDetail', 'businessType', 'feeEvent']);

            $data = $this->processFileUploads($data, $company);

            // Update data perusahaan
            $company->update($data);

            DB::commit();

            return $company;
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception('Failed to update company: ' . $e->getMessage());
        }
    }

    public function changePassword(string $uuid, array $data)
    {
        $user = $this->user->where('uuid', $uuid)->first();
        $userPasswords = UserPassword::where('user_id', $user->id)->get();

        $this->handleResourceNotExist($user);

        foreach ($userPasswords as $userPassword) {
            if (Hash::check($data['password'], $userPassword->password)) {
                throw ValidationException::withMessages([
                    'password' => ['The new password must be different from your previous passwords.'],
                ]);
            }
        }

        if (isset($data['password'])) {
            UserPassword::create([
                'user_id' => $user->id,
                'password' => $data['password']
            ]);
        }

        return $user;
    }

    /**
     * Handle file uploads and return updated data.
     *
     * @param array $data
     * @return array
     */
    private function processFileUploads(array $data, $model = null): array
    {
        $fileFields = [
            'image',
            'nib',
            'business_license',
            'npwp',
            'deed_of_establishment',
            'bank_book',
        ];

        foreach ($fileFields as $field) {
            if (isset($data[$field])) {
                // Hapus file lama jika sedang update
                if ($model && $model->{$field}) {
                    if (!is_null($model->$field) && Storage::exists($model->{$field})) {
                        Storage::delete($model->{$field});
                    }
                }

                // Simpan file baru
                $filePaths = $this->storeFiles([$data[$field]], $field, $this->model);

                $data[$field] = $filePaths[0];
            } else if ($model) {
                // Jika tidak ada file baru, gunakan file lama (untuk update)
                $data[$field] = $model->{$field};
            }
        }

        return $data;
    }
}
