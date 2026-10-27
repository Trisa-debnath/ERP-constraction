<?php

namespace App\Modules\Common;

use App\Modules\Common\Audit\ActorContextFactory;
use App\Modules\Common\Documents\DocumentNumberService;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\ServiceProvider;

class CommonServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(ActorContextFactory::class);
        $this->app->singleton(DocumentNumberService::class);
    }

    public function boot(): void
    {
        Blueprint::macro('money', function (string $column, int $precision = 18, int $scale = 2) {
            /** @var Blueprint $this */
            return $this->decimal($column, $precision, $scale);
        });

        Blueprint::macro('quantity', function (string $column, int $precision = 18, int $scale = 3) {
            /** @var Blueprint $this */
            return $this->decimal($column, $precision, $scale);
        });
    }
}
