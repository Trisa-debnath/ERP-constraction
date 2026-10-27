<?php

namespace App\Http\Controllers\Backend;

use App\DataTables\LanguageDataTable;
use App\Http\Controllers\Controller;
use App\Http\Requests\Backend\Language\StoreLanguageRequest;
use App\Http\Requests\Backend\Language\UpdateLanguageRequest;
use App\Repositories\LanguageRepository;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Lang;


class LanguageController extends Controller
{
    /**
     * Show all Language list with actions
     */
    public function index(LanguageDataTable $dataTable)
    {
        $folderPath = base_path("lang");
        $fileNames = [];

        if (File::isDirectory($folderPath)) {
            $files = File::allFiles($folderPath);

            foreach ($files as $file) {
                $fileName = $file->getFilenameWithoutExtension();
                if ($fileName != 'installer_messages') {
                    $fileNames[] = $fileName;
                }
            }
        }
        LanguageRepository::checkFileExitsOrNot($fileNames);

        return $dataTable->render('admin.language.index');
    }
    /**
     * Create page show for create a language
     */
    public function create()
    {
        return view('admin.language.create');
    }
    /**
     * Store a new language by request
     */
    public function store(StoreLanguageRequest $request)
    {
        $newFile = base_path("lang/{$request->name}.json");

        if (! file_exists($newFile)) {
            $response = LanguageRepository::storeByRequest($request);

            if ($response['type'] ?? 'success' == 'error') {
                return back()->withError(__('Failed to create language. Please change your lang folder permission and try again'));
            }
        } else {
            return back()->withError(__('Language already exists'));
        }

        return to_route('admin.language.index')->withSuccess(__('Language Created Successfully'));
    }
    /**
     * Edit page show for Edit language
     */
    public function edit($id)
    {
        $language = LanguageRepository::findOrFail($id);

        $filePath = base_path("lang/{$language->name}.json");

        if (file_exists($filePath)) {
            $languageData = json_decode(file_get_contents($filePath), true) ?? [];
            return view('admin.language.edit', compact('language', 'languageData'));
        }

        return back()->withError(__('File does not exist'));
    }

    /**
     * Update an existing language by request
     */
    public function update(UpdateLanguageRequest $request, $id)
    {
        LanguageRepository::updateByRequest($request, $id);

        Cache::forget('languages');

        return back()->withSuccess(__('Language Updated Successfully'));
    }


    /**
     * Delete an existing language
     */
    public function delete($id)
    {
        $language = LanguageRepository::query()->where('id', $id)->first();

        $langName = $language?->name;
        $filePath = base_path("lang/{$langName}.json");

        if ($language) {
            LanguageRepository::query()->where('name', $langName)->delete();
        } else {
            return back()->withError(__('Language not found'));
        }

        if (file_exists($filePath) && $langName != 'en') {
            try {
                unlink($filePath);
            } catch (\Throwable $th) {
                return back()->withError($th->getMessage() . __('Please change your lang folder permission and try again set permission to 0777'));
            }
        }

        try {
            // Clear the cache for the deleted language
            Lang::forget('languages');
        } catch (\Exception $e) {
            // Cache driver doesn't support tagging, skip cache clearing
        }

        return back()->withSuccess(__('Language Deleted Successfully'));
    }
    /**
     * Export language translations
     */
    public function export($id)
    {
        $language = LanguageRepository::query()->where('id', $id)->first();

        if ($language) {
            $langName = $language->name;
            $filePath = base_path("lang/{$langName}.json");

            if (file_exists($filePath)) {
                return response()->download($filePath);
            }
        }
        return back()->withError(__('File does not exist'));
    }
    /**
     * Import language translations
     */
    public function import(Request $request, $id)
    {
        $language = LanguageRepository::query()->where('id', $id)->first();

        $requestFile = $request->file('json_file');

        $fileContent = file_get_contents($requestFile->getRealPath());
        $data = json_decode($fileContent, true);

        if (json_last_error() !== JSON_ERROR_NONE || empty($data)) {
            return back()->withError(__('Please upload a valid json file'));
        }

        if ($language) {
            $langName = $language->name;
            $filePath = base_path("lang/{$langName}.json");

            if (file_exists($filePath)) {

                File::delete($filePath);

                $requestFile->move(base_path("lang/"), $langName . '.json');

                try {
                    chmod(base_path("lang/{$langName}.json"), 0777);
                } catch (\Throwable $th) {
                }

                return back()->withSuccess(__('Language imported successfully and language file is updated'));
            } else {
                return back()->withError(__('File does not exist') . ' path: ' . $filePath);
            }
        }

        return back()->withError(__('File does not exist'));
    }
    /**
     * Set language as default
     */
    public function setDefault($id)
    {
        $language = LanguageRepository::findOrFail($id);
        $name = $language?->name ?? 'en';

        $response = $this->setEnv('APP_LOCALE', $name);

        if ($response['type'] == 'error') {
            return back()->withError($response['message'] . __('Please change your .env file permission and try again. set permission to 0777'));
        }

        session()->put('locale', $name);

        Artisan::call('config:clear');

        return back()->withSuccess(__('Default Language Set Successfully'));
    }
}
