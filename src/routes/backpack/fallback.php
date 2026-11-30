<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Backpack Fallback Route
|--------------------------------------------------------------------------
|
| Any URL under the admin prefix that doesn't match a route ends up here,
| for every HTTP method. It goes through the admin middleware like any
| other admin page, so visitors that are not logged in get the same
| response whether the page exists or not. Admins get a 404.
|
*/

Route::group(
    [
        'namespace' => 'Backpack\CRUD\app\Http\Controllers',
        'middleware' => config('backpack.base.web_middleware', 'web'),
        'prefix' => config('backpack.base.route_prefix'),
    ],
    function () {
        Route::any('{backpackFallbackPlaceholder}', 'AdminController@notFound')
            ->where('backpackFallbackPlaceholder', '.*')
            ->fallback()
            ->name('backpack.fallback');
    }
);
