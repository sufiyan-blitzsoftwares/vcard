<?php

namespace App\Providers;

use App\Services\PluginManager;
use Spatie\Health\Facades\Health;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Spatie\CpuLoadHealthCheck\CpuLoadCheck;
use Spatie\Health\Checks\Checks\DebugModeCheck;
use Spatie\Health\Checks\Checks\EnvironmentCheck;
use Spatie\Health\Checks\Checks\OptimizedAppCheck;
use Spatie\Health\Checks\Checks\UsedDiskSpaceCheck;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        Health::checks([
            // Used disk space check
            UsedDiskSpaceCheck::new()
                ->warnWhenUsedSpaceIsAbovePercentage(70)
                ->failWhenUsedSpaceIsAbovePercentage(90),

            // CPu load check
            CpuLoadCheck::new()
                ->failWhenLoadIsHigherInTheLast5Minutes(2.0)
                ->failWhenLoadIsHigherInTheLast15Minutes(1.5),

            // Environment check
            EnvironmentCheck::new(),

            // Debug mode check
            DebugModeCheck::new(),
        ]);
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        View::composer('templates.*', function ($view) {
            $data = $view->getData();

            if (!isset($data['business_card_details']) || !is_object($data['business_card_details'])) {
                return;
            }

            $card = $data['business_card_details'];
            $card->profile = $this->publicStorageUrl($card->profile ?? null);

            if (($card->cover_type ?? null) === 'photo') {
                $card->cover = $this->publicStorageUrl($card->cover ?? null);
            }

            $view->with('business_card_details', $card);
        });

        Blade::directive('currency', function ($expression) {
            return "<?php echo currency($expression); ?>";
        });
        if (App::environment('production')) {
            URL::forceScheme('https');
        }
        Schema::defaultStringLength(191);
    }

    private function publicStorageUrl($path)
    {
        if (empty($path) || !is_string($path)) {
            return $path;
        }

        $path = trim($path);

        if (strpos($path, 'uploaded-storage/') === 0 || strpos($path, '/uploaded-storage/') === 0) {
            return ltrim($path, '/');
        }

        if (preg_match('#^https?://#i', $path)) {
            $storagePath = parse_url($path, PHP_URL_PATH);

            if (preg_match('#/storage/(.+)$#', $storagePath ?? '', $matches)) {
                return url('uploaded-storage/' . ltrim($matches[1], '/'));
            }

            return $path;
        }

        if (strpos($path, '/storage/') === 0) {
            return url('uploaded-storage/' . ltrim(substr($path, strlen('/storage/')), '/'));
        }

        if (strpos($path, 'storage/') === 0) {
            return url('uploaded-storage/' . ltrim(substr($path, strlen('storage/')), '/'));
        }

        return $path;
    }
}
