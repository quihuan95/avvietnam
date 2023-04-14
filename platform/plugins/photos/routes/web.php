<?php

Route::group(['namespace' => 'Botble\Photos\Http\Controllers', 'middleware' => 'web'], function () {

    Route::group(['prefix' => config('core.base.general.admin_dir'), 'middleware' => 'auth'], function () {

        Route::group(['prefix' => 'photos', 'as' => 'photos.'], function () {
            Route::resource('', 'PhotosController')->parameters(['' => 'photos']);
            Route::delete('items/destroy', [
                'as'         => 'deletes',
                'uses'       => 'PhotosController@deletes',
                'permission' => 'photos.destroy',
            ]);
        });
    });

});
