<?php

namespace App\Services\Admin;

use App\Models\Fee;
use App\Models\Brand;
use App\Models\Company;
use App\Models\BusinessType;
use App\Traits\HasBasicCrud;
use App\Traits\HasFileUpload;
use App\Traits\HasBasicSearch;
use App\Traits\HasFormatPhone;
use App\Traits\Http\HasHttpResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\Pagination\LengthAwarePaginator;

class BrandService
{
    use HasBasicCrud, HasHttpResponse, HasBasicSearch, HasFileUpload, HasFormatPhone;

    protected $model;

    protected $company;

    public function __construct(Brand $brand, Company $company)
    {
        $this->model = $brand;

        $this->company = $company;

        $this->setModel($brand);
    }

    public function searchBrand(array $relation = [], int $perPage = 10, ?string $query = null, array $searchableColumns = [], string $uuid): LengthAwarePaginator
    {
        $company = $this->company->where('uuid', $uuid)->first();

        $queryBuilder = $this->model->with($relation)->where('company_id', $company->id);

        if (!empty($query) && !empty($searchableColumns)) {
            $queryBuilder->where(function ($q) use ($query, $searchableColumns) {
                foreach ($searchableColumns as $column) {
                    $q->orWhere($column, 'like', '%' . $query . '%');
                }
            });
        }

        return $queryBuilder->latest()->paginate($perPage);
    }

    public function createBrand(array $data, string $uuid)
    {
        $company = $this->company->where('uuid', $uuid)->first();
        $this->handleResourceNotExist($company);

        $data['company_id'] = $company->id;
        $data['user_id'] = $company->user_id;
        $data['approval'] = 'approve';
        $data['contact'] = $this->formatPhoneNumber($data['pic_contact'], $data['pic_country_code']);
        $data['pic_contact'] = $data['contact'];

        $businessType = BusinessType::find($data['business_type_id']);
        $this->handleFee($company, $businessType->name, 'event'); // Handle fee untuk Event Organizer
        // $this->handleFee($company, $businessType->name, 'tour'); // Handle fee untuk Tour Organizer

        // Sesuaikan role
        $brands = $this->model->where('company_id', $company->id)->get();
        $this->adjustRoles($company, $brands);

        $data = $this->handleImage($data, $this->model, $company);

        return $this->model->create($data);
    }

    public function updateBrand(string $uuid, array $data)
    {
        $brand = $this->findByUuid($uuid);

        $data['contact'] = $this->formatPhoneNumber($data['pic_contact'], $data['pic_country_code']);
        $data['pic_contact'] = $data['contact'];
        $data['user_id'] = $brand->company->user_id;

        $businessType = BusinessType::find($data['business_type_id']);
        $this->handleFee($brand->company, $businessType->name, 'event');
        // $this->handleFee($brand->company, $businessType->name, 'tour');

        $data = $this->handleImage($data, $this->model, $brand->company, $brand->image);

        $brand->update($data);

        // Sesuaikan role setelah update
        $brands = $this->model->where('company_id', $brand->company_id)->get();
        $this->adjustRoles($brand->company, $brands);

        return $brand;
    }

    public function updateBrandStatus(string $uuid)
    {
        $brand = $this->findByUuid($uuid);

        $brand->is_active = !$brand->is_active;

        $brand->save();
    }

    // Fungsi tambahan untuk menangani role
    private function adjustRoles($company, $brands)
    {
        // Cek jika ada brand dengan business type Event Organizer atau Tour Organizer
        $hasEventOrganizer = $brands->contains(function ($brand) {
            return $brand->businessType->name === 'Event Organizer';
        });

        $hasTourOrganizer = $brands->contains(function ($brand) {
            return $brand->businessType->name === 'Tour Organizer';
        });

        // Tentukan role berdasarkan keberadaan business type
        $companyAccountRoles = ['Company'];
        $userRoles = ['User', 'Owner'];

        if ($hasEventOrganizer && $hasTourOrganizer) {
            $companyAccountRoles[] = 'Management Event Company';
            $companyAccountRoles[] = 'Management Tour Company';
            $userRoles[] = 'Management Event Company';
            $userRoles[] = 'Management Tour Company';
        } elseif ($hasEventOrganizer) {
            $companyAccountRoles[] = 'Management Event Company';
            $userRoles[] = 'Management Event Company';
        } elseif ($hasTourOrganizer) {
            $companyAccountRoles[] = 'Management Tour Company';
            $userRoles[] = 'Management Tour Company';
        }

        // Update roles
        $company->companyAccount->syncRoles($companyAccountRoles);
        $company->user->syncRoles($userRoles);
    }

    // Fungsi untuk menyimpan file gambar
    private function handleImage($data, $model, $company, $existingFile = null)
    {
        if (isset($data['image'])) {
            $file = $data['image'];

            if ($existingFile) {
                Storage::delete($existingFile);
            }

            $filePaths = $this->storeFiles([$file], 'image', $model);

            $data['file_path'] = $filePaths[0];
            $data['image'] = $data['file_path'];

            $company->companyAccount->userDetail->update([
                'image' => $data['image']
            ]);
        }

        return $data;
    }

    // Fungsi untuk menangani fee berdasarkan tipe bisnis
    private function handleFee($company, $businessTypeName, $feeType)
    {
        $fee = Fee::where('type', $feeType)->where('is_default', true)->first();

        if ($businessTypeName === 'Event Organizer' && !$company->fee_event_id) {
            $company->update(['fee_event_id' => $fee->id]);
        } elseif ($businessTypeName === 'Tour Organizer' && !$company->fee_tour_id) {
            $company->update(['fee_tour_id' => $fee->id]);
        }
    }
}
