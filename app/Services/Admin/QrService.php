<?php

namespace App\Services\Admin;

use Carbon\Carbon;
use App\Traits\HasBasicCrud;
use App\Models\EventTransaction;
use App\Traits\Http\HasHttpResponse;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

/**
 * Class QrService.
 */
class QrService
{
    use HasBasicCrud, HasHttpResponse;

    protected $model;

    public function __construct(EventTransaction $eventTransaction)
    {
        $this->model = $eventTransaction;
    }

    public function qrDetail(string $uuid, array $relations = [])
    {
        $data = $this->model->where('user_id', auth()->id())
            ->where('uuid', $uuid)
            ->where('is_checkout', true)
            ->whereHas('participants', function ($query) {
                $query->where('is_checkout', true);
            })
            ->whereHas('transactions', function ($query) {
                $query->where('status', 'paid');
            })
            ->with($relations)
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

    public function qrPublic(string $uuid, array $relations = [])
    {
        $data = $this->model->where('uuid', $uuid)
            ->where('is_checkout', true)
            ->whereHas('participants', function ($query) {
                $query->where('is_checkout', true);
            })
            ->whereHas('transactions', function ($query) {
                $query->where('status', 'paid');
            })
            ->with($relations)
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

    public function getCode(string $uuid, string $code, array $relations = [])
    {
        $eventTransaction = $this->model
            ->where('is_checkout', true)
            ->whereHas('participants', function ($query) use ($code) {
                $query->where('code', $code);
                $query->where('is_checkout', true);
            })
            ->whereHas('event', function ($query) use ($uuid) {
                $query->where('uuid', $uuid);
            })
            ->whereHas('transactions', function ($query) {
                $query->where('status', 'paid');
            })
            ->with($relations)
            ->first();

        $this->handleResourceNotExist($eventTransaction, 'Participant not found or no matching transactions.');

        $participant = $eventTransaction->participants->firstWhere('code', $code);

        $this->handleResourceNotExist($participant, 'Participant not found or no matching transactions.');

        return $participant;
    }

    public function getPublic(string $uuid, string $code, array $relations = [])
    {
        $eventTransaction = $this->model
            ->where('uuid', $uuid)
            ->where('is_checkout', true)
            ->whereHas('participants', function ($query) use ($code) {
                $query->where('code', $code);
                $query->where('is_checkout', true);
            })
            ->whereHas('transactions', function ($query) {
                $query->where('status', 'paid');
            })
            ->with($relations)
            ->first();

        $this->handleResourceNotExist($eventTransaction, 'Participant not found or no matching transactions.');

        if ($eventTransaction->participants->isNotEmpty()) {
            $eventTransaction->participants->transform(function ($participant) {
                $dataToEncode = $participant->code;

                $svgString = QrCode::size(175)->format('svg')->generate($dataToEncode);

                $participant->qr_code = base64_encode($svgString);

                return $participant;
            });
        }

        $participant = $eventTransaction->participants->firstWhere('code', $code);

        $this->handleResourceNotExist($participant, 'Participant not found or no matching transactions.');

        return $participant;
    }

    public function storeQr(string $uuid, string $code, array $relations = [])
    {
        $eventTransaction = $this->model
            ->where('is_checkout', true)
            ->whereHas('participants', function ($query) use ($code) {
                $query->where('code', $code);
                $query->where('is_checkout', true);
            })
            ->whereHas('event', function ($query) use ($uuid) {
                $query->where('uuid', $uuid);
            })
            ->whereHas('transactions', function ($query) {
                $query->where('status', 'paid');
            })
            ->with($relations)
            ->first();

        $this->handleResourceNotExist($eventTransaction, 'Participant not found or no matching transactions.');

        $participant = $eventTransaction->participants->firstWhere('code', $code);

        $this->handleResourceNotExist($participant, 'Participant not found or no matching transactions.');

        if ($participant->check_in !== null) {
            abort(404, 'QR Already Redeemed');
        }

        $participant->update([
            'check_in' => Carbon::now(),
        ]);

        return $participant;
    }
}
