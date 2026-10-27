<?php

namespace App\Repositories;


use Abedin\Maker\Repositories\Repository;
use App\Models\User;
use App\Repositories\MediaRepository;

class UserRepository extends Repository
{
    /**
     * User Section
     */
    public static function model()
    {
        return User::class;
    }
    /**
     * StoreByRequest for store
     */
    public static function storeByRequest($request): User
    {
        $thumbnail = null;
        if ($request->hasFile('profile_photo')) {
            $thumbnail = MediaRepository::storeByRequest(
                $request->profile_photo,
                'users/profile',
                'image'
            );
        }
        return self::create([
            'name' => trim($request->name),
            'phone_code' => trim($request->phone_code),
            'phone' => preg_replace('/\s+/', '', $request->phone),
            'email' => trim($request->email),
            'password' => trim($request->password),
            'media_id' =>  $thumbnail ? (int) $thumbnail->id : null,
            'is_active' => (bool) ($request->is_active ?? true)
        ]);
    }
    /**
     * StoreByRestaurant for store Restaurant
     */
    public static function storeByRestaurantRequest($request): User
    {
        if ($request->hasFile('profile_photo')) {
            $thumbnail = MediaRepository::storeByRequest(
                $request->profile_photo,
                'users/profile',
                'image'
            );
            $request->merge(['media_id' => $thumbnail->id]);
        }
        return self::create([
            'name' => trim($request->name),
            'phone_code' => trim($request->phone_code),
            'phone' => preg_replace('/\s+/', '', $request->phone),
            'email' => trim($request->email),
            'password' => trim($request->password),
            'media_id' =>  $request->media_id ? (int) $request->media_id : null,
            'is_active' => (bool) ($request->is_active ?? true),
        ]);
    }
    /**
     * Update the specified resource in storage.
     */
    public static function updateByRequest($request, $id): User
    {
        $user = self::findOrFail($id);

        $thumbnail = $user->media;

        if ($request->file('profile_photo')) {
            $thumbnail = self::updateProfilePhoto($request, $user);
        } elseif ($request->boolean('remove_profile_photo') && $user->media_id) {
            MediaRepository::deleteMedia($user->media);
            $thumbnail = null;
        }

        $newPhone = preg_replace('/\s+/', '', $request->phone);


        $payload = [
            'name' => trim($request->name),
            'phone_code' => trim($request->phone_code),
            'phone' => $newPhone,
            'email' => trim($request->email),
            'media_id' =>  $thumbnail ? (int) $thumbnail->id : null,
            'gender'   => $request->gender ?? $user->gender,
            'is_active' => (bool) true
        ];

        if ($user->phone !== $newPhone) {
            $payload['phone_verified_at'] = null;
        }

        if ($request->filled('password')) {
            $payload['password'] = trim($request->password);
        }

        $user->update($payload);

        return $user;
    }
    /**
     * Handle profile photo update logic.
     */

    private static function updateProfilePhoto($request, $user)
    {
        $thumbnail = $user->media;

        if ($request->hasFile('profile_photo') && $thumbnail === null) {
            $thumbnail = MediaRepository::storeByRequest(
                $request->profile_photo,
                'users/profile',
            );
        } elseif ($request->hasFile('profile_photo') && $thumbnail) {
            $thumbnail = MediaRepository::updateByRequest(
                $request->profile_photo,
                'users/profile',
                'image',
                $thumbnail
            );
        }

        return $thumbnail;
    }
    /**
     * Remove the specified resource from storage.
     */
    public static function deleteByRequest($id): bool
    {
        $user = self::findOrFail($id);

        MediaRepository::deleteMedia($user->media);
        $user->delete();

        return true;
    }
    // find user by phone
    public static function findByPhone($phone): ?User
    {
        return self::query()->where('phone', $phone)->first();
    }

    public static function passwordResetByRequest($request, $id)
    {
        $user = self::findOrFail($id);
        $user->password = (string) $request->password;
        $user->save();
        return $user;
    }


    public static function updateProfileByDriverRequest($request, $id): User
    {
        $user = self::findOrFail($id);

        $thumbnail = $user->media;

        if ($request->file('profile_photo')) {
            $thumbnail = self::updateProfilePhoto($request, $user);
        }

        $newPhone = preg_replace('/\s+/', '', $request->phone);

        $payload = [
            'name' => trim($request->name),
            'phone_code' => trim($request->phone_code),
            'phone' => $newPhone,
            'email' => trim($request->email),
            'media_id' =>  $thumbnail ? (int) $thumbnail->id : null,
            'gender'   => $request->gender ?? $user->gender,
            'is_active' => (bool) $request->is_active ?? $user->is_active
        ];

        if ($user->phone !== $newPhone) {
            $payload['phone_verified_at'] = null;
        }

        $user->update($payload);

        if ($driver = $user->driver) {
            $driver->update([
                'whatsapp'       => $request->whatsapp ?? $driver->whatsapp,
                'whatsapp_code'  => $request->whatsapp_code ?? $driver->whatsapp_code,
            ]);
        }

        return $user;
    }
}
