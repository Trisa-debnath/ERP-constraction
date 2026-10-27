<?php

namespace App\Repositories;

use Abedin\Maker\Repositories\Repository;
use App\Models\Media;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class MediaRepository extends Repository
{
    /**
     * Media Section
     */
    public static function model()
    {
        return Media::class;
    }
    /**
     * Store media by request
     */
    public static function storeByRequest(UploadedFile $file, string $path, ?string $type = null): Media
    {
        $path = Storage::disk('public')->put('/' . trim($path, '/'), $file);

        $extension = $file->extension();

        if (! $type) {
            $type = in_array($extension, ['jpg', 'png', 'jpeg', 'gif']) ? 'image' : $extension;
        }

        $media = self::create([
            'type' => (string) $type,
            'name' => (string) $file->getClientOriginalName(),
            'src' => (string) $path,
            'extension' => (string) $extension,
        ]);

        return $media;
    }
    /**
     * Update media by request
     */
    public static function updateByRequest(UploadedFile $file, string $path, ?string $type, Media $media): Media
    {
        $path = Storage::disk('public')->put('/' . trim($path, '/'), $file);

        $extension = $file->extension();

        if (! $type) {
            $type = in_array($extension, ['jpg', 'png', 'jpeg', 'gif']) ? 'image' : $extension;
        }

        if (Storage::disk('public')->exists($media->src)) {
            Storage::disk('public')->delete($media->src);
        }

        $media->update([
            'type' => (string) $type,
            'name' => (string) $file->getClientOriginalName(),
            'src' => (string) $path,
            'extension' => (string) $extension,
        ]);

        return $media;
    }
    /**
     * Delete media and its file
     */
    public static function deleteMedia($media): void
    {
        if ($media->src && Storage::disk('public')->exists($media->src)) {
            Storage::disk('public')->delete($media->src);
        }
        if (!empty($media->variants)) {
            $variants = is_array($media->variants) ? $media->variants : json_decode($media->variants, true, 512, JSON_THROW_ON_ERROR);
            foreach ($variants as $variantPath) {
                $variantCleanPath = $variantPath;
                if (Storage::disk('public')->exists($variantCleanPath)) {
                    Storage::disk('public')->delete($variantCleanPath);
                }
            }
        }

        $media->delete();
    }
}
