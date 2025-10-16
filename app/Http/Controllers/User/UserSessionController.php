<?php

namespace App\Http\Controllers\User;

use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;
use App\Services\User\UserSessionService;
use App\Http\Resources\User\Index\SessionResource;
use App\Http\Requests\User\Store\StoreSessionRequest;
use App\Http\Requests\User\Update\UpdateSessionRequest;
use App\Http\Requests\User\Update\UpdateOrderSessionRequest;
use App\Http\Requests\User\Store\StoreSessionPromotionRequest;

class UserSessionController extends Controller
{
    protected $sessionService;

    public function __construct(UserSessionService $sessionService)
    {
        $this->sessionService = $sessionService;
        $this->middleware(['permission:index session user'], ['only' => ['index']]);
        $this->middleware(['permission:get session user'], ['only' => ['get']]);
        $this->middleware(['permission:create session user'], ['only' => ['store']]);
        $this->middleware(['permission:update session user'], ['only' => ['update']]);
        $this->middleware(['permission:delete session user'], ['only' => ['destroy']]);
        $this->middleware(['permission:update session user status'], ['only' => ['updateStatus']]);
        $this->middleware(['permission:delete session promotion user'], ['only' => ['destroyPromotion']]);
        $this->middleware(['permission:create or update session promotion user'], ['only' => ['sessionPromotion']]);
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request, string $uuid)
    {
        $query = $request->input('search', '');

        $sessions = $this->sessionService->searchSessionByEvent(['classes', 'sessionPromotion'], 10, $query, ['name'], $uuid);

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

        $this->sessionService->handleResourceNotExist($session);

        $session->loadMissing('classes.event', 'sessionPromotion');

        return $this->sessionService->success(new SessionResource($session), 200, 'Successfully');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateSessionRequest $updateSessionRequest, int $id)
    {
        $result = $this->sessionService->findById($id);

        $this->sessionService->handleResourceNotExist($result);

        $data = $updateSessionRequest->validated();

        $session = $this->sessionService->updateSession($id, $data);

        $session->loadMissing('classes.event', 'sessionPromotion');

        return $this->sessionService->success(new SessionResource($session), 200, 'Session Updated Successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(int $id)
    {
        $result = $this->sessionService->findById($id);

        $this->sessionService->handleResourceNotExist($result);

        $this->sessionService->destroyById($id);

        return $this->sessionService->success('', 200, 'Session Deleted Successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function duplicate(int $id)
    {
        $data = $this->sessionService->duplicate($id);

        return $this->sessionService->success($data, 200, 'Session Duplicate Successfully');
    }

    public function createOrUpdateEventPromotion(StoreSessionPromotionRequest $createSessionPromotionResource, int $id)
    {
        $result = $this->sessionService->findById($id);

        $this->sessionService->handleResourceNotExist($result);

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
        $result = $this->sessionService->findById($id);

        $this->sessionService->handleResourceNotExist($result);

        $this->sessionService->destroyPromotion($id);

        return $this->sessionService->success('', 200, 'Session Promotion Deleted Successfully');
    }

    /**
     * Display the specified resource.
     */
    public function getDateSession(string $slug, $date)
    {
        $session = $this->sessionService->getDateSession($slug, $date);

        return $this->sessionService->success($session, 200, 'Successfully');
    }

    public function updateOrder(UpdateOrderSessionRequest $request, string $uuid): JsonResponse
    {
        $data = $request->validated();

        $data = $this->sessionService->updateOrder($data, $uuid);

        return $this->sessionService->success($data);
    }
}
