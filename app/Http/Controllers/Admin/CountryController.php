<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;
use App\Services\Admin\CountryService;
use App\Http\Requests\Admin\Index\CountryRequest;
use App\Http\Resources\Admin\Index\CountryResource;
use App\Http\Requests\Admin\Store\StoreCountryRequest;
use App\Http\Requests\Admin\Update\UpdateCountryRequest;

class CountryController extends Controller
{
    protected $countryService;

    /**
     * Create a new controller instance.
     *
     * @param CountryService $countryService
     */
    public function __construct(CountryService $countryService)
    {
        $this->countryService = $countryService;
        $this->middleware(['permission:index country'], ['only' => ['index']]);
        $this->middleware(['permission:create country'], ['only' => ['store']]);
        $this->middleware(['permission:update country'], ['only' => ['update']]);
        $this->middleware(['permission:delete country'], ['only' => ['destroy']]);
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function index(CountryRequest $request): JsonResponse
    {
        $data = $request->validated();

        $tenants = $this->countryService->search([], 10, $data['search'] ?? null,  ['name', 'dial_code', 'code']);

        return $this->countryService->successPaginate(CountryResource::collection($tenants));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(StoreCountryRequest $request): JsonResponse
    {
        $data = $request->validated();

        $countryDial = $this->countryService->create($data);

        return $this->countryService->success(new CountryResource($countryDial), 'successfully', 201);
    }

    /**
     * Update the specified resource in storage.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function update(UpdateCountryRequest $request, string $uuid): JsonResponse
    {
        $data = $request->validated();

        $countryDial = $this->countryService->updateByUuid($uuid, $data);

        return $this->countryService->success(new CountryResource($countryDial));
    }

    /**
     * Remove the specified resource from storage.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy(string $uuid): JsonResponse
    {
        $this->countryService->destroyByUuid($uuid);

        return $this->countryService->success();
    }
}
