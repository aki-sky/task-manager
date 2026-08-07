<?php

<<<<<<< HEAD
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\TaskController;
=======
use App\Http\Controllers\ContactController;
use App\Http\Controllers\TagController;
use App\Http\Controllers\AdminController;
>>>>>>> 12db387 (Initial commit)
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

<<<<<<< HEAD
Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware('auth')->group(function () {
    Route::resource('categories', CategoryController::class);

    Route::resource('tasks', TaskController::class);
=======
Route::get('/', [ContactController::class, 'index'])
    ->name('contacts.index');

Route::post('/contacts/confirm', [ContactController::class, 'confirm'])
    ->name('contacts.confirm');

Route::post('/contacts', [ContactController::class, 'store'])
    ->name('contacts.store');

Route::get('/contacts/thanks', function () {
    return view('contact.thanks');
})->name('contact.thanks');


Route::middleware('auth')->group(function () {

    Route::get('/admin', [AdminController::class, 'index'])
        ->name('admin.index');

    Route::get('/admin/contacts/{contact}', [AdminController::class, 'show'])
        ->name('admin.show');

    Route::delete('/admin/contacts/{contact}', [AdminController::class, 'destroy'])
        ->name('admin.destroy');


    Route::get('/admin/tags/{tag}/edit', [TagController::class, 'edit'])
        ->name('tags.edit');

    Route::put('/admin/tags/{tag}', [TagController::class, 'update'])
        ->name('tags.update');

    Route::get('/admin/tags/create', [TagController::class, 'create'])
        ->name('tags.create');

    Route::post('/admin/tags', [TagController::class, 'store'])
        ->name('tags.store');

    Route::delete('/admin/tags/{tag}', [TagController::class, 'destroy'])
        ->name('tags.destroy');
>>>>>>> 12db387 (Initial commit)
});
