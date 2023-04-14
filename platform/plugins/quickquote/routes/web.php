<?php

Route::group(['namespace' => 'Botble\Quickquote\Http\Controllers', 'middleware' => 'web'], function () {

    Route::group(['prefix' => config('core.base.general.admin_dir'), 'middleware' => 'auth'], function () {

        Route::group(['prefix' => 'quickquotes', 'as' => 'quickquote.'], function () {
            Route::resource('', 'QuickquoteController')->parameters(['' => 'quickquote']);
            Route::delete('items/destroy', [
                'as'         => 'deletes',
                'uses'       => 'QuickquoteController@deletes',
                'permission' => 'quickquote.destroy',
            ]);
        });
    });

});
