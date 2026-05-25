<?php

use App\Http\Controllers\Api\ProductBarcodeController;
use App\Http\Controllers\Auth\SessionLogoutController;
use App\Http\Controllers\Auth\WebLoginController;
use App\Http\Controllers\POS\InvoicePdfController;
// use App\Http\Controllers\POS\ThermalPrintController; // Desactivado: ESC/POS térmico
use App\Http\Controllers\POS\POSController;
use App\Http\Controllers\POS\QuickDispatchController;
use App\Http\Controllers\POS\SaleController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::middleware('guest')->group(function (): void {
    Route::get('/login', [WebLoginController::class, 'create'])->name('login');
    Route::post('/login', [WebLoginController::class, 'store']);
});

Route::middleware(['auth'])->group(function (): void {
    Route::post('/logout', SessionLogoutController::class)->name('logout');
    Route::get('/admin/logout', SessionLogoutController::class)->name('logout.filament.get');

    Route::get('/pos', [POSController::class, 'index'])->name('pos.index');
    Route::post('/quick-dispatch', QuickDispatchController::class)->name('pos.quick-dispatch');
    Route::post('/sales', [SaleController::class, 'store'])->name('pos.sales.store');
    Route::get('/invoices/{invoice}/pdf', InvoicePdfController::class)->name('invoices.pdf');

    // Impresión térmica ESC/POS desactivada temporalmente (WindowsPrintConnector / 302 en POS).
    // Route::post('/invoices/{invoice}/print', ThermalPrintController::class)->name('invoices.print');

    // CODE128 / códigos internos: alfanuméricos + ' - / . (sin validar checksum EAN-13)
    Route::get('/api/products/barcode/{code}', [ProductBarcodeController::class, 'show'])
        ->where('code', '.*')
        ->name('api.products.barcode');
});
