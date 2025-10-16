<?php

namespace App\Services\Admin;

use App\Models\User;
use App\Models\UserDetail;
use App\Models\UserPassword;
use App\Traits\HasBasicCrud;
use App\Traits\HasFileUpload;
use App\Traits\HasHashedPassword;
use App\Traits\Http\HasHttpResponse;
use Illuminate\Support\Facades\Storage;

class ProfileService
{
    use HasBasicCrud, HasHttpResponse, HasFileUpload, HasHashedPassword;

    protected $model;

    public function __construct(User $user, UserDetail $userDetail, UserPassword $userPassword)
    {
        $this->model = $user;

        $this->setModel($user, $userDetail);

        $this->setPassword($user, $userPassword);
    }

    public function updateProfileWithFile(string $uuid, array $data, string $foreignKeyName, string $fieldFileName)
    {
        $parentModel = $this->findByUuidParent($uuid);

        $this->handleResourceNotExist($parentModel);

        $parentData = [
            'username' => $data['username'],
            'email' => $data['email']
        ];
        $parentModel->update($parentData);

        $relationModel = $this->relationModel::where($foreignKeyName, $parentModel->id)->firstOrFail();

        $relationData = [
            'first_name' => $data['first_name'],
            'middle_name' => $data['middle_name'],
            'last_name' => $data['last_name'],
            'phone' => $data['phone'],
            'gender' => $data['gender'],
            'birth_date' => $data['birth_date'],
            'country' => $data['country'],
            'city' => $data['city'],
        ];

        // Jika ada file gambar yang diunggah
        if (isset($data[$fieldFileName])) {
            $files = $data[$fieldFileName];

            if ($relationModel->{$fieldFileName}) {
                Storage::delete($relationModel->{$fieldFileName});
            }

            $filePaths = $this->storeFiles([$files], $fieldFileName, $this->relationModel);

            $data[$fieldFileName] = $filePaths[0];

            $relationData['image'] = $data[$fieldFileName];
        }

        $relationModel->update($relationData);


        return $parentModel;
    }
}
