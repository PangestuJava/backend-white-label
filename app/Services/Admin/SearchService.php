<?php

namespace App\Services\Admin;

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
class SearchService
{
    use HasBasicCrud, HasHttpResponse;

    protected $permission;

    protected $user;

    protected $brand;

    protected $company;

    protected $classes;

    protected $tourType;

    public function __construct(Permission $permission, User $user, Brand $brand, Company $company, Classes $classes, TourType $tourType)
    {
        $this->permission = $permission;

        $this->user = $user;

        $this->brand = $brand;

        $this->company = $company;

        $this->classes = $classes;

        $this->tourType = $tourType;
    }

    public function getAllPermission(?string $query = null)
    {
        $permissions = $this->permission->get(['group', 'name'])
            ->groupBy('group')
            ->map(function ($permissions, $group) {
                return [
                    'group' => $group,
                    'name' => $permissions->pluck('name')
                ];
            })
            ->values();
        $this->handleResourceNotExist($permissions);

        return $permissions;
    }

    public function getAllAdmin(?string $query = null)
    {
        $queryBuilder = $this->user->where('deleted_at', null)->newQuery();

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

    public function getAllBrands(?string $query)
    {
        $queryBuilder = $this->brand->where('approval', 'approve')->newQuery();

        if ($query) {
            $queryBuilder->where(function ($queryBuilder) use ($query) {
                $queryBuilder->where('name', 'like', '%' . $query . '%')
                    ->orWhere('slug', 'like', '%' . $query . '%');
            });
        } else {
            return collect([]);
        }

        return $queryBuilder->get(['id', 'name', 'slug'])
            ->map(function ($brand) {
                return [
                    'value' => $brand->id,
                    'label' => $brand->name,
                ];
            });
    }

    public function getAllCompanies(?string $query)
    {
        $queryBuilder = $this->company->where('approval', 'approve')->newQuery();

        if ($query) {
            $queryBuilder->where(function ($queryBuilder) use ($query) {
                $queryBuilder->where('name', 'like', '%' . $query . '%')
                    ->orWhere('slug', 'like', '%' . $query . '%');
            });
        } else {
            return collect([]);
        }

        return $queryBuilder->get(['id', 'name'])
            ->map(function ($brand) {
                return [
                    'value' => $brand->id,
                    'label' => $brand->name,
                ];
            });
    }

    public function getAllClassesByUuidEvent(int $eventId)
    {
        $classes = $this->classes->where('event_id', $eventId)->get(['id', 'name']);

        $this->handleResourceNotExist($classes);

        return $classes->map(function ($class) {
            return [
                'value' => $class->id,
                'label' => $class->name,
            ];
        });
    }

    public function getAllTourTypes(?string $query)
    {
        $queryBuilder = $this->tourType->newQuery();

        if ($query) {
            $queryBuilder->where(function ($queryBuilder) use ($query) {
                $queryBuilder->where('name', 'like', '%' . $query . '%');
            });
        } else {
            return collect([]);
        }

        return $queryBuilder->get(['id', 'name'])
            ->map(function ($brand) {
                return [
                    'value' => $brand->id,
                    'label' => $brand->name,
                ];
            });
    }
}
