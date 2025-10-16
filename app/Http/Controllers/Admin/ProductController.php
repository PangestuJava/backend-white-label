<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\Admin\ProductService;
use App\Http\Resources\Admin\Index\ProductResource;
use App\Http\Requests\Admin\Index\IndexProductRequest;
use App\Http\Requests\Admin\Store\StoreProductRequest;
use App\Http\Requests\Admin\Update\UpdateProductRequest;
use App\Http\Resources\Admin\Detail\DetailProductResource;
use App\Http\Requests\Admin\Update\UpdateProductStatusCheckRequest;

class ProductController extends Controller
{
    protected $productService;

    public function __construct(ProductService $productService)
    {
        $this->productService = $productService;
        $this->middleware(['permission:get product'], ['only' => ['get']]);
        $this->middleware(['permission:index product'], ['only' => ['index']]);
        $this->middleware(['permission:create product'], ['only' => ['store']]);
        $this->middleware(['permission:update product'], ['only' => ['update']]);
        $this->middleware(['permission:delete product'], ['only' => ['destroy']]);
        $this->middleware(['permission:update product status'], ['only' => ['updateStatus']]);
    }
    /**
     * Display a listing of the resource.
     */
    public function index(IndexProductRequest $request, string $uuid)
    {
        $query = $request->validated();

        $result = $this->productService->searchProducts($uuid, 10, $query['search'] ?? null, ['name']);

        return $this->productService->successPaginate(ProductResource::collection($result), 200, 'Successfully');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreProductRequest $storeProductRequest, string $uuid)
    {
        $data = $storeProductRequest->validated();

        $result = $this->productService->storeProduct($data, $uuid);

        $result->load('mediaProduct');

        return $this->productService->success(new DetailProductResource($result), 201, 'Product Created Successfully');
    }

    /**
     * Display the specified resource.
     */
    public function get(string $uuid)
    {
        $result = $this->productService->findByUuid($uuid);

        $result->load('mediaProduct');

        $this->productService->handleResourceNotExist($result);

        return $this->productService->success(new DetailProductResource($result), 200, 'Successfully');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateProductRequest $updateProductRequest, string $uuid)
    {
        $data = $updateProductRequest->validated();

        $result = $this->productService->updateProduct($data, $uuid);

        $result->load('mediaProduct');

        return $this->productService->success(new DetailProductResource($result), 200, 'Product Updated Successfully');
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
        $product = $this->productService->updateProductStatus($uuid);

        return $this->productService->success($product, 200, 'Product Updated Successfully');
    }

    public function updateStatusCheck(UpdateProductStatusCheckRequest $updateProductStatusCheckRequest, string $uuid)
    {
        $data = $updateProductStatusCheckRequest->validated();

        $product = $this->productService->updateProductStatusCheck($data, $uuid);

        return $this->productService->success($product, 200, 'Product Updated Successfully');
    }
}
