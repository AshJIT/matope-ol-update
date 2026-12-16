<?php

use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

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

Route::get('/kin/view/{slug}', 'App\Http\Controllers\KinController@show');
Route::get('/owner/{slug}/{type?}', 'App\Http\Controllers\OwnerController@index')->whereIn('type', ['kin', 'familiars']);
Route::get('/colorist/{slug}/{type?}', 'App\Http\Controllers\ColoristController@index')->whereIn('type', ['kin', 'familiars']);
Route::get('/familiars', 'App\Http\Controllers\SearchController@familiars');
Route::get('/owners', 'App\Http\Controllers\SearchController@owners');
Route::get('/search', 'App\Http\Controllers\SearchController@search');
Route::get('/familiar/view/{slug}', 'App\Http\Controllers\FamiliarController@show');
Route::get('/', 'App\Http\Controllers\SearchController@home');
Route::get('/kin', 'App\Http\Controllers\SearchController@kin');

Route::middleware(['auth:sanctum', 'verified'])->get('/dashboard', function () {
    return Inertia::render('Dashboard');
})->name('dashboard');

Route::middleware(['auth:sanctum', 'verified'])->group(function() {
    Route::get('/dashboard', function() {
        return Inertia::render('Dashboard');
    })->name('dashboard');

    Route::get('admin/kin/create', 'App\Http\Controllers\KinController@create')->name('admin.kin.create');
    Route::get('admin/kin/edit/{id}', 'App\Http\Controllers\KinController@edit')->name('admin.kin.edit');

    Route::get('admin/familiar/create', 'App\Http\Controllers\FamiliarController@create')->name('admin.familiar.create');
    Route::get('admin/familiar/edit/{id}', 'App\Http\Controllers\FamiliarController@edit')->name('admin.familiar.edit');
    Route::put('admin/familiar/update/{familiar}', 'App\Http\Controllers\FamiliarController@update')->name('admin.familiar.update');

    Route::post('admin/kin/store', 'App\Http\Controllers\KinController@store')->name('admin.kin.store');
    Route::post('admin/kin/store-breeding', 'App\Http\Controllers\KinController@storeBreeding')->name('admin.kin.store-breeding');
    Route::put('admin/kin/update/{kin}', 'App\Http\Controllers\KinController@update')->name('admin.kin.update');

    Route::post('admin/familiar/store', 'App\Http\Controllers\FamiliarController@store')->name('admin.familiar.store');

    Route::get('admin/species/create', 'App\Http\Controllers\SpeciesController@create')->name('admin.species.create');
    Route::post('admin/species/store', 'App\Http\Controllers\SpeciesController@store')->name('admin.species.store');

    Route::get('admin/owner/create', 'App\Http\Controllers\OwnerController@create')->name('admin.owner.create');
    Route::post('admin/owner/store', 'App\Http\Controllers\OwnerController@store')->name('admin.owner.store');
});
    

