<?php

namespace Database\Seeders\Data;

use App\Models\TicketTour;
use App\Models\TourVoucher;
use Illuminate\Database\Seeder;
use App\Models\TourVoucherTicket;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class TourVoucherTicketSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        // Ambil semua data dari tour_vouchers
        $tourVouchers = TourVoucher::all();

        if ($tourVouchers->isEmpty()) {
            $this->command->info('Tabel tour_vouchers tidak memiliki data.');
            return;
        }

        foreach ($tourVouchers as $voucher) {
            // Cari ticket_tours dengan tour_id yang sesuai dengan tour_id dari voucher
            $ticketTours = TicketTour::where('tour_id', $voucher->tour_id)->get();

            // Pastikan ada tiket yang cocok dengan tour_id dari voucher
            if ($ticketTours->isEmpty()) {
                $this->command->info("Tidak ada ticket_tours untuk tour_id {$voucher->tour_id} pada tour_voucher_id {$voucher->id}.");
                continue;
            }

            foreach ($ticketTours as $ticket) {
                // Membuat entri pada tabel tour_voucher_tickets
                TourVoucherTicket::create([
                    'tour_id' => $voucher->tour_id,
                    'tour_voucher_id' => $voucher->id,
                    'ticket_tour_id' => $ticket->id,
                ]);
            }
        }
    }
}
