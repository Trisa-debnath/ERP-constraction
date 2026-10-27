<?php

namespace Database\Seeders;

use App\Enums\DeviceType;
use App\Enums\Roles;
use App\Models\User;
use App\Repositories\UserRepository;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class UserBulkSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->seedUsersWithDevices(50, Roles::Customer);
        $this->seedUsersWithDevices(5, Roles::Driver);
        $this->seedUsersWithDevices(5, Roles::Restaurant);
    }

    private function seedUsersWithDevices(int $count, Roles $role): void
    {
        User::factory($count)->create()->each(function (User $user) use ($role) {
            $user->assignRole($role->value);

            $deviceType = fake()->randomElement([
                DeviceType::Android->value,
                DeviceType::Ios->value,
                DeviceType::Web->value,
            ]);

            $user->userDevices()->create([
                'fcm_token' => Str::random(64) . '_' . $user->id,
                'device_type' => $deviceType,
                'device_name' => $this->getDeviceName($deviceType),
                'is_active' => true,
            ]);
        });
    }

    private function getDeviceName(string $deviceType): string
    {
        return match ($deviceType) {
            DeviceType::Android->value => 'Android Device',
            DeviceType::Ios->value => 'iPhone',
            DeviceType::Web->value => 'Web Browser',
            default => 'Unknown Device',
        };
    }
}
