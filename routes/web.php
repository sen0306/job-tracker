<?php

use App\Http\Controllers\JobApplicationController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/applications');

Route::resource('applications', JobApplicationController::class);
