<?php

use App\Http\Controllers\ZohoDealAccountController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    return Inertia::render('Zoho/Form', [
        'defaultValues' => [
            'deal_name' => '',
            'deal_stage' => '',
            'deal_closing_date' => '',
            'account_name' => '',
            'account_website' => '',
            'account_phone' => '',
        ],
    ]);
})->name('zoho.form');

Route::post('/', [ZohoDealAccountController::class, 'store'])->name('zoho.store');
