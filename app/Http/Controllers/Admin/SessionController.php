<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;
use App\Services\Admin\SessionService;
use App\Http\Resources\Admin\Index\SessionResource;
use App\Http\Requests\Admin\Store\StoreSessionRequest;
use App\Http\Requests\Admin\Update\UpdateSessionRequest;
use App\Http\Requests\Admin\Update\UpdateOrderSessionRequest;
use App\Http\Requests\Admin\Store\StoreSessionPromotionRequest;

class SessionController extends Controller
{
    protected $sessionService;

    public function __construct(SessionService $sessionService)
    {
        $this->sessionService = $sessionService;
        $this->middleware(['permission:get session'], ['only' => ['get']]);
        $this->middleware(['permission:index session'], ['only' => ['index']]);
        $this->middleware(['permission:create session'], ['only' => ['store']]);
        $this->middleware(['permission:update session'], ['only' => ['update']]);
        $this->middleware(['permission:delete session'], ['only' => ['destroy']]);
        $this->middleware(['permission:update session status'], ['only' => ['updateStatus']]);
        $this->middleware(['permission:delete session promotion'], ['only' => ['destroyPromotion']]);
        $this->middleware(['permission:create or update session promotion'], ['only' => ['createOrUpdateEventPromotion']]);
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request, string $uuid)
    {
        $query = $request->input('search', '');

        $sessions = $this->sessionService->searchSessionByEvent(['classes', 'sessionPromotion', 'participants'], 10, $query, ['name'], $uuid);

        return $this->sessionService->successPaginate(SessionResource::collection($sessions), 200, 'Successfully');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreSessionRequest $storeSessionRequest, string $uuid)
    {
        $data = $storeSessionRequest->validated();

        $session = $this->sessionService->createSession($data, $uuid);

        $session->loadMissing('classes.event');

        return $this->sessionService->success(new SessionResource($session), 201, 'Session Created Successfully');
    }

    /**
     * Display the specified resource.
     */
    public function get(int $id)
    {
        $session = $this->sessionService->findById($id);

        $session->loadMissing('classes.event', 'sessionPromotion', 'participants');

        return $this->sessionService->success(new SessionResource($session), 200, 'Successfully');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateSessionRequest $updateSessionRequest, int $id)
    {
        $data = $updateSessionRequest->validated();

        $session = $this->sessionService->updateSession($id, $data);

        $session->loadMissing('classes.event', 'sessionPromotion', 'participants');

        return $this->sessionService->success(new SessionResource($session), 200, 'Session Updated Successfully');
    }

    /**
     * Update Status the specified resource in storage.
     */
    public function updateStatus(string $id)
    {
        $this->sessionService->findById($id);

        $event = $this->sessionService->updateSessionStatus($id);

        return $this->sessionService->success($event, 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(int $id)
    {
        $this->sessionService->findById($id);

        return $this->sessionService->destroySession($id);
    }

    public function createOrUpdateEventPromotion(StoreSessionPromotionRequest $createSessionPromotionResource, int $id)
    {
        $data = $createSessionPromotionResource->validated();

        $eventPromotion = $this->sessionService->createOrUpdateEventPromotion($data, $id);

        if ($eventPromotion instanceof JsonResponse) {
            return $eventPromotion; // Return the error response directly
        }

        return $this->sessionService->success($eventPromotion, 200, 'Session Promotion Created or Updated Successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroyPromotion(int $id)
    {
        $this->sessionService->destroyPromotion($id);

        return $this->sessionService->success('', 200, 'Session Promotion Deleted Successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function duplicate(int $id)
    {
        $data = $this->sessionService->duplicate($id);

        return $this->sessionService->success($data, 200, 'Session Duplicate Successfully');
    }

    public function updateOrder(UpdateOrderSessionRequest $request, string $uuid): JsonResponse
    {
        $data = $request->validated();

        $data = $this->sessionService->updateOrder($data, $uuid);

        return $this->sessionService->success($data);
    }
}
