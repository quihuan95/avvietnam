<?php

Route::group(['namespace' => 'Botble\Archive\Http\Controllers', 'middleware' => 'web'], function () {

    Route::group(['prefix' => config('core.base.general.admin_dir'), 'middleware' => 'auth'], function () {

        Route::group(['prefix' => 'archives', 'as' => 'archive.'], function () {
            Route::resource('', 'ArchiveController')->parameters(['' => 'archive']);
            Route::delete('items/destroy', [
                'as'         => 'deletes',
                'uses'       => 'ArchiveController@deletes',
                'permission' => 'archive.destroy',
            ]);
        });
    });

});
