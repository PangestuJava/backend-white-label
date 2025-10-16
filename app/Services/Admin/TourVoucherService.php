<?php

namespace App\Services\Admin;

use App\Models\Tour;
use App\Models\TourVoucher;
use App\Traits\HasBasicCrud;
use App\Traits\HasFileUpload;
use App\Traits\HasBasicSearch;
use App\Models\TourVoucherTicket;
use Illuminate\Support\Facades\DB;
use App\Traits\Http\HasHttpResponse;

/**
 * Class TicketVoucherService.
 */
class TourVoucherService
{
    use HasBasicCrud, HasHttpResponse, HasBasicSearch, HasFileUpload;

    protected $model;

    protected $modelTour;

    protected $modelVoucherTicket;

    public function __construct(TourVoucher $tourVoucher, Tour $tour, TourVoucherTicket $tourVoucherTicket)
    {
        $this->model = $tourVoucher;

        $this->modelTour = $tour;

        $this->modelVoucherTicket = $tourVoucherTicket;
    }

    public function searchTourVouchers(?string $query, string $uuid, int $perPage = 10)
    {
        $tour = $this->modelTour->where('uuid', $uuid)->first();
        $this->handleResourceNotExist($tour);

        $queryBuilder = $this->model->where('tour_id', $tour->id);

        if ($query) {
            $queryBuilder->where(function ($q) use ($query) {
                $q->where('name', 'like', '%' . $query . '%')
                    ->orWhere('code', 'like', '%' . $query . '%')
                    ->orWhere(DB::raw("DATE_FORMAT(date, '%Y-%m-%d')"), 'like', '%' . $query . '%')
                    ->orWhere(DB::raw("DATE_FORMAT(due_date, '%Y-%m-%d')"), 'like', '%' . $query . '%');
            });
        }

        $queryBuilder->orderBy('created_at', 'desc');

        return $queryBuilder->paginate($perPage);
    }

    public function createTourVoucher(array $data, string $uuid)
    {

        try {
            DB::beginTransaction();
            // Temukan tour berdasarkan UUID
            $tour = $this->modelTour->where('uuid', $uuid)->first();
            $this->handleResourceNotExist($tour);

            $data['tour_id'] = $tour->id;

            // Buat voucher
            $tourVoucher = $this->model->create($data);

            // Jika ada data sesi yang terkait, simpan ke tabel TourVoucherTicket_tour
            if (!empty($data['tickets'])) {
                foreach ($data['tickets'] as $ticket_tour) {

                    $ticket_tourData = [
                        'tour_id' => $tour->id,
                        'tour_voucher_id' => $tourVoucher->id,
                        'ticket_tour_id' => $ticket_tour,
                    ];

                    // Simpan sesi ke tabel TourVoucherTicket_tour
                    $this->modelVoucherTicket->create($ticket_tourData);
                }
            }

            DB::commit();

            return $tourVoucher;
        } catch (\Exception $e) {
            DB::rollBack();

            throw $e; // Atau return response error jika ini dalam konteks API
        }
    }

    public function updateTourVoucher(array $data, string $uuid)
    {
        // Temukan voucher berdasarkan UUID
        $tourVoucher = $this->findByUuid($uuid);

        $tourVoucherId = $tourVoucher->id;

        // Perbarui data voucher
        $tourVoucher->update($data);

        // Jika ada data sesi yang terkait, perbarui tabel TourVoucherTicket_tour
        if (!empty($data['tickets'])) {

            $inputTicket_tourIds = array_column($data['tickets'], 'ticket_tour_id');
            $existingTickets = $this->modelVoucherTicket->where('tour_voucher_id', $tourVoucherId)->get();

            // Hapus sesi yang tidak ada dalam inputan baru
            foreach ($existingTickets as $ticket_tour) {
                if (!in_array($ticket_tour->ticket_tour_id, $inputTicket_tourIds)) {
                    $ticket_tour->delete();
                }
            }

            foreach ($data['tickets'] as $ticket_tour) {
                $ticket_tourData = [
                    'tour_id' => $tourVoucher->tour_id,
                    'tour_voucher_id' => $tourVoucher->id,
                    'ticket_tour_id' => $ticket_tour,
                ];

                // Temukan atau buat sesi ke tabel TourVoucherTicket_tour
                $this->modelVoucherTicket->updateOrCreate(
                    [
                        'tour_voucher_id' => $tourVoucherId,
                        'ticket_tour_id' => $ticket_tour,
                    ],
                    $ticket_tourData
                );
            }
        }

        return $tourVoucher;
    }

    public function deleteTourVoucher(string $uuid)
    {
        // Temukan voucher berdasarkan UUID
        $tourVoucher = $this->findByUuid($uuid);

        // Temukan ID voucher untuk digunakan dalam penghapusan sesi
        $tourVoucherId = $tourVoucher->id;

        // Hapus semua sesi yang terkait dengan voucher
        $this->modelVoucherTicket->where('tour_voucher_id', $tourVoucherId)->delete();

        // Hapus voucher
        $tourVoucher->delete();
    }
}
