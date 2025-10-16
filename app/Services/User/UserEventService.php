<?php

namespace App\Services\User;

use Carbon\Carbon;
use App\Models\User;
use App\Models\Brand;
use App\Models\Event;
use App\Models\Classes;
use App\Models\UserEvent;
use App\Models\MediaEvent;
use App\Traits\HasBasicCrud;
use App\Traits\HasFileUpload;
use Illuminate\Support\Facades\DB;
use App\Traits\Http\HasHttpResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\Pagination\LengthAwarePaginator;

/**
 * Class UserEventService.
 */
class UserEventService
{
    use HasHttpResponse, HasBasicCrud, HasFileUpload;

    protected $model;

    protected $relationModel;

    public function __construct(Event $event, MediaEvent $mediaEvent)
    {
        $this->model = $event;

        $this->relationModel = $mediaEvent;

        $this->setModel($event, $mediaEvent);
    }

    public function getEvent(array $relation = [], int $perPage = 10, ?string $query = null, array $searchableColumns = []): LengthAwarePaginator
    {
        $userEventIds = UserEvent::where('user_id', auth()->id())->pluck('event_id')->toArray();

        $queryBuilder = $this->model->whereIn('id', $userEventIds)->with($relation);

        if (!empty($query) && !empty($searchableColumns)) {
            $queryBuilder->where(function ($q) use ($query, $searchableColumns) {
                foreach ($searchableColumns as $column) {
                    $q->orWhere($column, 'like', '%' . $query . '%');
                }
            });
        }

        return $queryBuilder->latest()->paginate($perPage);
    }

    public function updateEventByUuid(string $uuid, array $data)
    {
        $event = $this->findByUuidParent($uuid);

        $data['tax'] = 0;

        $event->update($data);

        if (isset($data['image']) && is_array($data['image'])) {
            $files = $data['image'];

            $filePaths = $this->storeFiles($files, 'image', $this->relationModel);

            foreach ($filePaths as $filePath) {
                $this->relationModel->create([
                    'event_id' => $event->id,
                    'image' => $filePath
                ]);
            }
        }

        if (isset($data['image_trash']) && is_array($data['image_trash'])) {
            $imagesToDelete = $this->relationModel->whereIn('uuid', $data['image_trash'])->get();

            foreach ($imagesToDelete as $image) {
                Storage::delete($image->image);
                $image->delete();
            }
        }

        $this->syncUsersWithRoles($event, $data['users'] ?? null, 'Management Event User');

        return $event;
    }

    public function updateEventStatus(string $uuid)
    {
        $event = $this->findByUuid($uuid);

        $event->is_active = !$event->is_active;

        $event->save();
    }

    /**
     * Sinkronisasi pengguna dengan event dan tetapkan role jika diperlukan.
     *
     * @param  \App\Models\Event  $event
     * @param  array|null  $userIds
     * @param  string|null  $role
     * @return void
     */
    protected function syncUsersWithRoles(Event $event, ?array $userIds = [], ?string $role = null): void
    {
        $defaultUserIds = [1, auth()->id(), $event->company->company_account_id, $event->company->user_id];

        // Gabungkan user IDs yang ada
        $allUserIds = array_unique(array_merge($defaultUserIds, $userIds ?? []));

        // Sinkronisasi pengguna dengan event
        $event->users()->sync($allUserIds);

        // Tetapkan role jika ada
        if ($role) {
            foreach ($allUserIds as $userId) {
                $user = User::find($userId);
                if ($user) {
                    $user->assignRole($role);
                }
            }
        }
    }
}
