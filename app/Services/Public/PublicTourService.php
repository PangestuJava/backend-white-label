<?php

namespace App\Services\Public;

use Carbon\Carbon;
use App\Models\Tour;
use App\Models\MediaTour;
use App\Models\TicketTour;
use App\Traits\HasBasicCrud;
use App\Traits\HasFileUpload;
use App\Models\CityDestination;
use App\Models\TourTicketOverview;
use App\Traits\Http\HasHttpResponse;

/**
 * Class PublicTourService.
 */
class PublicTourService
{
    use HasHttpResponse, HasBasicCrud, HasFileUpload;

    protected $model;

    protected $mediaTour;

    public function __construct(Tour $tour, MediaTour $mediaTour)
    {
        $this->model = $tour;

        $this->mediaTour = $mediaTour;

        $this->setModel($tour, $mediaTour);
    }

    public function getTour(array $relations, int $paginate, array $filters)
    {
        $query = $this->model->with($relations)->where('is_active', true);

        if (!empty($filters['type'])) {
            $query->whereHas('tourTypes', function ($subquery) use ($filters) {
                $subquery->whereIn('tour_types.id', $filters['type']);
            });
        }

        if (!empty($filters['city'])) {
            $query->where('city', $filters['city']);
        }

        if (!empty($filters['search'])) {
            $query->where('name', 'like', '%' . $filters['search'] . '%');
        }

        if (!empty($filters['sort_by'])) {
            $sortOrder = $filters['sort_by'];
            if ($sortOrder === 'asc') {
                // Urutkan berdasarkan harga minimum (price_domestic)
                $query->orderByRaw('(SELECT min(price_domestic) FROM ticket_tour_has_quotas WHERE ticket_tour_has_quotas.tour_id = tours.id) ASC');
            } elseif ($sortOrder === 'desc') {
                // Urutkan berdasarkan harga maksimum (price_domestic)
                $query->orderByRaw('(SELECT min(price_domestic) FROM ticket_tour_has_quotas WHERE ticket_tour_has_quotas.tour_id = tours.id) DESC');
            }
        }

        return $query->paginate($paginate);
    }

    public function getCityDestination(array $relations, int $paginate, array $filters)
    {
        $query = CityDestination::query()->with($relations);

        $query->whereExists(function ($subquery) {
            $subquery->from('tour_has_city_destinations')
                ->join('tours', 'tours.id', '=', 'tour_has_city_destinations.tour_id') // Join dengan tabel tours
                ->whereColumn('tour_has_city_destinations.city_destination_id', 'city_destinations.id')
                ->where('tours.is_active', true) // Pastikan tour aktif
                ->whereNull('tours.deleted_at'); // Pastikan tour tidak dihapus
        });

        if (!empty($filters['country'])) {
            $query->where('country', $filters['country']);
        }

        if (!empty($filters['search'])) {
            $query->where('name', 'like', '%' . $filters['search'] . '%')
                ->orwhere('country', 'like', '%' . $filters['search'] . '%');
        }

        return $query->paginate($paginate);
    }

