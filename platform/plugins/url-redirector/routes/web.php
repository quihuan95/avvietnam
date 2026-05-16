<?php


Route::group(['namespace' => 'ArchiElite\UrlRedirector\Http\Controllers', 'middleware' => ['web']], function () {
    Route::group(['prefix' => config('core.base.general.admin_dir'), 'middleware' => 'auth'], function () {
        Route::group(['prefix' => 'url-redirector', 'as' => 'url-redirector.'], function () {
            Route::resource('', 'UrlRedirectorController')->parameters(['' => 'url']);

            Route::delete('items/destroy', [
                'as' => 'deletes',
                'uses' => 'UrlRedirectorController@deletes',
                'permission' => 'url-redirector.destroy',
            ]);
        });
    });
});
