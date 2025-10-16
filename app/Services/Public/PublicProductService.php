<?php

namespace App\Services\Public;

use App\Models\Company;
use App\Models\Product;
use App\Models\MediaProduct;
use App\Traits\HasBasicCrud;
use App\Traits\HasFileUpload;
use App\Traits\HasBasicSearch;
use App\Traits\Http\HasHttpResponse;

/**
 * Class PublicProductService.
 */
class PublicProductService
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
    }

    public function searchProduct(array $relations, int $paginate = 9, array $filters)
    {
        $query = $this->model->with($relations)
            ->where('status', 'approve')
            ->where('is_active', true);

        if (!empty($filters['search'])) {
            $query->where('name', 'like', '%' . $filters['search'] . '%');
        }

        if (!empty($filters['category'])) {
            $query->whereHas('productCategory', function ($subquery) use ($filters) {
                $subquery->where('product_categories.id', $filters['category']);
            });
        }

        if (!empty($filters['sort_by'])) {
            $sortOrder = strtolower($filters['sort_by']);
            if (in_array($sortOrder, ['asc', 'desc'])) {
                $query->orderBy('price', $sortOrder);
            }
        }

        return $query->paginate($paginate);
    }
}
