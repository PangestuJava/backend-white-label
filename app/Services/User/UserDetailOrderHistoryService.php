<?php

namespace App\Services\User;

use App\Models\Tour;
use App\Traits\HasBasicCrud;
use App\Models\TourTransaction;
use App\Models\EventTransaction;
use App\Traits\Http\HasHttpResponse;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

/**
 * Class UserDetailOrderHistoryService.
 */
class UserDetailOrderHistoryService
{
    use HasBasicCrud, HasHttpResponse;

    protected $model;

    protected $tourTransaction;

    protected $eventTransaction;

    public function __construct(Tour $tour, TourTransaction $tourTransaction, EventTransaction $eventTransaction)
    {
        $this->model = $tour;

        $this->tourTransaction = $tourTransaction;

        $this->eventTransaction = $eventTransaction;
    }

    public function getDetailPaymentInvoice(string $uuid)
    {
        $tourTransaction = $this->tourTransaction
            ->with([
                'tourParticipants' => function ($query) {
                    $query->where('is_checkout', true);
                },
                'ticketTour',
                'transaction',
                'tourVoucher',
                'tour' => function ($query) {
                    $query->withTrashed(); // Sertakan data yang dihapus
                },
                'tour.company',
                'tour.brand',
            ])
            ->where('uuid', $uuid)
            ->where('is_checkout', true)
            ->whereHas('tourParticipants', function ($query) {
                $query->where('is_checkout', true);
            })
            ->whereHas('transaction')
            ->first();

        $this->handleResourceNotExist($tourTransaction, 'slug and transaction not matching');

        return $tourTransaction;
    }

    public function qrDetail(string $uuid, array $relations = [])
    {
        $data = $this->eventTransaction->where('user_id', auth()->id())
            ->where('uuid', $uuid)
            ->where('is_checkout', true)
            ->whereHas('participants', function ($query) {
                $query->where('is_checkout', true);
            })
            ->whereHas('transactions', function ($query) {
                $query->where('status', 'paid');
            })
            ->with(array_merge($relations, ['event' => function ($query) {
                $query->withTrashed();
            }]))
            ->first();

        $this->handleResourceNotExist($data);

        if ($data->participants->isNotEmpty()) {
            $data->participants->transform(function ($participant) {
                $dataToEncode = $participant->code;

                $svgString = QrCode::size(175)->format('svg')->generate($dataToEncode);

                $participant->qr_code = base64_encode($svgString);

                return $participant;
            });
        }

        return $data;
    }
}
