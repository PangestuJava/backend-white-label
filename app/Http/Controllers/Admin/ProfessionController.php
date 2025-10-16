<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Services\Admin\ProfessionService;
use App\Http\Resources\Admin\Index\ProfessionResource;
use App\Http\Requests\Admin\Store\StoreProfessionRequest;
use App\Http\Requests\Admin\Update\UpdateProfessionRequest;

class ProfessionController extends Controller
{
    protected $professionService;

    public function __construct(ProfessionService $professionService)
    {
        $this->professionService = $professionService;
        $this->middleware(['permission:get profession'], ['only' => ['get']]);
        $this->middleware(['permission:index profession'], ['only' => ['index']]);
        $this->middleware(['permission:create profession'], ['only' => ['store']]);
        $this->middleware(['permission:update profession'], ['only' => ['update']]);
        $this->middleware(['permission:delete profession'], ['only' => ['destroy']]);
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = $request->input('search', '');

        $professions = $this->professionService->search([], 10, $query, ['name']);

        return $this->professionService->successPaginate(ProfessionResource::collection($professions), 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreProfessionRequest $storeProfessionRequest)
    {
        $data = $storeProfessionRequest->validated();

        $profession = $this->professionService->create($data);

        return $this->professionService->success(new ProfessionResource($profession), 201, 'Profession Created Successfully');
    }

    /**
     * Display the specified resource.
     */
    public function get(string $uuid)
    {
        $profession = $this->professionService->findByUuid($uuid);

        return $this->professionService->success(new ProfessionResource($profession), 200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateProfessionRequest $updateProfessionRequest, string $uuid)
    {
        $data = $updateProfessionRequest->validated();

        $profession = $this->professionService->updateByUuid($uuid, $data);

        return $this->professionService->success(new ProfessionResource($profession), 200, 'Profession Updated Successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $uuid)
    {
        $this->professionService->destroyByUuid($uuid);

        return $this->professionService->success('', 200, 'Profession Deleted Successfully');
    }
}
