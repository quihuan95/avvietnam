<?php

Theme::routes();

Route::group(
  ["namespace" => "Theme\Avstudio\Http\Controllers", "middleware" => "web"],
  function () {
    Route::group(
      apply_filters(BASE_FILTER_GROUP_PUBLIC_ROUTE, []),
      function () {
        Route::get("/", "AvstudioController@getIndex")->name("public.index");



        Route::get("/attach/{id}", "AvstudioController@attach")->name(
          "quote.download"
        );

        Route::get("sitemap.xml", [
          "as" => "public.sitemap",
          "uses" => "AvstudioController@getSiteMap",
        ]);



        Route::get(
          "{slug?}" . config("core.base.general.public_single_ending_url"),
          [
            "as" => "public.single",
            "uses" => "AvstudioController@getView",
          ]
        );



        Route::post("/load/api/gallery", [
          "as" => "data.api.gallery",
          "uses" => "AvstudioController@getGallery",
        ]);

        Route::post("/load/api/save-quick-quote", [
          "as" => "data.api.quickquote",
          "uses" => "AvstudioController@saveQuickQuote",
        ]);

        Route::get("/{year}/{month}", [
          "as" => "public.single.month-year",
          "uses" => "AvstudioController@getPostByDate",
        ]);

        Route::get("/load/api/get-post-count", [
          "as" => "api.public.get-post-count",
          "uses" => "ApiController@getPostCount",
        ]);

        Route::get("/load/api/get-post", [
          "as" => "api.public.get-post",
          "uses" => "ApiController@getPost",
        ]);
      }
    );
  }
);
