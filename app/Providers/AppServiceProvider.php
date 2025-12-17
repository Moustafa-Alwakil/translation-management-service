<?php

declare(strict_types=1);

namespace App\Providers;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Rules\Password;

final class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        $this->configureUrl();
        $this->configureCommands();
        $this->configurePasswordDefaults();
        $this->configureModelRequirements();
        $this->configureBuilderMacros();
    }

    public function configureUrl(): void
    {
        URL::forceHttps(
            app()->isProduction()
        );
    }

    private function configureCommands(): void
    {
        DB::prohibitDestructiveCommands(
            app()->isProduction()
        );
    }

    private function configurePasswordDefaults(): void
    {
        Password::defaults(
            callback: fn () => Password::min(8)
                ->mixedCase()
                ->letters()
                ->numbers()
                ->symbols()
        );
    }

    private function configureModelRequirements(): void
    {
        Model::automaticallyEagerLoadRelationships();
        Model::shouldBeStrict();
    }

    private function configureBuilderMacros(): void
    {
        Builder::macro('customPaginate', fn (): LengthAwarePaginator => $this->paginate(request()->integer('per_page') ?: Config::integer('app.items_per_page')));
    }
}
