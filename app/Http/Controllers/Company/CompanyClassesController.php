<?php

namespace App\Http\Controllers\Company;

use App\Models\Event;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Services\Company\CompanyClassesService;
use App\Http\Resources\Company\Index\ClassesResource;
use App\Http\Requests\Company\Store\StoreClassesRequest;
use App\Http\Requests\Company\Update\UpdateClassesRequest;
use App\Http\Requests\Company\Update\UpdateOrderClassesRequest;

class CompanyClassesController extends Controller
{
    protected $companyClassesService;

    public function __construct(CompanyClassesService $companyClassesService)
    {
        $this->companyClassesService = $companyClassesService;
        $this->middleware(['permission:index classes company'], ['only' => ['index']]);
        $this->middleware(['permission:get classes company'], ['only' => ['get']]);
        $this->middleware(['permission:create classes company'], ['only' => ['store']]);
        $this->middleware(['permission:update classes company'], ['only' => ['update']]);
        $this->middleware(['permission:delete classes company'], ['only' => ['destroy']]);
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request, string $uuid)
    {
        $query = $request->input('search', '');

        $classes = $this->companyClassesService->searchClass(['event'], 10, $query, ['name'], $uuid);

        return $this->companyClassesService->successPaginate(ClassesResource::collection($classes), 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreClassesRequest $storeClassesRequest, string $uuid)
    {
        $data = $storeClassesRequest->validated();

        $class = $this->companyClassesService->createWithEvent($data, $uuid);

        return $this->companyClassesService->success(new ClassesResource($class), 201, 'Class Created Successfully');
    }


    /**
     * Display the specified resource.
     */
    public function get(int $id)
    {
        $class = $this->companyClassesService->findById($id);

        $this->companyClassesService->handleResourceNotExist($class);

        return $this->companyClassesService->success(new ClassesResource($class->loadMissing('event')), 200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateClassesRequest $updateClassesRequest, int $id)
    {
        $result = $this->companyClassesService->findById($id);

        $this->companyClassesService->handleResourceNotExist($result);

        $data = $updateClassesRequest->validated();

        $class = $this->companyClassesService->updateById($id, $data);

        return $this->companyClassesService->success(new ClassesResource($class->loadMissing('event')), 200, 'Class Updated Successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(int $id)
    {
        $result = $this->companyClassesService->findById($id);

        $this->companyClassesService->handleResourceNotExist($result);

        $result = $this->companyClassesService->destroyById($id);

        return $this->companyClassesService->success('', 200, 'Class Deleted Successfully');
    }

    public function listClass(string $uuid)
    {
        $result = Event::where('uuid', $uuid)->first();

        $this->companyClassesService->handleResourceNotExist($result);

        $classes = $this->companyClassesService->getMyClasses($uuid, ['classes.sessions']);

        return response()->json(['data' => $classes]);
    }


    public function getTicket(int $id, string $date)
    {
        $result = $this->companyClassesService->findById($id);

        $this->companyClassesService->handleResourceNotExist($result);

        $classes = $this->companyClassesService->getTicket($id, ['classes.sessions'], $date);

        return response()->json(['data' => $classes]);
    }

    /**
     * Update the order of classes.
     */
    public function updateOrder(UpdateOrderClassesRequest $request, string $uuid)
    {
        $data = $request->validated();

        $result = $this->companyClassesService->updateOrder($data, $uuid);

        return $this->companyClassesService->success($result);
    }
}
