<?php

namespace App\Http\Controllers\User;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Services\User\UserClassesService;
use App\Http\Resources\User\Index\ClassesResource;
use App\Http\Requests\User\Store\StoreClassesRequest;
use App\Http\Requests\User\Update\UpdateClassesRequest;
use App\Http\Requests\User\Update\UpdateOrderClassesRequest;

class UserClassesController extends Controller
{
    protected $userClassesService;

    public function __construct(UserClassesService $userClassesService)
    {
        $this->userClassesService = $userClassesService;
        $this->middleware(['permission:get classes user'], ['only' => ['get']]);
        $this->middleware(['permission:index classes user'], ['only' => ['index']]);
        $this->middleware(['permission:create classes user'], ['only' => ['store']]);
        $this->middleware(['permission:update classes user'], ['only' => ['update']]);
        $this->middleware(['permission:delete classes user'], ['only' => ['destroy']]);
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request, string $uuid)
    {
        $query = $request->input('search', '');

        $classes = $this->userClassesService->searchClass(['event'], 10, $query, ['name'], $uuid);

        return $this->userClassesService->successPaginate(ClassesResource::collection($classes), 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreClassesRequest $storeClassesRequest, string $uuid)
    {
        $data = $storeClassesRequest->validated();

        $class = $this->userClassesService->createWithEvent($data, $uuid);

        return $this->userClassesService->success(new ClassesResource($class), 201, 'Class Created Successfully');
    }

    /**
     * Display the specified resource.
     */
    public function get(int $id)
    {
        $class = $this->userClassesService->findById($id);

        return $this->userClassesService->success(new ClassesResource($class->loadMissing('event')), 200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateClassesRequest $updateClassesRequest, int $id)
    {
        $result = $this->userClassesService->findById($id);

        $data = $updateClassesRequest->validated();

        $class = $this->userClassesService->updateById($id, $data);

        return $this->userClassesService->success(new ClassesResource($class->loadMissing('event')), 200, 'Class Updated Successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(int $id)
    {
        $result = $this->userClassesService->findById($id);

        $this->userClassesService->handleResourceNotExist($result);

        $result = $this->userClassesService->destroyById($id);

        return $this->userClassesService->success('', 200, 'Class Deleted Successfully');
    }

    /**
     * Update the order of classes.
     */
    public function updateOrder(UpdateOrderClassesRequest $request, string $uuid)
    {
        $data = $request->validated();

        $result = $this->userClassesService->updateOrder($data['order'], $uuid);

        return $this->userClassesService->success($result);
    }
}
