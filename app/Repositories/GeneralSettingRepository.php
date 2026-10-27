<?php

namespace App\Repositories;

use Abedin\Maker\Repositories\Repository;
use App\Models\GeneralSetting;
use Illuminate\Support\Facades\DB;

class GeneralSettingRepository extends Repository
{
    public static function model()
    {
        return GeneralSetting::class;
    }

    public static function getSingleton(): GeneralSetting
    {
        return self::query()
            ->with([
                'logoMedia',
                'faviconMedia',
                'footerLogoMedia',
            ])
            ->firstOrCreate([]);
    }

    public static function updateOrCreateByRequest($request)
    {
        return DB::transaction(function () use ($request) {
            $generalSetting = self::getSingleton();

            $mediaFields = [
                'logo_id' => 'general-setting/logo',
                'favicon_id' => 'general-setting/favicon',
                'footer_logo_id' => 'general-setting/footer-logo',
            ];

            foreach ($mediaFields as $field => $path) {
                $generalSetting->{$field} = self::syncMediaField($request, $generalSetting, $field, $path);
            }

            $generalSetting->fill([
                'website_name' => $request->website_name,
                'phone_code' => $request->phone_code,
                'phone' => $request->phone,
                'whatsapp_code' => $request->whatsapp_code,
                'whatsapp' => $request->whatsapp,
                'email' => $request->email,
                'address' => $request->address,
            ]);

            $generalSetting->save();

            CompanyProfileRepository::updateByRequest(
                [
                    'company_name' => $request->company_name,
                    'registration_number' => $request->registration_number,
                    'tax_number' => $request->tax_number,
                    'phone_code' => $request->phone_code,
                    'phone' => $request->phone,
                    'email' => $request->email,
                    'address' => $request->address,
                    'timezone' => $request->timezone,
                    'currency_code' => $request->currency_code,
                ],
                $request->file('company_logo'),
                $request->boolean('remove_company_logo'),
            );

            return $generalSetting->fresh([
                'logoMedia',
                'faviconMedia',
                'footerLogoMedia',
            ]);
        });
    }

    private static function syncMediaField($request, GeneralSetting $generalSetting, string $field, string $path): ?int
    {
        $relation = self::mediaRelationName($field);
        $currentMedia = $generalSetting->{$relation};
        $mediaId = $generalSetting->{$field};

        if ($request->boolean('remove_' . $field) && $currentMedia) {
            MediaRepository::deleteMedia($currentMedia);
            $currentMedia = null;
            $mediaId = null;
        }

        if ($request->hasFile($field)) {
            $media = $currentMedia
                ? MediaRepository::updateByRequest($request->file($field), $path, 'image', $currentMedia)
                : MediaRepository::storeByRequest($request->file($field), $path, 'image');

            $mediaId = (int) $media->id;
        }

        return $mediaId;
    }

    private static function mediaRelationName(string $field): string
    {
        return match ($field) {
            'logo_id' => 'logoMedia',
            'favicon_id' => 'faviconMedia',
            'footer_logo_id' => 'footerLogoMedia',
            default => throw new \InvalidArgumentException("Unsupported media field [{$field}]"),
        };
    }
}
