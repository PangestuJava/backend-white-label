<?php

namespace App\Http\Controllers\Public;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Services\Public\PublicEventService;
use App\Http\Resources\Public\Index\PublicEventResource;
use App\Http\Resources\Public\Detail\PublicEventDetailResource;

class PublicEventController extends Controller
{
    protected $publicEventService;

    public function __construct(PublicEventService $publicEventService)
    {
        $this->publicEventService = $publicEventService;
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $filters = $request->only(['search', 'sort_by', 'country', 'page', 'is_passed_event']);

        $events = $this->publicEventService->getEvent(['company', 'brand', 'classes', 'classes.sessions'], 9, $filters);

        if ($events instanceof \Illuminate\Pagination\LengthAwarePaginator || $events instanceof \Illuminate\Pagination\Paginator) {
            return $this->publicEventService->successPaginate(PublicEventResource::collection($events), 200, 'Successfully');
        } else {
            return $this->publicEventService->success(PublicEventResource::collection($events), 200, 'Successfully');
        }
    }

    public function indexCountries()
    {
        $countries = $this->publicEventService->getCountries();

        return response()->json(['countries' => $countries], 200);
    }

    public function get(string $slug)
    {
        $event = $this->publicEventService->getSlug($slug, ['brand', 'company', 'classes.sessionPromotionView']);

        $this->publicEventService->eventVisit($event->id);

        return $this->publicEventService->success(new PublicEventDetailResource($event), 200, 'Successfully');
    }

    public function getEventsTwoMonthsBeforeDueDate()
    {
        $events = $this->publicEventService->getEventsTwoMonthsBeforeDueDate(['company', 'brand', 'classes', 'classes.sessions']);

        return $this->publicEventService->success(PublicEventResource::collection($events), 200, 'Successfully');
    }
}
