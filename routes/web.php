<?php
use App\Http\Controllers\EventController;

Route::resource('events', EventController::class);
Route::redirect('/', '/events');
