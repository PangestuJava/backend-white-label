<?php

namespace App\Services\Admin;

use App\Models\Tour;
use App\Models\TicketTour;
use App\Traits\HasBasicCrud;
use App\Traits\HasBasicSearch;
use Illuminate\Support\Facades\DB;
use App\Models\TicketTourPromotion;
use App\Traits\Http\HasHttpResponse;

/**
 * Class TicketTourPromotionService.
 */
class TicketTourPromotionService
{
    use HasBasicCrud, HasHttpResponse, HasBasicSearch;

    protected $model, $tour, $ticketTour;

    public function __construct(TicketTour $ticketTour, Tour $tour, TicketTourPromotion $ticketTourPromotion)
    {
        $this->model = $ticketTourPromotion;

        $this->tour = $tour;

        $this->ticketTour = $ticketTour;
    }

    public function createTicketTourPromotion(array $data, int $id)
    {

        try {
            DB::beginTransaction();
            $ticketTour = $this->ticketTour->where('id', $id)->first();
            $priceDomestic = $ticketTour->price_domestic;
            $priceForeigner = $ticketTour->price_foreigner;

            $data['tour_id'] = $ticketTour->tour_id;
            $data['ticket_tour_id'] = $ticketTour->id;
            // $data['price_before_promo_domestic'] = $priceDomestic;
            // $data['price_before_promo_foreigner'] = $priceForeigner;

            // if ($data['type'] === 'nominal') {
            //     if ($data['value'] > $priceDomestic || $data['value'] > $priceForeigner) {
            //         throw new \Exception('Nominal value cannot exceed the price before promo for domestic or foreigner.');
            //     }
            //     // Jika tipe nominal, harga setelah promo domestic = harga sebelum promo foreigner - value
            //     $data['price_after_promo_domestic'] = $priceDomestic - $data['value'];
            //     $data['price_after_promo_foreigner'] = $priceForeigner - $data['value'];
            // } elseif ($data['type'] === 'percent') {
            //     // Jika tipe percent, hitung persentase dan jadikan nominal dulu
            //     $discountValue = ($data['value'] / 100) * $priceDomestic;
            //     $discountValueForeigner = ($data['value'] / 100) * $priceForeigner;
            //     $data['price_after_promo_domestic'] = $priceDomestic - $discountValue;
            //     $data['price_after_promo_foreigner'] = $priceForeigner - $discountValueForeigner;
            // }


            $promotion = $this->model->withTrashed()->where('tour_id', $data['tour_id'])
                ->where('ticket_tour_id', $data['ticket_tour_id'])
                ->first();

            if ($promotion) {
                // Jika ditemukan dan sudah dihapus, restore data
                if ($promotion->trashed()) {
                    $promotion->restore();
                }
                // Update dengan data baru
                $promotion->update($data);
                $ticketTourPromotion = $promotion;
            } else {
                // Jika tidak ditemukan, buat data baru
                $ticketTourPromotion = $this->model->create($data);
            }

            DB::commit();

            return $ticketTourPromotion;
        } catch (\Exception $e) {
            DB::rollBack();

            throw $e; // Atau return response error jika ini dalam konteks API
        }
    }

    // public function UpdateTicketTourPromotion(array $data, int $id)
    // {

    //     try {
    //         DB::beginTransaction();
    //         $ticketTourPromotion = $this->model->where('id', $id)->first();
    //         $ticketTour = $this->ticketTour->where('id', $ticketTourPromotion->ticket_tour_id)->first();
    //         $priceDomestic = $ticketTour->price_domestic;
    //         $priceForeigner = $ticketTour->price_foreigner;


    //         $data['price_before_promo_domestic'] = $priceDomestic;
    //         $data['price_before_promo_foreigner'] = $priceForeigner;

    //         if ($data['type'] === 'nominal') {
    //             // Jika tipe nominal, harga setelah promo domestic = harga sebelum promo foreigner - value
    //             $data['price_after_promo_domestic'] = $priceDomestic - $data['value'];
    //             $data['price_after_promo_foreigner'] = $priceForeigner - $data['value'];
    //         } elseif ($data['type'] === 'percent') {
    //             // Jika tipe percent, hitung persentase dan jadikan nominal dulu
    //             $discountValue = ($data['value'] / 100) * $priceDomestic;
    //             $discountValueForeigner = ($data['value'] / 100) * $priceForeigner;
    //             $data['price_after_promo_domestic'] = $priceDomestic - $discountValue;
    //             $data['price_after_promo_foreigner'] = $priceForeigner - $discountValueForeigner;
    //         }


    //         $ticketTourPromotion->update($data);

    //         DB::commit();

    //         return $ticketTourPromotion;
    //     } catch (\Exception $e) {
    //         DB::rollBack();

    //         throw $e; // Atau return response error jika ini dalam konteks API
    //     }
    // }
}