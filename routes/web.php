<?php

use App\Http\Controllers\ApplicationController;
use App\Http\Controllers\FollowUpController;
use App\Http\Controllers\NoteController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/applications');

Route::get('follow-ups', [FollowUpController::class, 'index'])->name('follow-ups.index');

Route::post('applications/{application}/stage', [ApplicationController::class, 'moveStage'])
    ->name('applications.stage');

Route::post('applications/{application}/notes', [NoteController::class, 'store'])
    ->name('applications.notes.store');

Route::resource('applications', ApplicationController::class);
