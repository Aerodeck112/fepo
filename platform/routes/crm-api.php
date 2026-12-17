<?php

use App\Http\Controllers\Api\CrmSummaryController;
use Illuminate\Support\Facades\Route;

/*
 * API de sinteză pentru grup (ciot, dezactivat implicit – vezi docs/API.md).
 * Fără sesiune și fără cookie-uri: autentificare doar cu „Authorization: Bearer”, limitat la 30 de cereri pe minut.
 */
Route::get('/api/crm/v1/summary', CrmSummaryController::class)
    ->withoutMiddleware('web')->middleware('throttle:30,1')->name('api.crm.summary');
