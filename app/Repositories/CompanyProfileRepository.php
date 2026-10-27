<?php

namespace App\Repositories;

use Abedin\Maker\Repositories\Repository;
use App\Models\CompanyProfile;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class CompanyProfileRepository extends Repository
{
    public static function model()
    {
        return CompanyProfile::class;
    }

    public static function singleton(): CompanyProfile
    {
        return self::query()->firstOrCreate([], [
            'timezone' => config('app.timezone', 'UTC'),
            'currency_code' => 'BDT',
            'date_format' => 'd M Y',
        ]);
    }

    public static function updateByRequest(array $data, ?UploadedFile $logo = null, bool $removeLogo = false): CompanyProfile
    {
        return DB::transaction(function () use ($data, $logo, $removeLogo) {
            $profile = self::singleton();

            if ($removeLogo && $profile->logo_path) {
                Storage::disk(self::disk())->delete($profile->logo_path);
                $data['logo_path'] = null;
            }

            if ($logo) {
                if ($profile->logo_path) {
                    Storage::disk(self::disk())->delete($profile->logo_path);
                }

                $data['logo_path'] = $logo->store('company-profile', self::disk());
            }

            $profile->fill($data);
            $profile->save();

            self::syncEnvironment($profile);

            return $profile->fresh();
        });
    }

    private static function disk(): string
    {
        return config('filesystems.default', 'public');
    }

    private static function syncEnvironment(CompanyProfile $profile): void
    {
        $updates = array_filter([
            'APP_NAME' => $profile->company_name,
            'APP_TIMEZONE' => $profile->timezone,
        ], fn (?string $value) => filled($value));

        if ($updates === []) {
            return;
        }

        $envFile = app()->environmentFilePath();
        $contents = file_exists($envFile) ? file_get_contents($envFile) : '';

        if (! is_string($contents)) {
            return;
        }

        foreach ($updates as $key => $value) {
            $escapedValue = self::quoteEnvironmentValue($value);
            $pattern = "/^{$key}=.*$/m";

            if (preg_match($pattern, $contents) === 1) {
                $contents = preg_replace($pattern, "{$key}={$escapedValue}", $contents) ?? $contents;
            } else {
                $contents = rtrim($contents).PHP_EOL."{$key}={$escapedValue}".PHP_EOL;
            }
        }

        file_put_contents($envFile, rtrim($contents).PHP_EOL);

        if ($profile->company_name) {
            Config::set('app.name', $profile->company_name);
        }

        if ($profile->timezone) {
            Config::set('app.timezone', $profile->timezone);
            date_default_timezone_set($profile->timezone);
        }
    }

    private static function quoteEnvironmentValue(string $value): string
    {
        $trimmedValue = trim($value);

        if ($trimmedValue === '' || preg_match('/\s|#|\'|"/', $trimmedValue)) {
            return '"'.addcslashes($trimmedValue, '"\\').'"';
        }

        return $trimmedValue;
    }
}
