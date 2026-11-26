<?php

namespace App\Providers;

use App\Modules\ActionLog\ModelLogMap;
use App\Modules\ActionLog\Models\ActionLog;
use App\Modules\Auth\Models\User;
use App\Modules\Menu\Helpers\MenuManager;
use App\Modules\OrderTracking\Models\DonHang;
use App\Modules\OrderTracking\Observers\DonHangObserver;
use App\Modules\Settings\Services\SettingService;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Support\Facades\Vite;
use Illuminate\Support\Number;
use Illuminate\Support\ServiceProvider;
use TorMorten\Eventy\Facades\Eventy;

class AppServiceProvider extends ServiceProvider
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
        /** @since Laravel 11.21 */
        Vite::prefetch(concurrency: 3);

        Model::preventLazyLoading(! app()->isProduction());
        Number::useLocale(config('app.locale'));

        Eventy::action('register_taxonomies');

        $this->loadMigrationsFrom([
            //database_path().DIRECTORY_SEPARATOR.'permissions',
            database_path().DIRECTORY_SEPARATOR.'settings',
        ]);

        Relation::enforceMorphMap([
            'user' => User::class,
        ]);

        $this->app->singleton(SettingService::class, function(){
            return new SettingService();
        });

        $this->app->singleton(MenuManager::class, function(){
            return new MenuManager();
        });

        /*---------- Action Log ---------- */
        ModelLogMap::registerModelMap([
            'user' => ActionLog::class,
        ]);

        DonHang::observe(DonHangObserver::class);
    }
}
