<?php

namespace App\Services\Company;

use Carbon\Carbon;
use App\Traits\HasBasicCrud;
use App\Models\EventTransaction;
use App\Traits\Http\HasHttpResponse;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

/**
 * Class QrService.
 */
class CompanyScanService
{
    use HasBasicCrud, HasHttpResponse;

    protected $model;

    public function __construct(EventTransaction $eventTransaction)
    {
        $this->model = $eventTransaction;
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
