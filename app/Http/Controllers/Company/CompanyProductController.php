<?php

namespace App\Http\Controllers\Company;

use App\Http\Controllers\Controller;
use App\Http\Requests\Company\Index\IndexProductRequest;
use App\Http\Requests\Company\Store\StoreProductRequest;
use App\Http\Requests\Company\Update\UpdateProductRequest;
use App\Http\Resources\Company\Detail\DetailCompanyProductResource;
use App\Http\Resources\Company\Index\CompanyProductResource;
use App\Services\Company\CompanyProductService;
use Illuminate\Http\Request;

class CompanyProductController extends Controller
{
    protected $productService;

    public function __construct(CompanyProductService $productService)
    {
        $this->productService = $productService;
        $this->middleware(['permission:get product company'], ['only' => ['get']]);
        $this->middleware(['permission:index product company'], ['only' => ['index']]);
        $this->middleware(['permission:create product company'], ['only' => ['store']]);
        $this->middleware(['permission:update product company'], ['only' => ['update']]);
        $this->middleware(['permission:delete product company'], ['only' => ['destroy']]);
        $this->middleware(['permission:update product status company'], ['only' => ['updateStatus']]);
    }
    /**
     * Display a listing of the resource.
     */
    public function index(IndexProductRequest $request)
    {
        $query = $request->validated();

        $result = $this->productService->searchProducts(10, $query['search'] ?? null, ['name']);

        return $this->productService->successPaginate(CompanyProductResource::collection($result), 200, 'Successfully');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreProductRequest $storeProductRequest)
    {
        $data = $storeProductRequest->validated();

        $result = $this->productService->storeProduct($data);

        $result->load('mediaProduct');

        return $this->productService->success(new DetailCompanyProductResource($result), 201, 'Product Created Successfully');
    }

    /**
     * Display the specified resource.
     */
    public function get(string $uuid)
    {
        $result = $this->productService->findByUuid($uuid);

        $result->load('mediaProduct');

        $this->productService->handleResourceNotExist($result);

        return $this->productService->success(new DetailCompanyProductResource($result), 200, 'Successfully');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateProductRequest $updateProductRequest, string $uuid)
    {
        $data = $updateProductRequest->validated();

        $result = $this->productService->updateProduct($data, $uuid);

        $result->load('mediaProduct');

        return $this->productService->success(new DetailCompanyProductResource($result), 200, 'Product Updated Successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $uuid)
    {
        $this->productService->destroyProduct($uuid);

        return $this->productService->success('', 200, 'Product Deleted Successfully');
    }

    public function updateStatus(string $uuid)
    {
        $result = $this->productService->findByUuid($uuid);

        $this->productService->handleResourceNotExist($result);

        $product = $this->productService->updateProductStatus($uuid);

        return $this->productService->success($product, 200, 'Product Updated Successfully');
    }
}
