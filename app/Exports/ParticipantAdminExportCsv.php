<?php

namespace App\Exports;

use Carbon\Carbon;
use App\Models\Event;
use App\Models\Participant;
use Maatwebsite\Excel\Events\AfterSheet;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class ParticipantAdminExportCsv implements FromQuery, WithHeadings, WithMapping, WithStyles, WithColumnWidths
{
    use Exportable;

    protected $uuid;

    protected $query;

    protected $relations;

    protected $sessionId;

    protected $classId;

    protected $checkIn;

    protected $free;

    protected $perPage;

    public function __construct(?string $query, string $uuid, array $relations = [], ?int $sessionId = null, ?int $classId = null, ?int $checkIn = null, ?int $free = null, int $perPage = 10)
    {
        $this->uuid = $uuid;

        $this->query = $query;

        $this->relations = $relations;

        $this->sessionId = $sessionId;

        $this->classId = $classId;

        $this->checkIn = $checkIn;

        $this->free = $free;

        $this->perPage = $perPage;
    }

    public function query()
    {
        $event = Event::where('uuid', $this->uuid)->first();

        $queryBuilder = Participant::query()
            ->with($this->relations)
            ->where('is_checkout', true)
            ->where('event_id', $event->id)
            ->where('is_free', '!=', 1)
            ->whereHas('eventTransaction', function ($query) {
                $query->where('is_checkout', true)
                    ->whereHas('transactions', function ($query) {
                        $query->where('status', 'paid');
                    });
            });

        if ($this->query) {
            $queryBuilder->where(function ($q) {
                $q->where('fullName', 'like', '%' . $this->query . '%')
                    ->orWhere('email', 'like', '%' . $this->query . '%')
                    ->orWhere('phone', 'like', '%' . $this->query . '%')
                    ->orWhere('domicile', 'like', '%' . $this->query . '%')
                    ->orWhereHas('eventVoucher', function ($voucherQuery) {
                        $voucherQuery->where('name', 'like', '%' . $this->query . '%');
                    })
                    ->orWhereHas('eventTransaction', function ($eventTransactionQuery) {
                        $eventTransactionQuery->where('code_booking', 'like', '%' . $this->query . '%');
                    });
            });
        }

        if (!is_null($this->free)) {
            $queryBuilder->whereHas('eventTransaction', function ($eventTransactionQuery) {
                $eventTransactionQuery->whereHas('transactions', function ($transactionQuery) {
                    $transactionQuery->where('channel', $this->free == 1 ? '=' : '!=', 'free');
                });
            });
        }

        if ($this->sessionId) {
            $queryBuilder->where('session_id', $this->sessionId);
        }

        if ($this->classId) {
            $queryBuilder->where('class_id', $this->classId);
        }

        if (!is_null($this->checkIn)) {
            $queryBuilder->where('check_in', $this->checkIn ? '!=' : '=', null);
        }

        return $queryBuilder;
    }

    public function headings(): array
    {
        return [
            'Event Name',
            'Domicile',
            'Name',
            'Number Phone',
            'Email',
            'Day Event',
            'Session Name',
            'Type Ticket / Class',
            'Voucher Name',
            'Voucher Code',
            'Price',
            'Session Promotion',
            'Discount',
            'Tax Value',
            'Real Service fee',
            'Service fee',
            'Platform Fee',
            'Total Payment',
            'Service fee',
            'Platform Fee',
            'Total Income',
            'Code Ticket',
            'Check In',
            'Payment Type',
            'Transaction Status',
            'Booking Date',
            'Deleted_at',
        ];
    }

    public function map($participant): array
    {
        $class = $participant->classes;

        $dateLabels = $class->getSessionDatesWithLabels();

        $sessionDate = $participant->session->date;

        $dateLabel = $dateLabels->get(Carbon::parse($sessionDate)->format('Y-m-d'), $sessionDate);

        return [
            $participant->event->name,
            $participant->domicile,
            $participant->fullName,
            $participant->phone,
            $participant->email,
            $dateLabel . ' (' . Carbon::parse($participant->session->date)->format('Y-m-d') . ')',
            $participant->session_name,
            $participant->class_name,
            $participant->voucher_name ?? 'N/A',
            $participant->eventVoucher->code ?? 'N/A',
            $this->formatRupiah($participant->price_before_promo),
            $this->formatRupiah($participant->price_after_promo !== null ? round($participant->price_before_promo - $participant->price_after_promo) : 0),
            $this->formatRupiah($participant->voucher),
            $this->formatRupiah($participant->tax_value),
            $this->formatRupiah($participant->pg_fee - $participant->real_pg_fee),
            $this->formatRupiah($participant->pg_fee),
            $this->formatRupiah($participant->is_mdr_customer ? $participant->fee : 0),
            $this->formatRupiah($participant->total),
            $this->formatRupiah($participant->pg_fee),
            $this->formatRupiah($participant->fee),
            $this->formatRupiah($participant->total - $participant->fee - $participant->pg_fee),
            $participant->code,
            $participant->check_in ?? 'N/A',
            $participant->eventTransaction->transactions->channel ?? 'N/A',
            $participant->eventTransaction->transactions->status ?? 'N/A',
            Carbon::parse($participant->eventTransaction->transactions->paid_at)->format('Y-m-d H:i'),
            $participant->deleted_at ? Carbon::parse($participant->deleted_at)->format('Y-m-d H:i') : '',
        ];
    }

    private function formatRupiah($value)
    {
        return 'Rp ' . number_format($value, 2, ',', '.');
    }

    public function styles(Worksheet $sheet)
    {
        return [
            // Service Fee & Platform Fee (Merah)
            'S' => ['font' => ['color' => ['rgb' => 'FF0000']]], // Kolom Service Fee
            'T' => ['font' => ['color' => ['rgb' => 'FF0000']]], // Kolom Platform Fee

            // Total Income (Hijau)
            'U' => ['font' => ['color' => ['rgb' => '008000']]], // Kolom Total Income

            // Bold the header row
            1 => ['font' => ['bold' => true]],
        ];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $sheet = $event->sheet->getDelegate();
                $highestRow = $sheet->getHighestRow();
                $highestColumn = $sheet->getHighestColumn();

                for ($row = 2; $row <= $highestRow; $row++) {
                    $deletedAtCell = 'X' . $row; // Kolom Deleted_at
                    $deletedAtValue = $sheet->getCell($deletedAtCell)->getValue();

                    if (!empty($deletedAtValue)) {
                        // Jika deleted_at ADA isinya → baris merah
                        $sheet->getStyle("A{$row}:{$highestColumn}{$row}")->applyFromArray([
                            'font' => ['color' => ['rgb' => 'FF0000']], // Warna teks merah
                            'fill' => [
                                'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                                'startColor' => ['rgb' => 'FFE0E0'], // Background merah muda
                            ],
                        ]);
                    } else {
                        // Jika deleted_at NULL → baris tetap default atau warna lain
                        $sheet->getStyle("A{$row}:{$highestColumn}{$row}")->applyFromArray([
                            'font' => ['color' => ['rgb' => '000000']], // Warna teks hitam normal
                            'fill' => [
                                'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                                'startColor' => ['rgb' => 'FFFFFF'], // Background putih (default)
                            ],
                        ]);
                    }
                }
            },
        ];
    }

    public function columnWidths(): array
    {
        return [
            'A' => 30,
            'B' => 30,
            'C' => 30,
            'D' => 30,
            'E' => 30,
            'F' => 30,
            'G' => 20,
            'H' => 20,
            'I' => 20,
            'J' => 20,
            'K' => 20,
            'L' => 20,
            'M' => 20,
            'N' => 20,
            'O' => 20,
            'P' => 20,
            'Q' => 20,
            'R' => 20,
            'S' => 20,
            'T' => 20,
            'U' => 20,
            'V' => 20,
            'W' => 20,
            'X' => 20,
            'Y' => 20,
            'Z' => 20,
            'AA' => 20,
        ];
    }
}
