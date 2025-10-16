<?php

namespace App\Services\Company;

use App\Models\User;
use App\Models\Event;
use App\Models\MediaEvent;
use App\Traits\HasBasicCrud;
use App\Traits\HasFileUpload;
use App\Traits\HasBasicSearch;
use Illuminate\Support\Facades\DB;
use App\Traits\Http\HasHttpResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\Pagination\LengthAwarePaginator;

/**
 * Class CompanyEventService.
 */
class CompanyEventService
{
    use HasBasicCrud, HasHttpResponse, HasFileUpload, HasBasicSearch;

    protected $model, $relationModel;

    public function __construct(Event $event, MediaEvent $mediaEvent)
    {
        $this->model = $event;

        $this->relationModel = $mediaEvent;

        $this->setModel($event, $mediaEvent);
    }

    public function getEvent(array $relation = [], int $perPage = 10, ?string $query = null, array $searchableColumns = []): LengthAwarePaginator
    {
        $companyAccountId = auth()->user()->companyAccount?->id;
        $companyIds = auth()->user()->companies?->pluck('id') ?? [];

        $queryBuilder = $this->model
            ->when($companyAccountId, function ($query) use ($companyAccountId) {
                $query->where('company_id', $companyAccountId);
            })
            ->when(!$companyAccountId && !empty($companyIds), function ($query) use ($companyIds) {
                $query->whereIn('company_id', $companyIds);
            })
            ->with($relation);

        if (!empty($query) && !empty($searchableColumns)) {
            $queryBuilder->where(function ($q) use ($query, $searchableColumns) {
                foreach ($searchableColumns as $column) {
                    $q->orWhere($column, 'like', '%' . $query . '%');
                }
            });
        }

        return $queryBuilder->latest()->paginate($perPage);
    }

    public function createEvent(array $data)
    {
        DB::beginTransaction();

        try {
            $this->handleResourceNotExist(auth()->user()->companyAccount, 'Perform the creation using the company account.');
            $data['company_id'] = auth()->user()->companyAccount->id;
            $data['is_internal'] = false;

            $images = $data['image'];
            unset($data['image']);

            $event = $this->create($data);

            if (isset($images) && is_array($images)) {
                $filePaths = $this->storeFiles($images, 'image', $this->relationModel);

                foreach ($filePaths as $filePath) {
                    $this->relationModel->create([
                        'event_id' => $event->id,
                        'image' => $filePath,
                    ]);
                }
            }

            $this->syncUsersWithRoles($event, $data['users'] ?? null, 'Management Event User');

            DB::commit();

            return $event;
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function updateEventByUuid(string $uuid, array $data)
    {
        $event = $this->findByUuidParent($uuid);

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
        $defaultUserIds = [1, auth()->user()->companyAccount->company_account_id, $event->company->user_id];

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
