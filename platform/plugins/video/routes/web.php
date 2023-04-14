<?php

Route::group(['namespace' => 'Botble\Video\Http\Controllers', 'middleware' => 'web'], function () {

    Route::group(['prefix' => config('core.base.general.admin_dir'), 'middleware' => 'auth'], function () {

        Route::group(['prefix' => 'videos', 'as' => 'video.'], function () {
            Route::resource('', 'VideoController')->parameters(['' => 'video']);
            Route::delete('items/destroy', [
                'as'         => 'deletes',
                'uses'       => 'VideoController@deletes',
                'permission' => 'video.destroy',
            ]);
        });
    });

});
