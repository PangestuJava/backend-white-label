<?php

namespace App\Services\Public;

use App\Models\Banner;
use App\Models\TourType;
use App\Traits\HasBasicCrud;
use App\Models\CityDestination;
use App\Models\ProductCategory;
use Illuminate\Support\Facades\DB;
use App\Traits\Http\HasHttpResponse;

/**
 * Class PublicListService.
 */
class PublicListService
{
    use HasBasicCrud, HasHttpResponse;

    protected $model;

    protected $productCategory;

    public function __construct(TourType $tourType, ProductCategory $productCategory)
    {
        $this->model = $tourType;

        $this->productCategory = $productCategory;
    }

    public function getTourType()
    {
        // Mengambil semua tipe tur
        $tours = $this->model->all();

        $this->handleResourceNotExist($tours);

        return $tours->map(function ($tour) {
            return [
                'value' => $tour->id,
                'label' => $tour->name,
            ];
        });
    }

    public function getCountries(array $filters = [])
    {
        $query = CityDestination::select('country')
            ->distinct()
            ->orderBy('country');

        return $query->pluck('country');
    }

    public function getCity(array $filters = [])
    {
        $query = CityDestination::select('name')
            ->distinct()
            ->orderBy('name');

        return $query->pluck('name');
    }

    public function getProductCategory()
    {
        $category = $this->productCategory->get();

        return $category->map(function ($cat) {
            return [
                'value' => $cat->id,
                'label' => $cat->name,
            ];
        });
    }

    public function listCountries(?string $search = null)
    {
        $query = DB::table('countries')
            ->select('name', DB::raw("CONCAT('+', dial_code) as dial_code"), 'code');

        if (!is_null($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('code', 'like', '%' . $search . '%')
                    ->orWhere('name', 'like', '%' . $search . '%');
            });
        }

        return $query->get();
    }
}
