<?php

namespace App\Services\Company;

use Carbon\Carbon;
use App\Models\Tour;
use App\Models\TicketTour;
use App\Traits\HasBasicCrud;
use App\Traits\HasBasicSearch;
use App\Models\TicketTourHasQuota;
use Illuminate\Support\Facades\DB;
use App\Models\TicketTourPromotion;
use App\Traits\Http\HasHttpResponse;

/**
 * Class CompanyTicketTourService.
 */
class CompanyTicketTourService
{
    use HasBasicCrud, HasHttpResponse, HasBasicSearch;

    protected $model, $tour, $ticketTourHasQuota, $ticketTourPromotion;

    public function __construct(TicketTour $ticketTour, Tour $tour, TicketTourHasQuota $ticketTourHasQuota, TicketTourPromotion $ticketTourPromotion)
    {
        $this->model = $ticketTour;

        $this->tour = $tour;

        $this->ticketTourHasQuota = $ticketTourHasQuota;

        $this->ticketTourPromotion = $ticketTourPromotion;
    }

    public function searchTicketTour(string $uuid, array $relation = [], int $perPage = 10, ?string $query = null)
    {
        $tour = $this->tour->where('uuid', $uuid)->first();
        $this->handleResourceNotExist($tour);

        $queryBuilder = $this->model->where('tour_id', $tour->id)->with($relation);

        if ($query) {
            $queryBuilder->where(function ($q) use ($query) {
                $q->where('name', 'like', '%' . $query . '%');
            });
        }

        return $queryBuilder->latest()->paginate($perPage);
    }

    public function createTicketTour(array $data, string $uuid)
    {
        try {
            DB::beginTransaction();
            $tour = $this->tour->where('uuid', $uuid)->first();
            $data['tour_id'] = $tour->id;

            $ticketTour = $this->model->create($data);

            $bookingMinimum = $tour->booking_minimum;
            $activePeriod = $tour->active_period;
            $quotaDomestic = $ticketTour->quota_domestic;
            $quotaForeigner = $ticketTour->quota_foreigner;
            $priceDomestic = $ticketTour->price_domestic;
            $priceForeigner = $ticketTour->price_foreigner;
            $availableDays = json_decode($tour->available_days, true);

            // Hitung tanggal mulai (H + bookingMinimum)
            $startDate = Carbon::now()->addDays($bookingMinimum);

            // Loop untuk menyimpan data quota berdasarkan activePeriod
            for ($i = 1; $i <= $activePeriod; $i++) {
                $currentDate = $startDate->copy()->addDays($i);

                if (in_array($currentDate->format('l'), $availableDays)) {
                    // Buat entri di ticket_tour_has_quotas
                    $this->ticketTourHasQuota->create([
                        'tour_id' => $tour->id,
                        'ticket_tour_id' => $ticketTour->id,
                        'quota_domestic' => $quotaDomestic,
                        'quota_foreigner' => $quotaForeigner,
                        'price_domestic' => $priceDomestic,
                        'price_foreigner' => $priceForeigner,
                        'date' => $currentDate->toDateString(), // Simpan tanggal dalam format YYYY-MM-DD
                    ]);
                }
            }

            DB::commit();

            return $ticketTour;
        } catch (\Exception $e) {
            DB::rollBack();

            throw $e; // Atau return response error jika ini dalam konteks API
        }
    }

    public function updateTicketTour(int $id, array $data)
    {
        try {
            DB::beginTransaction();

            $ticketTour = $this->model->findOrFail($id);
            $tour = $this->tour->find($ticketTour->tour_id);

            // Update data ticketTour
            $ticketTour->update($data);

            $bookingMinimum = $tour->booking_minimum;
            $activePeriod = $tour->active_period;
            $quotaDomestic = $ticketTour->quota_domestic;
            $quotaForeigner = $ticketTour->quota_foreigner;
            $priceDomestic = $ticketTour->price_domestic;
            $priceForeigner = $ticketTour->price_foreigner;
            $availableDays = json_decode($tour->available_days, true);

            // Hitung tanggal mulai (H + bookingMinimum)
            $startDate = Carbon::now()->addDays($bookingMinimum);

            // Hapus kuota lama yang terkait dengan ticket_tour_id
            $this->ticketTourHasQuota->where('tour_id', $ticketTour->tour_id)
                ->where('ticket_tour_id', $ticketTour->id)
                ->delete();

            // Loop untuk menyimpan data kuota baru berdasarkan activePeriod yang diperbarui
            for ($i = 1; $i <= $activePeriod; $i++) {
                $currentDate = $startDate->copy()->addDays($i);

                if (in_array($currentDate->format('l'), $availableDays)) {
                    // Buat entri di ticket_tour_has_quotas
                    $this->ticketTourHasQuota->create([
                        'tour_id' => $tour->id,
                        'ticket_tour_id' => $ticketTour->id,
                        'quota_domestic' => $quotaDomestic,
                        'quota_foreigner' => $quotaForeigner,
                        'price_domestic' => $priceDomestic,
                        'price_foreigner' => $priceForeigner,
                        'date' => $currentDate->toDateString(), // Simpan tanggal dalam format YYYY-MM-DD
                    ]);
                }
            }

            DB::commit();

            return $ticketTour;
        } catch (\Exception $e) {
            DB::rollBack();

            throw $e; // Atau return response error jika ini dalam konteks API
        }
    }


    public function deleteTicketTour(int $id)
    {
        $ticketTour = $this->model->findOrFail($id);
        $ticketTour->delete();

        return $ticketTour;
    }
}