    public function getSlugIndexCity(string $slug, array $relations = [], int $perPage = 10, array $filters = [])
    {
        // Ambil kota berdasarkan slug
        $cityDestination = CityDestination::where('slug', $slug)->with(['tours' => function ($query) {
            $query->where('is_active', true);
        }])->first();

        // Jika kota tidak ditemukan, kembalikan informasi yang sesuai
        if (!$cityDestination) {
            return [
                'city_destination' => null,
                'tours' => [], // Tidak ada tur jika kota tidak ditemukan
            ];
        }

        $tourIds = $cityDestination->tours->pluck('id');
        // Ambil tur berdasarkan kota

        $ticketTours = TicketTour::whereIn('tour_id', $tourIds)
            ->where('is_active', true)
            ->whereNull('deleted_at')
            ->get();

        // Kelompokkan berdasarkan tour_id dan ambil harga minimum
        $minPrices = $ticketTours->groupBy('tour_id')->map(function ($group) {
            return $group->min('price_domestic');
        });

        // Ambil id tour yang memiliki harga minimum sesuai
        // $filteredTourIds = $minPrices->keys();
        if (!empty($filters['sort_by']) && in_array($filters['sort_by'], ['asc', 'desc'])) {
            $sortOrder = $filters['sort_by'];
            $minPrices = $sortOrder === 'asc' ? $minPrices->sort() : $minPrices->sortDesc();
        } else {
            $minPrices; // Default urutan acak
        }

        // Dapatkan urutan ID tur yang diurutkan
        $orderedTourIds = $minPrices->keys()->toArray();
        // dd($orderedTourIds);

        // Query utama untuk mendapatkan data tours dengan relasi city_destinations
        // $toursQuery = Tour::whereHas('cityDestinations', function ($query) use ($cityDestination) {
        //     $query->where('city_destinations.id', $cityDestination->id);
        // })
        //     ->where('tours.is_active', true)
        //     // ->whereIn('tours.id', $orderedTourIds) // Filter berdasarkan tour_id yang ada di $filteredTourIds
        //     ->select('tours.*') // Pilih hanya kolom dari tabel tours
        //     ->distinct('tours.id')
        //     ->with(['ticketTour' => function ($query) {
        //         $query->where('is_active', true) // Pastikan ticket_tours aktif
        //             ->whereNull('deleted_at'); // Filter jika ada soft delete
        //     }, ...$relations])->orderByRaw('FIELD(tours.id, ' . implode(',', $orderedTourIds) . ')');

        // Cek apakah ada data ticketTour yang aktif dan tidak terhapus
        $hasTicketTour = Tour::whereHas('ticketTour', function ($query) {
            $query->where('is_active', true)
                ->whereNull('deleted_at');
        })
            ->where('tours.is_active', true)
            ->exists();

        if ($hasTicketTour) {
            // Jika ticketTour tersedia, ambil data tour dengan relasi ticketTour
            $toursQuery = Tour::whereHas('cityDestinations', function ($query) use ($cityDestination) {
                $query->where('city_destinations.id', $cityDestination->id);
            })
                ->where('tours.is_active', true)
                ->select('tours.*')
                ->distinct('tours.id')
                ->with(['ticketTour' => function ($query) {
                    $query->where('is_active', true)
                        ->whereNull('deleted_at');
                }, ...$relations])
                ->when(!empty($orderedTourIds), function ($query) use ($orderedTourIds) {
                    $query->orderByRaw('FIELD(tours.id, ' . implode(',', $orderedTourIds) . ')');
                });
        } else {
            // Jika ticketTour tidak tersedia, hanya ambil data tour tanpa relasi ticketTour
            $toursQuery = Tour::whereHas('cityDestinations', function ($query) use ($cityDestination) {
                $query->where('city_destinations.id', $cityDestination->id);
            })
                ->where('tours.is_active', true)
                ->select('tours.*')
                ->distinct('tours.id')
                ->with(...$relations)
                ->when(!empty($orderedTourIds), function ($query) use ($orderedTourIds) {
                    $query->orderByRaw('FIELD(tours.id, ' . implode(',', $orderedTourIds) . ')');
                });
        }


        // Menambahkan filter pencarian
        if (!empty($filters['search'])) {
            $this->applySearchFilter($toursQuery, $filters['search']);
        }

        if (!empty($filters['type'])) {
            $toursQuery->whereHas('tourTypes', function ($query) use ($filters) {
                $query->whereIn('tour_types.id', (array) $filters['type']);
            });
        }

        // if (!empty($filters['sort_by']) && in_array($filters['sort_by'], ['asc', 'desc'])) {
        //     $sortOrder = $filters['sort_by'];
        //     // Kita akan mengurutkan berdasarkan id atau atribut lain yang ada di tabel tours
        //     $toursQuery->orderBy('tours.id', $sortOrder); // Ubah ke 'tours.id' atau atribut lain yang ada
        // } else {
        //     // Default sorting by id ascending
        //     $toursQuery->orderBy('tours.id', 'asc');
        // }

        // Menambahkan paginasi pada hasil query
        $tours = $toursQuery->paginate($perPage);

        // Kembalikan data kota dan tur
        return [
            'city_destination' => [
                'id' => $cityDestination->id,
                'country' => $cityDestination->country,
                'city' => $cityDestination->name,
                'image' => $cityDestination->image,
                'total_tour' => $cityDestination->tours->count(), // Menghitung tur yang aktif
            ],
            'tours' => $tours,
        ];
    }

    public function getSlugTour(string $slug, array $relations = [], ?string $selectedDate = null)
    {
        $result = $this->model->where('slug', $slug)
            ->where('is_active', true)
            ->with($relations)->first();

        $this->handleResourceNotExist($result);

        $queryTicketResult = null;

        if ($selectedDate) {
            $queryTicketResult = TourTicketOverview::where('tour_id', $result->id)
                ->whereDate('date', $selectedDate)
                ->distinct()
                ->get();
        }

        return [
            'tour' => $result,
            'ticket' => $queryTicketResult,
        ];
    }

    protected function applyDateRangeFilter($query, $sortBy)
    {
        switch ($sortBy) {
            case 'month':
                $endRange = Carbon::today()->copy()->addMonth();
                break;
            case 'year':
                $endRange = Carbon::today()->copy()->addYear();
                break;
            case 'all':
            case '':
                $endRange = null; // No end range
                break;
            case 'week':
            default:
                $endRange = Carbon::today()->copy()->addWeek();
                break;
        }

        if ($endRange) {
            $query->where(function ($query) use ($endRange) {
                $query->whereBetween('date', [Carbon::today(), $endRange])
                    ->orWhereBetween('due_date', [Carbon::today(), $endRange]);
            });
        }
    }

    protected function applySearchFilter($query, ?string $search = null)
    {
        $query->where(function ($query) use ($search) {
            $query->where('tours.city', 'like', '%' . $search . '%')
                ->orWhere('tours.name', 'like', '%' . $search . '%')
                ->orWhere('tours.slug', 'like', '%' . $search . '%')
                ->orWhere('tours.country', 'like', '%' . $search . '%');
        });
    }
}
