<?php

use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\CustomerController;
use App\Http\Controllers\Api\TransactionController;
use App\Http\Controllers\Api\ReportController;

//Customer & tugas 3
Route::get('/customers/search', [CustomerController::class, 'search']);

//Product
//bagian B
Route::get('/products/search', [ProductController::class, 'search']);
//bagian 1C
Route::get('/products/filter-stock', [ProductController::class, 'filterStock']);
//bagian studi kasus 5
Route::get('/products/category/{category}', [ProductController::class, 'category']);
//tugas 1
Route::get('/products/max-price', [ProductController::class, 'maxPrice']);
//tugas 2
Route::get('/products/min-stock', [ProductController::class, 'minStock']);
//bagian A
Route::get('/products/{id}', [ProductController::class, 'show']);

//Transaction
Route::get('/transaction/summary', [TransactionController::class, 'summary']);
//tugas 4
Route::get('/transactions/customer/{name}', [TransactionController::class, 'customer']);

//Report
Route::get('/report/{year}/{month}', [ReportController::class, 'report']);


