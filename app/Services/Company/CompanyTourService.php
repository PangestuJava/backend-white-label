<?php

namespace App\Services\Company;

use Carbon\Carbon;
use App\Models\Tour;
use App\Models\Brand;
use App\Models\MediaTour;
use App\Models\TicketTour;
use App\Traits\HasBasicCrud;
use App\Traits\HasFileUpload;
use App\Models\TourHasRundown;
use App\Traits\HasBasicSearch;
use App\Models\CityDestination;
use App\Models\TicketTourHasQuota;
use Illuminate\Support\Facades\DB;
use App\Traits\Http\HasHttpResponse;
use Illuminate\Support\Facades\Storage;

/**
 * Class CompanyTourService.
 */
class CompanyTourService
{
    use HasBasicCrud, HasHttpResponse, HasBasicSearch, HasFileUpload;

    protected $model;

    protected $relationModel;

    protected $rundown;

    public function __construct(Tour $tour, MediaTour $mediaTour, TourHasRundown $rundown)
    {
        $this->model = $tour;

        $this->relationModel = $mediaTour;

        $this->rundown = $rundown;
    }

    public function storeTour(array $data)
    {
        $user = auth()->id();

        try {
            $brand = Brand::where('id', $data['brand_id'])->first();
            $this->handleResourceNotExist($brand);

            $data['users'] = array_merge($data['users'] ?? [], [$user]);

            $cityDestination = CityDestination::firstOrCreate(
                [
                    'country' => $data['country'],
                    'name' => $data['city']
                ],
                [
                    'hexa' => $this->generateRandomHexa(),
                ]
            );

            $tour = $this->model->create(
                [
                    'company_id' => $brand->company->id,
                    'brand_id' => $data['brand_id'],
                    'merchant' => $data['merchant'],
                    'client_key' => $data['client_key'],
                    'server_key' => $data['server_key'],
                    'name' => $data['name'],
                    'contact' => $data['contact'],
                    'country' => $data['country'],
                    'city' => $data['city'],
                    'description' => $data['description'],

                    'tax' => $data['tax'],
                    'active_period' => $data['active_period'],
                    'available_days' => json_encode($data['available_days']),
                    'booking_minimum' => $data['booking_minimum'],
                    'day_duration' => $data['day_duration'],
                    'hour_duration' => $data['hour_duration'],
                    'url_maps' => $data['url_maps'],
                    'detail_meeting_point' => $data['detail_meeting_point'],
                    'is_identity' => $data['is_identity'],
                    'is_birth_date' => $data['is_birth_date'],
                    'is_gender' => $data['is_gender'],
                ]
            );

            if ($data['tour_types']) {
                $tour->tourTypes()->sync($data['tour_types']);
            }

            if (isset($data['images']) && is_array($data['images'])) {
                $this->relationModel->where('tour_id', $tour->id)->delete();

                $filePaths = $this->storeFiles($data['images'], 'image', $this->relationModel);
                foreach ($filePaths as $filePath) {
                    $this->relationModel->create([
                        'tour_id' => $tour->id,
                        'image' => $filePath,
                    ]);
                }
            }

            if (isset($data['country']) && isset($data['city'])) {
                $tour->cityDestinations()->sync($cityDestination->id);
            }

            if (isset($data['users']) && is_array($data['users'])) {
                $tour->users()->sync($data['users']);
            }

            foreach ($data['rundowns'] as $rundown) {
                if ($rundown['days'] > $tour->day_duration) {
                    throw new \Exception("Total days for rundowns cannot exceed the day duration of {$tour->day_duration}.");
                }

                $this->rundown->create([
                    'tour_id' => $tour->id,
                    'days' => $rundown['days'],
                    'name' => $rundown['name'],
                    'time' => $rundown['time'],
                    'due_time' => $rundown['due_time'],
                    'description' => $rundown['description'],
                ]);
            }

            $tour->load(['brand', 'tourTypes', 'users', 'users.userDetail', 'rundowns', 'mediaTours', 'cityDestinations']);

            // Commit transaksi
            DB::commit();
            return $tour;
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function updateTour(string $uuid, array $data)
    {
        try {
            $tour = $this->model->where('uuid', $uuid)
                ->with(['brand', 'tourTypes', 'users', 'users.userDetail', 'rundowns', 'mediaTours', 'cityDestinations'])
                ->first();

            if (isset($data['brand_id'])) {
                $brand = Brand::where('id', $data['brand_id'])->first();
                $this->handleResourceNotExist($brand);
            }

            $cityDestination = CityDestination::firstOrCreate(
                [
                    'country' => $data['country'],
                    'name' => $data['city']
                ],
                [
                    'hexa' => $this->generateRandomHexa(),
                ]
            );

            $oldDayDuration = $tour->day_duration;

            $tour->update([
                'company_id' => $brand->company->id,
                'brand_id' => $data['brand_id'],
                'merchant' => $data['merchant'],
                'client_key' => $data['client_key'],
                'server_key' => $data['server_key'],
                'name' => $data['name'],
                'contact' => $data['contact'],
                'country' => $data['country'],
                'city' => $data['city'],
                'description' => $data['description'],

                'tax' => $data['tax'],
                'active_period' => $data['active_period'],
                'available_days' => json_encode($data['available_days']),
                'booking_minimum' => $data['booking_minimum'],
                'day_duration' => $data['day_duration'],
                'hour_duration' => $data['hour_duration'],
                'url_maps' => $data['url_maps'],
                'detail_meeting_point' => $data['detail_meeting_point'],
                'is_identity' => $data['is_identity'],
                'is_birth_date' => $data['is_birth_date'],
                'is_gender' => $data['is_gender'],
            ]);

            // Remove rundowns with days greater than the new day_duration
            if ($data['day_duration'] < $oldDayDuration) {
                $tour->rundowns()->where('days', '>', $data['day_duration'])->delete();
            }

            // Update jenis tour
            if (isset($data['tour_types'])) {
                $tour->tourTypes()->sync($data['tour_types']);
            }

            // Sync city destinations
            if (isset($data['country']) && isset($data['city'])) {
                $tour->cityDestinations()->sync($cityDestination->id);
            }

            // Sync users
            if (isset($data['users']) && is_array($data['users'])) {
                $tour->users()->sync($data['users']);
            }

            foreach ($data['rundowns'] as $rundown) {
                if ($rundown['days'] > $tour->day_duration) {
                    throw new \Exception("Total days for rundowns cannot exceed the day duration of {$tour->day_duration}.");
                }

                $tour->rundowns()->updateOrCreate(
                    [
                        'id' => $rundown['id'],
                        'days' => $rundown['days'],
                    ],
                    [
                        'name' => $rundown['name'],
                        'time' => $rundown['time'],
                        'due_time' => $rundown['due_time'],
                        'description' => $rundown['description'],
                    ]
                );
            }

            $ticketTours = TicketTour::where('tour_id', $tour->id)->get();

            // Periksa jika ada tiket tur
            if ($ticketTours->isNotEmpty()) {
                $bookingMinimum = $tour->booking_minimum;
                $activePeriod = $tour->active_period;

                // Hapus kuota lama yang terkait
                foreach ($ticketTours as $ticketTour) {
                    TicketTourHasQuota::where('tour_id', $tour->id)
                        ->where('ticket_tour_id', $ticketTour->id)->delete();

                    // Loop untuk menyimpan data kuota baru berdasarkan activePeriod
                    $startDate = Carbon::now()->addDays($bookingMinimum);
                    $availableDays = json_decode($tour->available_days, true);

                    for ($i = 1; $i <= $activePeriod; $i++) {
                        $currentDate = $startDate->copy()->addDays($i);

                        if (in_array($currentDate->format('l'), $availableDays)) {
                            // Buat entri di ticket_tour_has_quotas
                            TicketTourHasQuota::create([
                                'tour_id' => $tour->id,
                                'ticket_tour_id' => $ticketTour->id,
                                'quota_domestic' => $ticketTour->quota_domestic,
                                'quota_foreigner' => $ticketTour->quota_foreigner,
                                'price_domestic' => $ticketTour->price_domestic,
                                'price_foreigner' => $ticketTour->price_foreigner,
                                'date' => $currentDate->toDateString(), // Simpan tanggal dalam format YYYY-MM-DD
                            ]);
                        }
                    }
                }
            }

            $tour->load(['brand', 'tourTypes', 'users', 'users.userDetail', 'rundowns', 'mediaTours', 'cityDestinations']);

            // Commit transaksi
            DB::commit();
            return $tour;
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function updateEventStatus(string $uuid)
    {
        $tour = $this->model->where('uuid', $uuid)->first();

        $this->handleResourceNotExist($tour);

        $tour->is_active = !$tour->is_active;

        $tour->save();
    }

    public function destroyRundown(int $id)
    {
        $rundown = $this->rundown->where('id', $id)->first();

        $this->handleResourceNotExist($rundown);

        $rundown->delete();
    }

    public function deleteImageById(string $tourUuid, int $imageId)
    {
        try {
            $tour = $this->model->where('uuid', $tourUuid)->first();
            $this->handleResourceNotExist($tour);

            $totalImages = $this->relationModel->where('tour_id', $tour->id)->count();

            if ($totalImages <= 4) {
                throw new \Exception('You cannot delete the image because a minimum of 4 images are required.');
            }

            $image = $this->relationModel->where('tour_id', $tour->id)->where('id', $imageId)->first();
            $this->handleResourceNotExist($image);

            if (Storage::exists($image->image)) {
                Storage::delete($image->image);
            }

            $image->delete();

            return $tour;
        } catch (\Exception $e) {
            throw $e;
        }
    }


    public function createImage(string $uuid, array $images)
    {
        try {
            DB::beginTransaction();

            $tour = $this->model->where('uuid', $uuid)->first();

            $this->handleResourceNotExist($tour);

            if (!empty($images) && is_array($images)) {
                $filePaths = $this->storeFiles($images, 'image', $this->relationModel);

                foreach ($filePaths as $filePath) {
                    $this->relationModel->create([
                        'tour_id' => $tour->id,
                        'image' => $filePath,
                    ]);
                }
            }

            DB::commit();

            return $tour;
        } catch (\Exception $e) {
            DB::rollBack();
            throw new \Exception("Failed to add images: " . $e->getMessage());
        }
    }

    private function generateRandomHexa()
    {
        return '#' . str_pad(dechex(mt_rand(0, 0xFFFFFF)), 6, '0', STR_PAD_LEFT);
    }
}
