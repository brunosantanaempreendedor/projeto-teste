<?php

use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\ResetPasswordController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\PaymentMethodController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\SaleController;
use Illuminate\Support\Facades\Route;

Route::get('login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('login', [LoginController::class, 'login']);
Route::post('logout', [LoginController::class, 'logout'])->name('logout');
Route::get('register', [RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('register', [RegisterController::class, 'register']);

Route::get('esqueci-minha-senha', [ForgotPasswordController::class, 'showForgotForm'])->name('forget.password');
Route::post('esqueci-minha-senha', [ForgotPasswordController::class, 'sendResetLink'])->name('forget.email');
Route::get('reset-password/{token}', [ResetPasswordController::class, 'showResetForm'])->name('password.reset');
Route::post('reset-password', [ResetPasswordController::class, 'reset'])->name('password.update');

Route::get('/', fn () => redirect()->route('login'));

Route::middleware('auth')->group(function () {
    Route::get('/home', fn () => redirect()->route('sales.index'))->name('dashboard');

    Route::resource('clientes', ClientController::class)
        ->except('show')
        ->parameters(['clientes' => 'client'])
        ->names('clients');

    Route::resource('produtos', ProductController::class)
        ->except('show')
        ->parameters(['produtos' => 'product'])
        ->names('products');

    Route::resource('formas-pagamento', PaymentMethodController::class)
        ->except('show')
        ->parameters(['formas-pagamento' => 'payment_method'])
        ->names('payment-methods');

    Route::get('vendas/{sale}/pdf', [SaleController::class, 'pdf'])->name('sales.pdf');
    Route::post('vendas/{sale}/parcelas/{installment}/pagar', [SaleController::class, 'payInstallment'])
        ->name('sales.installments.pay');
    Route::resource('vendas', SaleController::class)
        ->parameters(['vendas' => 'sale'])
        ->names('sales');
});
