<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Store\StoreTourTypeRequest;
use App\Http\Requests\Admin\Update\UpdateTourTypeRequest;
use App\Http\Resources\Admin\Index\TourTypeResource;
use App\Services\Admin\TourTypeService;
use Illuminate\Http\Request;

class TourTypeController extends Controller
{
    protected $tourTypeService;

    public function __construct(TourTypeService $tourTypeService)
    {
        $this->tourTypeService = $tourTypeService;
        $this->middleware(['permission:get tour type'], ['only' => ['get']]);
        $this->middleware(['permission:index tour type'], ['only' => ['index']]);
        $this->middleware(['permission:create tour type'], ['only' => ['store']]);
        $this->middleware(['permission:update tour type'], ['only' => ['update']]);
        $this->middleware(['permission:delete tour type'], ['only' => ['destroy']]);
    }

    public function index(Request $request)
    {
        $query = $request->input('search', '');
        $tourType = $this->tourTypeService->search([], 10, $query, ['name']);
        return $this->tourTypeService->successPaginate(TourTypeResource::collection($tourType), 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreTourTypeRequest $request)
    {
        $data = $request->validated();

        $tourType = $this->tourTypeService->create($data);

        return  $this->tourTypeService->success(new TourTypeResource($tourType), 201, 'Tour Type Created Successfully');
    }

    /**
     * Display the specified resource.
     */
    public function get(int $id)
    {
        $tourType = $this->tourTypeService->findById($id);

        return $this->tourTypeService->success(new TourTypeResource($tourType), 200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateTourTypeRequest $request, int $id)
    {
        $data = $request->validated();

        $tourType = $this->tourTypeService->updateById($id, $data);

        return $this->tourTypeService->success(new TourTypeResource($tourType), 200, 'Tour Type Updated Successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(int $id)
    {
        $this->tourTypeService->destroyById($id);

        return $this->tourTypeService->success('', 200, 'Tour Type Deleted Successfully');
    }
}
