<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

// Admin routes
require __DIR__.'/admin.php';
// এখানে admin.php নামে আরেকটা রাউট ফাইল আলাদা রাখা আছে।
// মানে — আপনার routes/admin.php ফাইলে যদি আলাদা Admin routes থাকে, সেগুলো এখানে ইমপোর্ট হচ্ছে।

if (\Illuminate\Support\Facades\Schema::hasTable('translations') && check_module('localization')) {
    Route::group(
        [
            // URL-এ ভাষা prefix হবে (যেমন: /en, /bn ইত্যাদি)
            'prefix' => LaravelLocalization::setLocale(),

            // middleware দিয়ে ভাষা অনুযায়ী session, redirect, view path ম্যানেজ হবে
            'middleware' => [ 'localeSessionRedirect', 'localizationRedirect', 'localeViewPath' ]
        ], function(){

        // home page route (যেমন: /en বা /bn তে গেলে)
        Route::get('/', 'HomeController@index')->name('home');

        if(env('DEMO_MODE') == 'On'){
            Route::get('/theme', 'HomeController@index')->name('theme.demo.home');
        }

        Route::get('/link-storage', function () {
            Artisan::call('storage:link');
        });
    });
    Route::mediaLibrary();
}else{
    // home
    Route::get('/', 'HomeController@index')->name('home');

    if(env('DEMO_MODE') == 'On'){
        Route::get('/theme', 'HomeController@index')->name('theme.demo.home');
    }

    Route::get('/link-storage', function () {
        Artisan::call('storage:link');
    });
    Route::mediaLibrary();
}
