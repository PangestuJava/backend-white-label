<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Services\Admin\ClassesService;
use App\Http\Resources\Admin\Index\ClassesResource;
use App\Http\Requests\Admin\Store\StoreClassesRequest;
use App\Http\Requests\Admin\Update\UpdateClassesRequest;
use App\Http\Requests\Admin\Update\UpdateOrderClassesRequest;

class ClassesController extends Controller
{
    protected $classesService;

    public function __construct(ClassesService $classesService)
    {
        $this->classesService = $classesService;
        $this->middleware(['permission:get classes'], ['only' => ['get']]);
        $this->middleware(['permission:index classes'], ['only' => ['index']]);
        $this->middleware(['permission:create classes'], ['only' => ['store']]);
        $this->middleware(['permission:update classes'], ['only' => ['update']]);
        $this->middleware(['permission:delete classes'], ['only' => ['destroy']]);
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request, string $uuid)
    {
        $query = $request->input('search', '');

        $classes = $this->classesService->searchClass(['event'], 10, $query, ['name'], $uuid);

        return $this->classesService->successPaginate(ClassesResource::collection($classes), 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreClassesRequest $storeClassesRequest, string $uuid)
    {
        $data = $storeClassesRequest->validated();

        $class = $this->classesService->createWithEvent($data, $uuid);

        return $this->classesService->success(new ClassesResource($class), 201, 'Class Created Successfully');
    }


    /**
     * Display the specified resource.
     */
    public function get(int $id)
    {
        $class = $this->classesService->findById($id);

        $this->classesService->handleResourceNotExist($class);

        return $this->classesService->success(new ClassesResource($class->loadMissing('event')), 200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateClassesRequest $updateClassesRequest, int $id)
    {
        $result = $this->classesService->findById($id);

        $this->classesService->handleResourceNotExist($result);

        $data = $updateClassesRequest->validated();

        $class = $this->classesService->updateById($id, $data);

        return $this->classesService->success(new ClassesResource($class->loadMissing('event')), 200, 'Class Updated Successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(int $id)
    {
        $result = $this->classesService->findById($id);

        $this->classesService->handleResourceNotExist($result);

        $result = $this->classesService->destroyById($id);

        return $this->classesService->success('', 200, 'Class Deleted Successfully');
    }

    public function updateOrder(UpdateOrderClassesRequest $request, string $uuid)
    {
        $data = $request->validated();

        $result = $this->classesService->updateOrder($data, $uuid);

        return $this->classesService->success($result);
    }
}
