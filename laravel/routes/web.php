<?php

use App\Models\Order;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $tabs = Order::groupByComments(Order::orderBy('orderid')->get());

    return view('index', [
        'tabs' => $tabs,
        'activeTab' => array_key_first($tabs),
    ]);
})->name('index');
