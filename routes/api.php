<?php

use App\Http\Controllers\Core\Auth\LoginController;
use App\Http\Controllers\Core\Installer\CompanySettingController;
use App\Http\Controllers\Core\Installer\DatabaseManagerController;
use App\Http\Controllers\Core\Installer\InstallerController;
use App\Http\Controllers\Core\Installer\PurchasecodeController;
use App\Http\Controllers\Core\Lang\LanguageController;
use App\Http\Controllers\Invoice\Product\ProductController;
use App\Http\Controllers\StripeController;
use App\Http\Controllers\SupplierController;
use Illuminate\Routing\Router;
use App\Http\Controllers\TransportDocumentController;
use App\Http\Controllers\TransportWorkflowController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TransportDocumentProductController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/


// Route::middleware('not_install')->group(function () {
//     Route::get('installation/requirements', [InstallerController::class, 'index']);
//     Route::post('purchase-code/check', [PurchasecodeController::class, 'check'])->name('check.purchase-code');
//     Route::post('connect/database', [DatabaseManagerController::class, 'setConnect'])->name('connect.database');
//     Route::post('user-store', [DatabaseManagerController::class, 'userStore'])->name('user.store');
//     Route::post('company-store', [CompanySettingController::class, 'update'])->name('company.store');
//     Route::post('email-store', [DatabaseManagerController::class, 'update'])->name('email.store');
//     Route::post('setup-skip', [DatabaseManagerController::class, 'setupSkip'])->name('skip-setup');
// });





Route::group(['prefix' => 'auth'], function (Router $router) {
    $router->post('login', [LoginController::class, 'login']);
});

include_route_files(__DIR__ . '/additional/');


include_route_files(__DIR__ . '/core/');


Route::group(['middleware' => ['guest'], 'prefix' => 'users'], function () {

    include_route_files(__DIR__ . '/user/');
});


include_route_files(__DIR__ . '/invoice/');


Route::get('languages/{locale}', [LanguageController::class, 'index']);


Route::apiResource('suppliers', SupplierController::class);
Route::get('/pallet-ids', [ProductController::class, 'getPalletIds']);

Route::apiResource('transport-documents', TransportDocumentController::class);
Route::post('transport-documents/{id}/prepare', [TransportWorkflowController::class, 'prepareGoods']);
Route::post('transport-documents/{id}/load', [TransportWorkflowController::class, 'loadAndTransport']);
Route::post('transport-documents/{id}/deliver', [TransportWorkflowController::class, 'deliver']);
Route::post('transport-documents/{id}/archive', [TransportWorkflowController::class, 'archive']);
Route::post('transport-documents/{id}/generate-pdf', [TransportDocumentController::class, 'generatePdf']);
Route::post('transport-documents/{id}/signature', [TransportWorkflowController::class, 'uploadSignature']);
Route::post('transport-documents/print-label', [TransportWorkflowController::class, 'printLabel']); 

Route::post('transport-documents/{id}/generate-pdf', [TransportDocumentProductController::class, 'generatePdf']);
Route::apiResource('transport-document-products', TransportDocumentProductController::class)->only(['store']);
Route::get('transport-document-products', [TransportDocumentProductController::class, 'index']);
Route::get('/transport-documents/{id}/products', [TransportDocumentController::class, 'getProducts']);
Route::get('transport-documents/history', [TransportDocumentController::class, 'history']);

Route::get('invoice/selected/pallets', [ProductController::class, 'selectedPallets']);

