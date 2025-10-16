<?php

namespace App\Services\Company;

use App\Models\Event;
use App\Models\EventVoucher;
use App\Traits\HasBasicCrud;
use Illuminate\Support\Facades\DB;
use App\Models\EventVoucherSession;
use App\Traits\Http\HasHttpResponse;

/**
 * Class CompanyEventVoucherService.
 */
class CompanyEventVoucherService
{
    use HasBasicCrud, HasHttpResponse;

    protected $model;

    protected $modelEvent;

    protected $modelVoucherSession;

    public function __construct(EventVoucher $eventVoucher, Event $event, EventVoucherSession $eventVoucherSession)
    {
        $this->model = $eventVoucher;

        $this->modelEvent = $event;

        $this->modelVoucherSession = $eventVoucherSession;
    }

    public function searchEventVouchers(?string $query, string $uuid, int $perPage = 10)
    {
        $event = $this->modelEvent->where('uuid', $uuid)->first();
        $this->handleResourceNotExist($event);

        $queryBuilder = $this->model->where('event_id', $event->id);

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

    public function createEventVoucher(array $data, string $uuid)
    {
        try {
            DB::beginTransaction();
            // Temukan event berdasarkan UUID
            $event = $this->modelEvent->where('uuid', $uuid)->first();
            $this->handleResourceNotExist($event);

            $data['event_id'] = $event->id;

            // Buat voucher
            $eventVoucher = $this->model->create($data);

            // Jika ada data sesi yang terkait, simpan ke tabel EventVoucherSession
            if (!empty($data['sessions'])) {
                foreach ($data['sessions'] as $session) {

                    $sessionData = [
                        'event_id' => $event->id,
                        'event_voucher_id' => $eventVoucher->id,
                        'session_id' => $session,
                    ];

                    // Simpan sesi ke tabel EventVoucherSession
                    $this->modelVoucherSession->create($sessionData);
                }
            }

            DB::commit();

            return $eventVoucher;
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e; // Atau return response error jika ini dalam konteks API
        }
    }

    public function updateEventVoucher(array $data, string $uuid)
    {
        // Temukan voucher berdasarkan UUID
        $eventVoucher = $this->findByUuid($uuid);

        $eventVoucherId = $eventVoucher->id;

        // Perbarui data voucher
        $eventVoucher->update($data);

        // Jika ada data sesi yang terkait, perbarui tabel EventVoucherSession
        if (!empty($data['sessions'])) {

            $inputSessionIds = array_column($data['sessions'], 'session_id');
            $existingSessions = $this->modelVoucherSession->where('event_voucher_id', $eventVoucherId)->get();

            // Hapus sesi yang tidak ada dalam inputan baru
            foreach ($existingSessions as $session) {
                if (!in_array($session->session_id, $inputSessionIds)) {
                    $session->delete();
                }
            }

            foreach ($data['sessions'] as $session) {
                $sessionData = [
                    'event_id' => $eventVoucher->event_id,
                    'event_voucher_id' => $eventVoucher->id,
                    'session_id' => $session,
                ];

                // Temukan atau buat sesi ke tabel EventVoucherSession
                $this->modelVoucherSession->updateOrCreate(
                    [
                        'event_voucher_id' => $eventVoucherId,
                        'session_id' => $session,
                    ],
                    $sessionData
                );
            }
        }

        return $eventVoucher;
    }

    public function deleteEventVoucher(string $uuid)
    {
        // Temukan voucher berdasarkan UUID
        $eventVoucher = $this->findByUuid($uuid);

        // Temukan ID voucher untuk digunakan dalam penghapusan sesi
        $eventVoucherId = $eventVoucher->id;

        // Hapus semua sesi yang terkait dengan voucher
        $this->modelVoucherSession->where('event_voucher_id', $eventVoucherId)->delete();

        // Hapus voucher
        $eventVoucher->delete();
    }
}
