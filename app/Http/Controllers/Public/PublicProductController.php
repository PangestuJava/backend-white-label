<?php

namespace App\Http\Controllers\Public;

use App\Http\Resources\Public\Index\PublicProductResource;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Resources\Public\Detail\PublicProductDetailResource;
use App\Services\Public\PublicProductService;

class PublicProductController extends Controller
{
    protected $publicProductService;

    public function __construct(PublicProductService $publicProductService)
    {
        $this->publicProductService = $publicProductService;
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $filters = $request->only(['search', 'category', 'sort_by']);

        $product = $this->publicProductService->searchProduct(['productCategory', 'mediaProduct'], 9, $filters);

        return $this->publicProductService->successPaginate(PublicProductResource::collection($product), 200, 'Successfully');
    }

    /**
     * Display the specified resource.
     */
    public function get(string $slug)
    {
        $result = $this->publicProductService->findBySlug($slug);

        $result->load('mediaProduct');

        $this->publicProductService->handleResourceNotExist($result);

        return $this->publicProductService->success(new PublicProductDetailResource($result), 200, 'Successfully');
    }
}
