<?php

namespace App\Services\Admin;

use Exception;
use App\Models\User;
use App\Models\Company;
use App\Models\UserDetail;
use Illuminate\Support\Str;
use App\Models\UserPassword;
use App\Traits\HasBasicCrud;
use App\Traits\HasFileUpload;
use App\Jobs\SendAccountEmail;
use App\Traits\HasBasicSearch;
use App\Traits\HasFormatPhone;
use Illuminate\Support\Facades\DB;
use App\Traits\Http\HasHttpResponse;
use Illuminate\Support\Facades\Storage;

/**
 * Class CompanyService.
 */
class CompanyService
{
    use HasBasicCrud, HasHttpResponse, HasBasicSearch, HasFileUpload, HasFormatPhone;

    protected $model;

    protected $user;

    public function __construct(Company $company, User $user)
    {
        $this->model = $company;

        $this->user = $user;
    }

    public function createCompany(array $data)
    {
        $password = Str::random(8);

        try {
            DB::beginTransaction();

            // Handle owner user
            $user = $this->handleOwnerUser($data, $password);
            $data['user_id'] = $user->id;
            $data['approval'] = 'approve';
            $data['is_active'] = true;

            // Handle company user
            $this->handleCompanyUser($data, $password);

            // Process file uploads
            $data = $this->processFileUploads($data);

            $data['pic_contact'] = $this->formatPhoneNumber($data['pic_contact'], $data['pic_country_code']);

            // Create company
            $company = $this->model->create($data);

            DB::commit();

            return $company;
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception('Failed to create company: ' . $e->getMessage());
        }
    }

    public function updateCompany(array $data, string $uuid)
    {
        try {
            DB::beginTransaction();

            $company = $this->findByUuidWithRelation($uuid, ['user', 'user.userDetail', 'businessType', 'feeEvent']);

            $data['pic_contact'] = $this->formatPhoneNumber($data['pic_contact'], $data['pic_country_code']);

            // Process file uploads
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

    public function destroyCompany(string $uuid)
    {
        try {
            DB::beginTransaction();

            // Cari data perusahaan berdasarkan ID
            $company = $this->findByUuidWithRelation($uuid, ['user', 'user.userDetail', 'businessType', 'feeEvent']);

            // Daftar field yang menyimpan file
            $fileFields = ['image', 'nib', 'business_license', 'npwp', 'deed_of_establishment', 'bank_book'];

            // Hapus file yang terkait
            foreach ($fileFields as $field) {
                if (!is_null($company->$field) && Storage::exists($company->{$field})) {
                    Storage::delete($company->{$field});
                }
            }

            // Hapus data perusahaan
            $company->delete();

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Company deleted successfully.',
            ], 200);
        } catch (Exception $e) {
            DB::rollBack();

            throw new Exception('Failed to create company: ' . $e->getMessage());
        }
    }

    // Method untuk handle owner user
    protected function handleOwnerUser(array $data, string $password)
    {
        $user = $this->user->where('email', $data['owner_email'])->first();

        if (!$user) {
            $userData = $this->prepareUserData($data['owner_name'], $password, [
                'email' => $data['owner_email'],
                'phone' => $data['owner_phone_number'],
            ]);
            $userData['phone'] = $this->formatPhoneNumber($data['owner_phone_number'], $data['owner_country_code']);
            $user = $this->user->create($userData);

            $this->createUserDetail($user, $data['owner_name'], $userData['phone'], $data['owner_country_code']);
            $this->storeUserPassword($user->id, $password);

            SendAccountEmail::dispatch($user, $password);
        }

        $user->assignRole(['User', 'Owner']);

        return $user;
    }

    // Method untuk handle company user
    protected function handleCompanyUser(array &$data, string $password)
    {
        $companyUserData = $this->prepareUserData($data['name'], $password, [
            'email' => $data['company_email'],
            'phone' => $data['company_phone_number'],
            'is_company' => true,
        ]);

        $companyUserData['phone'] = $this->formatPhoneNumber($companyUserData['phone'], $data['company_country_code']);

        $companyUser = $this->user->create($companyUserData);
        $companyUser->assignRole(['Company']);

        $this->createUserDetail($companyUser, $data['name'], $companyUserData['phone'], $data['company_country_code']);
        $this->storeUserPassword($companyUser->id, $password);

        SendAccountEmail::dispatch($companyUser, $password);

        $data['company_account_id'] = $companyUser->id;
    }

    // Method untuk membuat UserDetail
    protected function createUserDetail($user, $name, $phone, $countryCode)
    {
        UserDetail::create([
            'user_id' => $user->id,
            'first_name' => $name,
            'phone' => $phone,
            'country_code' => $countryCode,
        ]);
    }

    // Method untuk menyimpan password user
    protected function storeUserPassword($userId, $password)
    {
        UserPassword::create([
            'user_id' => $userId,
            'password' => bcrypt($password),
        ]);
    }

    /**
     * Prepare user data for creation.
     *
     * @param string $name
     * @param string $password
     * @param array $extraData
     * @return array
     */
    private function prepareUserData(string $name, string $password, array $extraData = []): array
    {
        $nameParts = explode(' ', trim($name));
        $firstName = strtolower($nameParts[0]);
        $middleName = count($nameParts) > 2 ? strtolower($nameParts[1][0]) : '';
        $lastName = count($nameParts) > 1 ? strtolower(end($nameParts)) : '';
        $usernameBase = $middleName
            ? "{$firstName}{$middleName}{$lastName}"
            : "{$firstName}{$lastName}";

        $username = $usernameBase;
        $counter = 1;
        while ($this->user->where('username', $username)->exists()) {
            $username = "{$usernameBase}{$counter}";
            $counter++;
        }

        return array_merge([
            'username' => $username,
            'password' => bcrypt($password),
        ], $extraData);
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
            'contract',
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
