<?php

namespace App\Services\Admin;

use App\Models\Company;
use App\Models\Product;
use App\Models\MediaProduct;
use App\Traits\HasBasicCrud;
use App\Traits\HasFileUpload;
use App\Traits\HasBasicSearch;
use Illuminate\Support\Facades\DB;
use App\Traits\Http\HasHttpResponse;
use Illuminate\Support\Facades\Storage;

/**
 * Class ProductService.
 */
class ProductService
{
    use HasBasicCrud, HasHttpResponse, HasBasicSearch, HasFileUpload;

    protected $model;

    protected $relationModel;

    protected $company;

    public function __construct(Product $product, MediaProduct $mediaProduct, Company $company)
    {
        $this->model = $product;

        $this->relationModel = $mediaProduct;

        $this->company = $company;

        $this->setModel($product, $mediaProduct);
    }

    public function searchProducts(string $uuid, int $perPage = 10, ?string $query, array $searchableColumns = [])
    {
        $company = $this->company->where('uuid', $uuid)->first();

        $this->handleResourceNotExist($company);
        $queryBuilder = $this->model->where('company_id', $company->id);

        if (!empty($query) && !empty($searchableColumns)) {
            $queryBuilder->where(function ($q) use ($query, $searchableColumns) {
                foreach ($searchableColumns as $column) {
                    $q->orWhere($column, 'like', '%' . $query . '%');
                }
            });
        }

        $queryBuilder->orderBy('created_at', 'desc');

        return $queryBuilder->paginate($perPage);
    }

    public function storeProduct(array $data, $uuid)
    {
        $company = $this->company->where('uuid', $uuid)->firstOrFail();

        // dd($data, $company);
        DB::beginTransaction();
        try {
            $product = $this->model->create(
                [
                    'company_id' => $company->id,
                    'product_category_id' => $data['product_category_id'],
                    'name' => $data['name'],
                    'price' => $data['price'],
                    'description' => $data['description'],
                    'status' => 'approve',
                    'is_active' => true
                ]
            );

            $images = $data['image'];
            unset($data['image']);

            if (isset($images) && is_array($images)) {
                $filePaths = $this->storeFiles($images, 'image', $this->relationModel);

                foreach ($filePaths as $filePath) {
                    $this->relationModel->create([
                        'product_id' => $product->id,
                        'image' => $filePath,
                    ]);
                }
            }

            DB::commit();

            return $product;
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function updateProduct(array $data, string $uuid)
    {
        $product = $this->model->where('uuid', $uuid)->first();

        DB::beginTransaction();

        try {

            $product->update($data);

            if (isset($data['image']) && is_array($data['image'])) {
                $files = $data['image'];

                $filePaths = $this->storeFiles($files, 'image', $this->relationModel);

                foreach ($filePaths as $filePath) {
                    $this->relationModel->create([
                        'product_id' => $product->id,
                        'image' => $filePath
                    ]);
                }
            }

            if (isset($data['image_trash']) && is_array($data['image_trash'])) {
                $imagesToDelete = $this->relationModel->whereIn('id', $data['image_trash'])->get();

                foreach ($imagesToDelete as $image) {
                    Storage::delete($image->image);
                    $image->delete();
                }
            }

            DB::commit();

            return $product;
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function updateProductStatus(string $uuid)
    {
        $product = $this->model->where('uuid', $uuid)->first();

        $this->handleResourceNotExist($product);

        $product->is_active = !$product->is_active;

        $product->save();
    }

    public function updateProductStatusCheck(array $data, string $uuid)
    {
        $product = $this->model->where('uuid', $uuid)->first();

        $this->handleResourceNotExist($product);

        $product->update($data);
    }

    public function destroyProduct($uuid)
    {
        $product = $this->destroyWithFileMultipleUuid($uuid, 'product_id', 'image');

        return $product;
    }
}
