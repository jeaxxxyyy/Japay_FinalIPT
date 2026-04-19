<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\TestController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\EmailController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\ReportingController;
use App\Http\Controllers\StatementOfAccountController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/minimal', function () {
    return view('minimal');
});

Route::get('/test', [TestController::class, 'test'])->name('test');

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware('role:admin|manager|staff|user')
    ->name('dashboard');

// Admin Routes
Route::name('admin.')->prefix('admin')->group(function () {
    Route::resource('products', ProductController::class);
    Route::resource('users', UserController::class);
    Route::resource('orders', OrderController::class);
    Route::resource('categories', CategoryController::class);
    Route::post('email/send', [EmailController::class, 'send'])->name('email.send');
    Route::post('email/draft', [EmailController::class, 'saveDraft'])->name('email.draft');
    Route::get('email', [EmailController::class, 'index'])->name('email.index');
    Route::get('reports', [ReportController::class, 'index'])->name('reports.index');
    Route::post('reports/export', [ReportController::class, 'export'])->name('reports.export');
});

// Shorthand routes for easier access
Route::name('products.')->prefix('products')->group(function () {
    Route::get('', [ProductController::class, 'index'])
        ->middleware('permission:view_products')
        ->name('index');
    Route::get('create', [ProductController::class, 'create'])
        ->middleware('permission:create_products')
        ->name('create');
    Route::post('', [ProductController::class, 'store'])
        ->middleware('permission:create_products')
        ->name('store');
    Route::get('{product}', [ProductController::class, 'show'])
        ->middleware('permission:view_products')
        ->name('show');
    Route::get('{product}/edit', [ProductController::class, 'edit'])
        ->middleware('permission:edit_products')
        ->name('edit');
    Route::put('{product}', [ProductController::class, 'update'])
        ->middleware('permission:edit_products')
        ->name('update');
    Route::delete('{product}', [ProductController::class, 'destroy'])
        ->middleware('permission:delete_products')
        ->name('destroy');
    Route::delete('{image}/image', [ProductController::class, 'deleteImage'])
        ->middleware('permission:upload_product_images')
        ->name('image.delete');
    Route::put('{image}/primary', [ProductController::class, 'setPrimaryImage'])
        ->middleware('permission:upload_product_images')
        ->name('image.primary');
});

Route::name('users.')->prefix('users')->group(function () {
    Route::get('', [UserController::class, 'index'])
        ->middleware('permission:view_users')
        ->name('index');
    Route::post('', [UserController::class, 'store'])
        ->middleware('permission:create_users')
        ->name('store');
});

Route::name('orders.')->prefix('orders')->group(function () {
    Route::get('', [OrderController::class, 'index'])
        ->middleware('permission:view_orders')
        ->name('index');
    Route::post('', [OrderController::class, 'store'])
        ->middleware('permission:create_orders')
        ->name('store');
});

Route::name('categories.')->prefix('categories')->group(function () {
    Route::get('', [CategoryController::class, 'index'])->name('index');
    Route::post('', [CategoryController::class, 'store'])->name('store');
});

Route::name('email.')
    ->prefix('email')
    ->middleware('role:admin|manager')
    ->group(function () {
    Route::get('', [EmailController::class, 'index'])->name('index');
    Route::post('send', [EmailController::class, 'send'])->name('send');
});

Route::name('reports.')
    ->prefix('reports')
    ->middleware('permission:view_reports')
    ->group(function () {
    Route::get('', [ReportController::class, 'index'])->name('index');
});

// Reporting Routes (Complex Queries & Analytics)
Route::name('reporting.')->prefix('reporting')->group(function () {
    Route::get('/', [ReportingController::class, 'index'])
        ->middleware('permission:view_reports')
        ->name('dashboard');
    Route::get('/soa', [ReportingController::class, 'soaReport'])
        ->middleware('permission:view_reports')
        ->name('soa');
    Route::get('/orders', [ReportingController::class, 'ordersReport'])
        ->middleware('permission:view_reports')
        ->name('orders');
    Route::get('/audit', [ReportingController::class, 'auditReport'])
        ->middleware('permission:view_audit_logs')
        ->name('audit');
    Route::get('/export/{reportType}/pdf', [ReportingController::class, 'exportPDF'])
        ->middleware('permission:export_reports')
        ->name('export.pdf');
    Route::get('/export/{reportType}/csv', [ReportingController::class, 'exportCSV'])
        ->middleware('permission:export_reports')
        ->name('export.csv');
});

// SOA Routes
Route::prefix('soa')->name('soa.')->group(function () {
    Route::get('/demo', [StatementOfAccountController::class, 'indexHtml'])
        ->middleware('permission:view_soa')
        ->name('demo');
    Route::get('/create', [StatementOfAccountController::class, 'create'])
        ->middleware('permission:create_soa')
        ->name('create');
    Route::post('/', [StatementOfAccountController::class, 'store'])
        ->middleware('permission:create_soa')
        ->name('store');
    Route::post('/bulk/send', [StatementOfAccountController::class, 'sendBulk'])
        ->middleware('permission:send_soa')
        ->name('bulk.send');
    Route::get('/print-all', [StatementOfAccountController::class, 'printAll'])
        ->middleware('permission:download_soa_pdf')
        ->name('print.all');
    Route::get('/print/all', [StatementOfAccountController::class, 'printAll'])
        ->middleware('permission:download_soa_pdf')
        ->name('print.all.legacy');
    Route::get('/', [StatementOfAccountController::class, 'index'])
        ->middleware('permission:view_soa')
        ->name('index');
    Route::get('/{soa}', [StatementOfAccountController::class, 'show'])
        ->middleware('permission:view_soa')
        ->name('show');
    Route::put('/{soa}', [StatementOfAccountController::class, 'update'])
        ->middleware('permission:edit_soa')
        ->name('update');
    Route::delete('/{soa}', [StatementOfAccountController::class, 'destroy'])
        ->middleware('permission:delete_soa')
        ->name('destroy');
    Route::post('/{soa}/send', [StatementOfAccountController::class, 'send'])
        ->middleware('permission:send_soa')
        ->name('send');
    Route::post('/{soa}/status', [StatementOfAccountController::class, 'updateStatus'])
        ->middleware('permission:edit_soa')
        ->name('update-status');
    Route::get('/{soa}/pdf', [StatementOfAccountController::class, 'pdf'])
        ->middleware('permission:download_soa_pdf')
        ->name('pdf');
});
