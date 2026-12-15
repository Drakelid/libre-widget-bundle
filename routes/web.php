<?php

use Drakelid\NmsDashWidgets\Providers\WidgetServiceProvider;
use Drakelid\NmsDashWidgets\Support\WidgetCatalog;
use Illuminate\Support\Facades\Route;

Route::group(['middleware' => ['web', 'auth']], function (): void {
    Route::namespace('Drakelid\NmsDashWidgets\Http\Controllers')->group(function (): void {
        Route::name('plugin.nmsdashwidgets.')->group(function (): void {
            Route::post('plugin/nmsdashwidgets/filter-preview', 'RegexPreviewController')->name('filter-preview');
            if (in_array('offline-devices-map', WidgetServiceProvider::enabledWidgets(), true)) {
                Route::post('plugin/nmsdashwidgets/map-data', 'Widgets\\OfflineDevicesMapController@data')->name('map-data');
            }
        });

        // The picker scans for the exact ajax/dash prefix. Since LibreNMS 26.12
        // the dashboard also resolves widget.<stored slug> to refresh each tile.
        Route::prefix('ajax')->group(function (): void {
            Route::prefix('dash')->name('widget.')->namespace('Widgets')->group(function (): void {
                foreach (WidgetServiceProvider::enabledWidgets() as $slug) {
                    $controller = WidgetCatalog::controller($slug);

                    if ($controller !== null) {
                        Route::post($slug, $controller)->name($slug);
                    }
                }
            });
        });
    });
});
