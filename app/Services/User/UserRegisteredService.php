<?php

namespace App\Services\User;

use Throwable;
use App\Models\User;
use App\Models\UserDetail;
use App\Models\UserPassword;
use App\Models\CityDestination;
use App\Models\UserHasReference;
use Illuminate\Support\Facades\DB;
use App\Traits\Http\HasHttpResponse;
use Illuminate\Support\Facades\Hash;

/**
 * Class UserRegisteredService.
 */
class UserRegisteredService
{
    use HasHttpResponse;

    public function registerUser(array $data): User
    {
        try {
            DB::beginTransaction();

            $user = $this->createUser($data);

            $userDetail = $this->createUserDetail($user->id, $data);

            $this->createUserPassword($user->id, $data['password']);

            $this->createUserReferences($userDetail->id, $data['topic_reference']);

            $user->assignRole('User');

            // $this->createCityDestination($data['country'], $data['city']);

            DB::commit();

            return $user;
        } catch (Throwable $e) {
            DB::rollBack();

            throw $e;
        }
    }

    protected function createUser(array $data): User
    {
        return User::create([
            'username' => $data['username'],
            'email' => $data['email'],
            'is_admin' => 0,
            'password' => Hash::make($data['password']),
        ]);
    }

    protected function createUserPassword(int $userId, string $password): void
    {
        UserPassword::create([
            'user_id' => $userId,
            'password' => Hash::make($password),
        ]);
    }

    protected function createUserDetail(int $userId, array $data): UserDetail
    {
        $image = 'https://ui-avatars.com/api/?background=random&name=' . $data['first_name'] . '+' . $data['last_name'];

        return UserDetail::create([
            'user_id' => $userId,
            'profession_id' => $data['profession'],
            'first_name' => $data['first_name'],
            'middle_name' => $data['middle_name'],
            'last_name' => $data['last_name'],
            'gender' => $data['gender'],
            'birth_date' => $data['birth_date'],
            'country' => $data['country'],
            'city' => $data['city'],
            'image' => $image,
        ]);
    }

    protected function createUserReferences(int $userDetailId, ?array $topicReferences): void
    {
        $filteredReferences = array_filter($topicReferences);

        if (!empty($filteredReferences)) {
            foreach ($filteredReferences as $topicReferenceId) {
                UserHasReference::create([
                    'user_detail_id' => $userDetailId,
                    'topic_reference_id' => $topicReferenceId,
                ]);
            }
        }
    }

    protected function createCityDestination(string $country, string $city): void
    {
        CityDestination::firstOrCreate(
            ['name' => $city, 'country' => $country],
            ['hexa' => '#FFFFFF']
        );
    }
}
