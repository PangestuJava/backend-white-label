<?php

namespace App\Services\Admin;

use App\Traits\HasBasicCrud;
use App\Traits\HasBasicSearch;
use App\Traits\Http\HasHttpResponse;
use Spatie\Activitylog\Models\Activity;

/**
 * Class ActivityLogService.
 */
class ActivityLogService
{
    use HasBasicCrud, HasHttpResponse, HasBasicSearch;

    protected $model;

    public function __construct(Activity $activityActivity)
    {
        $this->model = $activityActivity;
    }

    public function getAllActivityLogs(array $relations = [], int $perPage = 10, ?string $search = null)
    {
        return Activity::with(array_merge($relations, [
            'causer' => function ($query) {
                $query->withTrashed();
            }
        ]))
            ->whereNotNull('causer_id') // Pastikan hanya yang memiliki causer
            ->where(function ($query) {
                $query->whereRaw("
                JSON_VALID(properties)
                AND LENGTH(JSON_UNQUOTE(JSON_EXTRACT(properties, '$.attributes'))) > 2
            ")->orWhereRaw("
                JSON_VALID(properties)
                AND LENGTH(JSON_UNQUOTE(JSON_EXTRACT(properties, '$.old'))) > 2
            ");
            })
            ->when($search, function ($query) use ($search) {
                $query->whereHas('causer', function ($subQuery) use ($search) {
                    $subQuery->withTrashed()->where('email', 'like', "%{$search}%"); // ← pastikan ini juga pakai withTrashed
                });
            })
            ->orderBy('created_at', 'desc')
            ->paginate($perPage);
    }
}
