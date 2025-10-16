<?php

namespace App\Services\Admin;

use App\Models\FeedBack;
use App\Traits\HasBasicCrud;
use App\Traits\Http\HasHttpResponse;

/**
 * Class FeedBackService.
 */
class FeedBackService
{
    use HasBasicCrud, HasHttpResponse;

    protected $model;

    public function __construct(FeedBack $feedBack)
    {
        $this->model = $feedBack;
    }

    public function getAllFeedBack(?string $type = null, ?string $rate = null)
    {
        return $this->model
            ->when($type, function ($query, $type) {
                $query->where('type', $type);
            })
            ->when($rate, function ($query, $rate) {
                $query->where('rate', $rate);
            })
            ->orderBy('created_at', 'desc')
            ->paginate(10);
    }

    public function getCountByRate(?string $type = null, ?string $rate = null)
    {
        $count = $this->model
            ->when($type, function ($query, $type) {
                $query->where('type', $type);
            })
            ->when($rate, function ($query, $rate) {
                $query->where('rate', $rate);
            })
            ->get();

        return [
            'sangat_sulit' => $count->where('rate', 'SANGAT_SULIT')->count(),
            'sulit' => $count->where('rate', 'SULIT')->count(),
            'biasa_aja' => $count->where('rate', 'BIASA_AJA')->count(),
            'mudah' => $count->where('rate', 'MUDAH')->count(),
            'sangat_mudah' => $count->where('rate', 'SANGAT_MUDAH')->count(),
        ];
    }
}
