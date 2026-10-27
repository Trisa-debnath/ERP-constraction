<?php

namespace App\Repositories;

use Abedin\Maker\Repositories\Repository;
use App\Models\Language;

class LanguageRepository extends Repository
{
    public static function model()
    {
        return Language::class;
    }
    /**
     * Check if language files exist in the filesystem and create corresponding database records if they don't exist.
     * This method should be called during application bootstrapping to ensure the database is in sync with the filesystem.
     */
    public static function checkFileExitsOrNot(array $fileNames)
    {
        // CRITICAL FIX: Only process standard central languages (en, fr, bn)
        // Ignore any tenant-specific languages that might appear in the file list
        $allowedLanguages = [''];

        foreach ($fileNames as $name) {
            // Skip if this is not a recognized central language
            if (!in_array($name, $allowedLanguages)) {
                continue;
            }

            if (! self::isNameExists($name)) {
                $title = $name;
                if ($name == 'en') {
                    $title = 'English';
                } elseif ($name == 'fr') {
                    $title = 'French';
                } elseif ($name == 'bn') {
                    $title = 'Bengali';
                } elseif ($name == 'ar') {
                    $title = 'Arabic';
                }

                self::create([
                    'title' => $title,
                    'name' => $name,
                ]);
            }
        }
    }
    /**
     * Create a new language from request.
     */
    public static function storeByRequest($request): Language
    {
        $filePath = base_path("lang/{$request->name}.json");
        $jsonData = file_get_contents(public_path('default/emptyLanguage.json'));

        try {
            file_put_contents($filePath, $jsonData, JSON_PRETTY_PRINT);

            $language = self::create([
                'title' => (string) $request->input('title'),
                'name' => (string) $request->input('name'),
                'direction' => (string) $request->input('direction') ?? 'ltr',
            ]);

            return $language;
        } catch (\Exception $e) {
            return back()->withError(__('Failed to create language file. Please check your file permissions and try again.'));
        }
    }

    /**
     * Update an existing language from request.
     */
    public static function updateByRequest($request, $id): Language
    {
        $language = self::findOrFail($id);
        $oldPath = base_path("lang/{$language->name}.json");
        $newPath = base_path("lang/{$request->name}.json");

        // 1. Handle File Renaming if the 'name' changed (e.g., 'en' to 'english')
        if ($language->name !== $request->name) {
            if (file_exists($oldPath)) {
                rename($oldPath, $newPath);
            } else {
                // If the old file didn't exist for some reason, create a fresh one from default
                $defaultData = file_get_contents(public_path('default/emptyLanguage.json'));
                file_put_contents($newPath, $defaultData);
            }
        }

        // 2. Update the Database
        $language->update([
            'title' => $request->title,
            'name' => $request->name,
        ]);

        return $language;
    }
    /**
     * Is there any language with the given name exists in the database?
     */
    public static function isNameExists($name)
    {
        return self::query()->where('name', $name)->exists();
    }
}
