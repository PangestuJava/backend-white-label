<?php

namespace App\Http\Controllers\Company;

use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;
use App\Services\Company\CompanySessionService;
use App\Http\Resources\Company\Index\SessionResource;
use App\Http\Requests\Company\Store\StoreSessionRequest;
use App\Http\Requests\Company\Update\UpdateSessionRequest;
use App\Http\Requests\Company\Update\UpdateOrderSessionRequest;
use App\Http\Requests\Company\Store\StoreSessionPromotionRequest;

class CompanySessionController extends Controller
{
    protected $companysessionService;

    public function __construct(CompanySessionService $companysessionService)
    {
        $this->companysessionService = $companysessionService;
        $this->middleware(['permission:get session company'], ['only' => ['get']]);
        $this->middleware(['permission:index session company'], ['only' => ['index']]);
        $this->middleware(['permission:create session company'], ['only' => ['store']]);
        $this->middleware(['permission:update session company'], ['only' => ['update']]);
        $this->middleware(['permission:delete session company'], ['only' => ['destroy']]);
        $this->middleware(['permission:update session status company'], ['only' => ['updateStatus']]);
        $this->middleware(['permission:delete session promotion company'], ['only' => ['destroyPromotion']]);
        $this->middleware(['permission:create or update session promotion company'], ['only' => ['sessionPromotion']]);
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request, string $uuid)
    {
        $query = $request->input('search', '');

        $sessions = $this->companysessionService->searchSessionByEvent(['classes', 'sessionPromotion', 'participants'], 10, $query, ['name'], $uuid);

        return $this->companysessionService->successPaginate(SessionResource::collection($sessions), 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreSessionRequest $storeSessionRequest, string $uuid)
    {
        $data = $storeSessionRequest->validated();

        $session = $this->companysessionService->createSession($data, $uuid);

        $session->loadMissing('classes.event');

        return $this->companysessionService->success(new SessionResource($session), 201, 'Session Created Successfully');
    }

    /**
     * Display the specified resource.
     */
    public function get(int $id)
    {
        $session = $this->companysessionService->findById($id);

        $session->loadMissing('classes.event', 'sessionPromotion');

        return $this->companysessionService->success(new SessionResource($session), 200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateSessionRequest $updateSessionRequest, int $id)
    {
        $data = $updateSessionRequest->validated();

        $session = $this->companysessionService->updateSession($id, $data);

        $session->loadMissing('classes.event', 'sessionPromotion');

        return $this->companysessionService->success(new SessionResource($session), 200, 'Session Updated Successfully');
    }

    /**
     * Update Status the specified resource in storage.
     */
    public function updateStatus(string $id)
    {
        $event = $this->companysessionService->updateSessionStatus($id);

        return $this->companysessionService->success($event, 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(int $id)
    {
        $this->companysessionService->findById($id);

        return $this->companysessionService->destroySession($id);
    }

    /**
     * Duplicate the specified resource from storage.
     */
    public function duplicate(int $id)
    {
        $data = $this->companysessionService->duplicate($id);

        return $this->companysessionService->success($data, 200, 'Session Duplicate Successfully');
    }

    /**
     * Update or Create the specified resource in storage.
     */
    public function sessionPromotion(StoreSessionPromotionRequest $request, int $id)
    {
        $data = $request->validated();

        $sessionPromotion = $this->companysessionService->sessionPromotion($data, $id);

        if ($sessionPromotion instanceof JsonResponse) {
            return $sessionPromotion; // Return the error response directly
        }

        return $this->companysessionService->success($sessionPromotion, 200, 'Session Promotion Created or Updated Successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroyPromotion(int $id)
    {
        $this->companysessionService->destroyPromotion($id);

        return $this->companysessionService->success('', 200, 'Session Promotion Deleted Successfully');
    }

    public function updateOrder(UpdateOrderSessionRequest $request, string $uuid): JsonResponse
    {
        $data = $request->validated();

        $data = $this->companysessionService->updateOrder($data, $uuid);

        return $this->companysessionService->success($data);
    }
}
