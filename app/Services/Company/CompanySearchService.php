<?php

namespace App\Services\Company;

use App\Models\User;
use App\Models\Brand;
use App\Models\Classes;
use App\Models\Company;
use App\Models\TourType;
use App\Traits\HasBasicCrud;
use App\Traits\Http\HasHttpResponse;
use Spatie\Permission\Models\Permission;

/**
 * Class SearchService.
 */
class CompanySearchService
{
    use HasBasicCrud, HasHttpResponse;

    protected $user;

    public function __construct(User $user)
    {
        $this->user = $user;
    }

    public function getAllUser(?string $query = null)
    {
        $queryBuilder = $this->user->where('deleted_at', null)->where('is_admin', false)->where('is_company', false)->newQuery();

        if ($query) {
            $queryBuilder->where(function ($queryBuilder) use ($query) {
                $queryBuilder->where('email', 'like', '%' . $query . '%');
            });
        } else {
            return collect([]);
        }

        return $queryBuilder->get(['id', 'email'])
            ->map(function ($user) {
                return [
                    'value' => $user->id,
                    'label' => $user->email,
                ];
            });
    }
}
