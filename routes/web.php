<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

Route::get('/', [AdminController::class, 'home']);

// Admin route
Route::get('/home', [AdminController::class, 'index'])->name('home');

Route::get('/create_room', [AdminController::class, 'create_room']);

Route::post('/add_room', [AdminController::class, 'add_room']);
Route::get('/view_room', [AdminController::class, 'view_room']);

Route::get('/delete_room/{id}', [AdminController::class, 'delete_room']);

// edit room
Route::get('/edit_room/{id}', [AdminController::class, 'edit_room']);

Route::post('/edit_room/{id}', [AdminController::class, 'update_room']);

Route::get('/room_details/{id}', [HomeController::class, 'room_details']);

Route::get('/add_booking/{id}', [HomeController::class, 'add_booking']);

Route::post('/add_booking/{id}', [HomeController::class, 'add_booking']);

Route::get('/bookings', [AdminController::class, 'bookings'])
    ->middleware(['auth', 'admin']);
    
Route::delete('/delete_booking/{id}',
    [AdminController::class, 'deleteBooking']
)->name('delete.booking')->middleware(['auth', 'admin']);

Route::get('/approve_booking/{id}',
    [AdminController::class, 'approve_booking']
)->middleware(['auth', 'admin']);


Route::get('reject_booking/{id}', [AdminController::class, 'reject_booking'])->middleware(['auth', 'admin']);




Route::get('/view_gallary', [AdminController::class, 'view_gallary'])->middleware(['auth', 'admin']);



Route::post('/upload_gallary', [AdminController::class, 'upload_gallary'])->middleware(['auth', 'admin']);
Route::get('/delete_gallary/{id}', [AdminController::class, 'delete_gallary'])->middleware(['auth', 'admin']);



Route::post('/contact', [HomeController::class, 'contact'])->middleware(['auth', 'admin']);


Route::get('/all_message', [AdminController::class, 'all_message'])->middleware(['auth', 'admin']);


Route::get('/send_mail/{id}', [AdminController::class, 'send_mail'])->middleware(['auth', 'admin']);
Route::post('/mail/{id}', [AdminController::class, 'mail'])->middleware(['auth', 'admin']);


Route::get('/our_rooms', [HomeController::class, 'our_rooms']);

Route::get('/hotel_gallary', [HomeController::class, 'hotel_gallary']);
Route::get('/contact_us', [HomeController::class, 'contact_us']);
Route::get('/about_us', [HomeController::class, 'about_us']);

