<?php

namespace App\Http\Controllers\Public;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Services\Public\PublicTourService;
use App\Http\Resources\Public\Index\PublicTourResource;
use App\Http\Resources\Public\Index\PublicTourCityResource;
use App\Http\Resources\Public\Detail\PublicTourCityDetailResource;
use App\Http\Resources\Public\Index\PublicTicketTourResource;

class PublicTourController extends Controller
{

    protected $publicTourService;

    public function __construct(PublicTourService $publicTourService)
    {
        $this->publicTourService = $publicTourService;
    }
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $filters = $request->only(['search', 'city', 'type', 'sort_by']);

        $tours = $this->publicTourService->getTour(['cityDestinations', 'mediaTours', 'rundowns', 'ticketTour', 'ticketTourHasQuotas', 'ticketTourPromotions'], 9, $filters);

        if ($tours instanceof \Illuminate\Pagination\LengthAwarePaginator || $tours instanceof \Illuminate\Pagination\Paginator) {
            return $this->publicTourService->successPaginate(PublicTourCityResource::collection($tours), 200, 'Successfully');
        } else {
            return $this->publicTourService->success(PublicTourCityResource::collection($tours), 200, 'Successfully');
        }
    }


    /**
     * Display the specified resource.
     */
    public function getCity(string $slug, Request $request)
    {
        $filters = $request->only(['search', 'type', 'sort_by']);

        $result = $this->publicTourService->getSlugIndexCity($slug, ['rundowns', 'ticketTour', 'mediaTours', 'tourTypes'], 10, $filters);

        $this->publicTourService->handleResourceNotExist($result);

        // Mendapatkan URL dasar untuk pagination
        $baseUrl = url('api/public/tour');

        return response()->json([
            'data' => [
                'city_destination' => $result['city_destination'] ? [
                    'id' => $result['city_destination']['id'],
                    'country' => $result['city_destination']['country'],
                    'city' => $result['city_destination']['city'],
                    'image' => $result['city_destination']['image'],
                    'total_tour' => $result['city_destination']['total_tour'],
                ] : null,
                'tours' => PublicTourCityDetailResource::collection($result['tours']),
                'pagination' => [
                    'current_page' => $result['tours']->currentPage(),
                    'from' => $result['tours']->firstItem(),
                    'last_page' => $result['tours']->lastPage(),
                    'path' => $baseUrl,
                    'per_page' => $result['tours']->perPage(),
                    'to' => $result['tours']->lastItem(),
                    'total' => $result['tours']->total(),
                ],
            ],
            'links' => [
                'first' => $baseUrl . '?page=1',
                'last' => $baseUrl . '?page=' . $result['tours']->lastPage(),
                'prev' => $result['tours']->previousPageUrl(),
                'next' => $result['tours']->nextPageUrl(),
            ],
        ], 200);
    }

    public function getIndexTour(Request $request, string $slug)
    {
        $selectedDate = $request->query('date');

        $tour = $this->publicTourService->getSlugTour($slug, ['rundowns', 'mediaTours'], $selectedDate);

        // return $this->publicTourService->success($tour);
        return response()->json(['data' => [
            'tour' => new PublicTourResource($tour['tour']),
            'tickets' => PublicTicketTourResource::collection($tour['ticket'] ?? collect()),
        ]], 200);
    }
}
