<?php

namespace App\Services\Public;

use App\Models\EventTransaction;
use App\Traits\Http\HasHttpResponse;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

/**
 * Class PublicQrService.
 */
class PublicQrService
{
    use HasHttpResponse;

    protected $model;

    public function __construct(EventTransaction $eventTransaction)
    {
        $this->model = $eventTransaction;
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
            ->with(array_merge($relations, ['event' => function ($query) {
                $query->withTrashed();
            }]))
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
}
