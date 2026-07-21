<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\InvoiceController;
use App\Http\Controllers\Api\CustomerController;
use  App\Http\Controllers\Api\DataController;


Route::get('invoices', [InvoiceController::class, 'getListInvoice']);
Route::get('invoices/{id}', [InvoiceController::class, 'getInvoiceById']);
Route::post('invoices', [InvoiceController::class, 'addInvoice']);
Route::put('invoices/{id}', [InvoiceController::class, 'updateInvoice']);
Route::delete('invoices/{id}/permenant', [InvoiceController::class, 'hardeleteInvoice']);
Route::delete('invoices/{id}', [InvoiceController::class, 'softDelete']);
Route::get('/customers', [CustomerController::class, 'getAll']); 
Route::get('/status', [DataController::class, 'getStatusName']);
Route::get('/products', [DataController::class, 'getProductData']);
