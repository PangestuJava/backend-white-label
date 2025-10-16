<?php

namespace App\Exports;

use Carbon\Carbon;
use App\Models\Withdraw;
use App\Models\Participant;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class ParticipantExportDetailHistoryCsv implements FromQuery, WithHeadings, WithMapping, WithStyles, WithColumnWidths
{
    use Exportable;

    protected $uuid;

    public function __construct(string $uuid)
    {
        $this->uuid = $uuid;
    }

    public function query()
    {
        $withdraw = Withdraw::where('uuid', $this->uuid)->first();

        if (!$withdraw) {
            return Participant::whereRaw('1 = 0'); // Return query kosong jika withdraw tidak ditemukan
        }

        $startDate = Carbon::parse($withdraw->start_date)->startOfDay();
        $endDate = Carbon::parse($withdraw->end_date)->endOfDay();

        return Participant::whereHas('eventTransaction.transactions', function ($query) use ($startDate, $endDate, $withdraw) {
            $query->where('channel', '!=', 'free')
                ->whereBetween('paid_at', [$startDate, $endDate])
                ->whereHas('eventTransaction.event', function ($query) use ($withdraw) {
                    $query->where('company_id', $withdraw->company_id);
                });
        })
            ->where('withdraw_id', $withdraw->id)
            ->with(['eventTransaction.transactions', 'eventTransaction.event']);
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
