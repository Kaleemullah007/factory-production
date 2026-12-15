<?php

use App\Http\Controllers\CustomerController;
use App\Http\Controllers\DriverController;
use App\Http\Controllers\GatePassController;
use App\Http\Controllers\DepositHistoryController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProductCostLedgerController;
use App\Http\Controllers\ProfitLossController;
use App\Http\Controllers\ProductionHistoryController;
use App\Http\Controllers\PurchaseController;
use App\Http\Controllers\SaleController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\VehicleController;
use App\Http\Controllers\VendorController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/product_price', function () {
    return response()->json([1, 2, 4]);
})->name('product_price');

Route::get('/', function () {
    return to_route('login');
});

// CSV Export Routes
Route::get('get-csv-sales', [SaleController::class, 'CSV']);
Route::get('get-csv-products', [SaleController::class, 'CSV']);
Route::get('get-csv-purchases', [SaleController::class, 'CSV']);
Route::get('get-csv-expenses', [SaleController::class, 'CSV']);
Route::get('get-csv-productions', [SaleController::class, 'CSV']);

Auth::routes(['verify' => true]);

Route::middleware(['auth', 'verified'])->group(function () {

    Route::get('/home', [HomeController::class, 'index'])->name('home');
    Route::get('/dashboard', [HomeController::class, 'index'])->name('dashboard');
    Route::post('get-dashboard', [HomeController::class, 'getDashboard']);
    Route::get('get-yearly-chart', [HomeController::class, 'getYearlyChart']);

    Route::get('/user-profile-setting', [SettingController::class, 'userProfileSetting'])->name('user-profile-setting');
    Route::post('profile-update', [SettingController::class, 'update'])->name('profile-update');

    Route::get('/setting', [SettingController::class, 'Setting'])->name('setting');
    Route::post('get-products', [ProductController::class, 'getProducts']);
    Route::resource('product', ProductController::class);
    Route::get('get-price/{product}', [ProductController::class, 'getPrice']);
    Route::get('add-new-row', [SaleController::class, 'addNewRow']);
    Route::get('update-products', [SaleController::class, 'updateProducts']);

    Route::post('get-sales', [SaleController::class, 'getSales']);
    Route::get('generate-pdf/{id}', [SaleController::class, 'generatePDF'])->name('generate-pdf');
    Route::resource('sale', SaleController::class);
    Route::post('get-purchases', [PurchaseController::class, 'getPurchases']);
    Route::resource('purchase', PurchaseController::class);
    Route::post('get-expenses', [ExpenseController::class, 'getExpenses']);
    Route::resource('expense', ExpenseController::class);
    Route::post('get-productions', [ProductionHistoryController::class, 'getProduction']);
    Route::resource('production', ProductionHistoryController::class);
    Route::get('cost-ledger', [ProductCostLedgerController::class, 'index'])->name('cost-ledger.index');
    Route::get('profit-loss', [ProfitLossController::class, 'index'])->name('profit-loss.index');
    Route::post('get-profit-loss', [ProfitLossController::class, 'getReport']);
    Route::post('get-customers', [CustomerController::class, 'getCustomers']);
    Route::resource('customer', CustomerController::class);
    Route::resource('vendor', VendorController::class);
    Route::get('deposit-html', [DepositHistoryController::class, 'index']);
    Route::resource('deposit', DepositHistoryController::class);

    // Gate Pass
    Route::get('sale/{sale}/gate-pass/create', [GatePassController::class, 'create'])->name('gate-pass.create');
    Route::post('sale/{sale}/gate-pass', [GatePassController::class, 'store'])->name('gate-pass.store');
    Route::get('gate-pass/{gatePass}', [GatePassController::class, 'show'])->name('gate-pass.show');
    Route::get('gate-pass/{gatePass}/print', [GatePassController::class, 'generatePDF'])->name('gate-pass.print');
    Route::delete('gate-pass/{gatePass}', [GatePassController::class, 'destroy'])->name('gate-pass.destroy');
    Route::get('gate-pass', [GatePassController::class, 'index'])->name('gate-pass.index');

    Route::resource('driver', DriverController::class)->except(['show']);
    Route::resource('vehicle', VehicleController::class)->except(['show']);
});
