<?php

use App\Http\Livewire\Categories;
use App\Http\Livewire\Cities;
use App\Http\Livewire\Countries;
use App\Http\Livewire\Currencies;
use App\Http\Livewire\Dashboard;
use App\Http\Livewire\DocumentTypes;
use App\Http\Livewire\Posts;
use App\Http\Livewire\Roles;
use App\Http\Livewire\States;
use App\Http\Livewire\Tags;
use App\Http\Livewire\Users;
use App\Livewire\Admin\Reports;
use App\Livewire\Settings\Appearance;
use App\Livewire\Settings\Password;
use App\Livewire\Settings\Profile;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
})->name('home');
Route::view('/project-specs', 'project-specs')->name('project.specs');

Route::middleware(['auth'])->group(function () {
    Route::view('dashboard', 'dashboard')->name('dashboard');

    Route::redirect('settings', 'settings/profile');

    Route::get('settings/profile', Profile::class)->name('settings.profile');
    Route::get('settings/password', Password::class)->name('settings.password');
    Route::get('settings/appearance', Appearance::class)->name('settings.appearance');
});

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', Dashboard::class    )->name('dashboard');
    Route::get('/category',  Categories::class   )->name('categories');
    Route::get('/city',      Cities::class       )->name('cities');
    Route::get('/country',   Countries::class    )->name('countries');
    Route::get('/currency',  Currencies::class   )->name('currencies');
    Route::get('/document',  DocumentTypes::class)->name('document_types');
    Route::get('/post',      Posts::class        )->name('posts');
    Route::get('/role',      Roles::class        )->name('roles');
    Route::get('/state',     States::class       )->name('states');
    Route::get('/tag',       Tags::class         )->name('tags');
    Route::get('/user',      Users::class        )->name('users');
    Route::get('/reports',   Reports::class      )->name('reports');
});

require __DIR__.'/auth.php';
