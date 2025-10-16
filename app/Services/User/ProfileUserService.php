<?php

namespace App\Services\User;

use App\Models\User;
use App\Models\UserDetail;
use App\Models\UserHasReference;
use App\Models\UserPassword;
use App\Traits\HasBasicCrud;
use App\Traits\HasFileUpload;
use App\Traits\HasHashedPassword;
use App\Traits\Http\HasHttpResponse;
use Illuminate\Support\Facades\Storage;


class ProfileUserService
{
    use HasBasicCrud, HasHttpResponse, HasFileUpload, HasHashedPassword;

    protected $model, $userHasReferenceModel;

    public function __construct(User $user, UserDetail $userDetail, UserPassword $userPassword, UserHasReference $userHasReference)
    {
        $this->model = $user;

        $this->setModel($user, $userDetail);

        $this->setPassword($user, $userPassword);

        $this->userHasReferenceModel = $userHasReference;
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
            'profession_id' => $data['profession'],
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

    public function updateReference(string $uuid, array $data)
    {
        $parentModel = $this->findByUuidParent($uuid);

        $relationModel = $this->relationModel::where('user_id', $parentModel->id)->firstOrFail();

        // Mengambil semua topic_reference yang ada di database untuk user_detail ini
        $existingReferences = $relationModel->userHasReferences()->pluck('topic_reference_id');

        // Proses untuk mengupdate atau menghapus referensi
        foreach ($existingReferences as $existingReference) {
            if (!in_array($existingReference, $data['reference'])) {
                // Jika topic_reference tidak ada dalam data yang dikirim, hapus dari database
                $this->userHasReferenceModel
                    ->where('user_detail_id', $relationModel->id)
                    ->where('topic_reference_id', $existingReference)
                    ->delete();
            }
        }

        // Filter referensi untuk menghapus nilai null atau kosong
        $referencesToUpdate = array_filter($data['reference'], function ($reference) {
            return !is_null($reference) && $reference !== '';
        });

        foreach ($referencesToUpdate as $reference) {
            $this->userHasReferenceModel->updateOrCreate(
                [
                    'user_detail_id' => $relationModel->id,
                    'topic_reference_id' => $reference
                ],
                ['reference' => $reference]
            );
        }

        return $parentModel;
    }
}
