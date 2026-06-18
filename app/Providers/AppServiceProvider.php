<?php

namespace App\Providers;

use App\Http\Middleware\Custom\vendor;
use App\Models\GeneralSetting;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

use App\Models\Module;
use App\Models\VendorModule;

class AppServiceProvider extends ServiceProvider
{
    
    public function register()
    {
        //
    }

    
    public function boot()
    {
        Model::unguard();
        Route::macro('resourceWithDeleteSelected', function ($name, $controller, array $options = []) {

            Route::resource($name, $controller, $options);

            Route::post("$name/delete-selected", [
                'uses' => "$controller@deleteSelected",
                'as' => "$name.deleteSelected",
            ]);
            Route::post("$name/update-column-selected", [
                'uses' => "$controller@updateColumnSelected",
                'as' => "$name.updateColumnSelected",
            ]);
        });


        Schema::defaultStringLength(191);
        View::composer('*', function ($view) {
            $setting = GeneralSetting::all();
            $view->with('setting', $setting);
            $view->with('modules', VendorModule::all());
        });
    }
}
