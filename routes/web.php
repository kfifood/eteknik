<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ElectricityMonitoringController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\ItemStockController;
use App\Http\Controllers\JobOrderController;
use App\Http\Controllers\MaterialRequestController;
use App\Http\Controllers\StockReportController;
use App\Http\Controllers\ToolLoanController;
use App\Http\Controllers\ToolReportController;
use App\Http\Controllers\UnitController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\WarehouseController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/login');
Auth::routes(['register' => false]);
// routes/web.php
Route::get('/test-rfid-route', function () {
    return response()->json([
        'message'    => 'RFID Route is accessible',
        'csrf_token' => csrf_token(),
    ]);
});

Route::post('/login/rfid', [App\Http\Controllers\Auth\LoginController::class, 'loginWithRfid'])->name('login.rfid');

// TEST: Pindahkan sementara di luar group auth
Route::get('/items/form-data', [ItemController::class, 'getFormData'])
    ->name('items.form-data');

// TEST: Tambahkan ini di luar group auth untuk testing
Route::get('/job-orders/form-data', [JobOrderController::class, 'getFormData'])
    ->name('job-orders.form-data');

Route::get('/material-requests/form-data', [MaterialRequestController::class, 'getFormData'])
    ->name('material-requests.form-data');
Route::get('/material-requests/job-order/{jobOrder}', [MaterialRequestController::class, 'getJobOrderDetails'])
    ->name('material-requests.job-order-details');

// Di dalam middleware auth group - KEMBALIKAN ke dalam middleware
Route::get('/electricity-monitoring/buffer/{bufferId}/edit-data', [ElectricityMonitoringController::class, 'editBufferData'])->name('electricity-monitoring.buffer.edit-data');
Route::put('/electricity-monitoring/buffer/{bufferId}/update-data', [ElectricityMonitoringController::class, 'updateBufferData'])->name('electricity-monitoring.buffer.update-data'); // GANTI POST MENJADI PUT

Route::get('/tool-loans/form-data', [ToolLoanController::class, 'getFormData'])
    ->name('tool-loans.form-data');
Route::get('/tool-loans/job-order/{jobOrder}', [ToolLoanController::class, 'getJobOrderDetails'])
    ->name('tool-loans.job-order-details');

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/users', [UserController::class, 'index'])->name('users.index');
    Route::get('/users/data', [UserController::class, 'getUsers'])->name('users.data');
    Route::post('/users', [UserController::class, 'store'])->name('users.store');
    Route::put('/users/{id}', [UserController::class, 'update'])->name('users.update');
    Route::delete('/users/{id}', [UserController::class, 'destroy'])->name('users.destroy');
    Route::get('/users/{id}', [UserController::class, 'show'])->name('users.show');

    // Categories Routes
    Route::resource('categories', CategoryController::class);
    Route::post('categories/{category}/toggle-status', [CategoryController::class, 'toggleStatus'])
        ->name('categories.toggle-status');

    // Units Routes
    Route::resource('units', UnitController::class)->except(['create', 'edit']);
    Route::post('units/{unit}/toggle-status', [UnitController::class, 'toggleStatus'])
        ->name('units.toggle-status');
    Route::get('/units/{unit}/items', function (App\Models\Unit $unit) {
        $unit->load('items.category');
        return response()->json([
            'items' => $unit->items,
        ]);
    })->name('units.items');

    // Items Routes
    Route::resource('items', ItemController::class)->except(['create', 'edit']);
    Route::post('items/{item}/toggle-status', [ItemController::class, 'toggleStatus'])
        ->name('items.toggle-status');
    Route::post('/items/generate-code', [ItemController::class, 'generateCode'])->name('items.generate-code');

Route::resource('warehouses', WarehouseController::class);
Route::post('/warehouses/{warehouse}/toggle-status', [WarehouseController::class, 'toggleStatus'])->name('warehouses.toggle-status');
Route::get('/warehouses-data', [WarehouseController::class, 'getWarehouses'])->name('warehouses.data');

    // Job Orders Routes
    Route::resource('job-orders', JobOrderController::class)->except(['create', 'edit']);
    Route::post('job-orders/{jobOrder}/update-status', [JobOrderController::class, 'updateStatus'])
        ->name('job-orders.update-status');
    Route::post('/job-orders/generate-job-number', [JobOrderController::class, 'generateJobNumber'])->name('job-orders.generate-job-number');

    // Material Requests Routes
    Route::resource('material-requests', MaterialRequestController::class)->except(['create', 'edit']);
    Route::post('material-requests/{materialRequest}/approve', [MaterialRequestController::class, 'approve'])
        ->name('material-requests.approve');
    Route::post('material-requests/{materialRequest}/reject', [MaterialRequestController::class, 'reject'])
        ->name('material-requests.reject');

    // Tool Loans Routes
    Route::resource('tool-loans', ToolLoanController::class)->except(['create', 'edit']);
    Route::post('tool-loans/{toolLoan}/approve', [ToolLoanController::class, 'approve'])
        ->name('tool-loans.approve');
    Route::post('tool-loans/{toolLoan}/reject', [ToolLoanController::class, 'reject'])
        ->name('tool-loans.reject');
    Route::post('tool-loans/{toolLoan}/mark-on-loan', [ToolLoanController::class, 'markAsOnLoan'])
        ->name('tool-loans.mark-on-loan');
    Route::post('tool-loans/{toolLoan}/return', [ToolLoanController::class, 'return'])
        ->name('tool-loans.return');
    Route::get('/tool-loans/job-orders/{technicianId}', [ToolLoanController::class, 'getJobOrdersByTechnician'])->name('tool-loans.job-orders-by-technician');

    // Di dalam Route::middleware(['auth'])->group(function () {

//// Stock Management Routes - URUTAN PENTING!
    Route::prefix('stock')->group(function () {
        // Route GET yang spesifik HARUS di atas route parameter {id}
        Route::get('/items', [ItemStockController::class, 'getItems'])->name('stock.items');
        Route::get('/current-stock', [ItemStockController::class, 'getCurrentStock'])->name('stock.current-stock');
        Route::get('/low-stock', [ItemStockController::class, 'getLowStock'])->name('stock.low-stock');
        Route::get('/item/{id}/movement', [ItemStockController::class, 'getItemStockMovement'])->name('stock.item-movement');

        /* ROUTE EXPORT BARU - TANPA PACKAGE
        Route::get('/export-csv', [ItemStockController::class, 'exportManual'])->name('stock.export.csv');
        Route::get('/export-excel', [ItemStockController::class, 'exportExcel'])->name('stock.export.excel');
        Route::get('/export-pdf', [ItemStockController::class, 'exportPDF'])->name('stock.export.pdf');*/

        // Tambahkan route ini
        Route::get('/stock/export/{format}', [ItemStockController::class, 'exportWithFilters'])->name('stock.export.filtered');
        // Route resource
        Route::get('/', [ItemStockController::class, 'index'])->name('stock.index');
        Route::post('/', [ItemStockController::class, 'store'])->name('stock.store');

        // Route dengan parameter {id} HARUS di bawah route yang spesifik
        Route::get('/{id}', [ItemStockController::class, 'show'])->name('stock.show');
        Route::put('/{id}', [ItemStockController::class, 'update'])->name('stock.update');
        Route::delete('/{id}', [ItemStockController::class, 'destroy'])->name('stock.destroy');

        // POST routes
        Route::post('/quick-adjustment', [ItemStockController::class, 'quickAdjustment'])->name('stock.quick-adjustment');
    });

// Electricity Monitoring Routes - SEDERHANA
    Route::get('/electricity-monitoring', [ElectricityMonitoringController::class, 'index'])->name('electricity-monitoring.index');
    Route::post('/electricity-monitoring', [ElectricityMonitoringController::class, 'store'])->name('electricity-monitoring.store');
// Di routes/web.php - pastikan konsisten
    Route::get('/electricity-monitoring/{electricityMonitoring}', [ElectricityMonitoringController::class, 'show'])->name('electricity-monitoring.show');
// Di web.php - ganti {id} menjadi {electricityMonitoring}
    Route::put('/electricity-monitoring/{electricityMonitoring}', [ElectricityMonitoringController::class, 'update'])->name('electricity-monitoring.update');
    Route::delete('/electricity-monitoring/{electricityMonitoring}', [ElectricityMonitoringController::class, 'destroy'])->name('electricity-monitoring.destroy');

// STATISTICS ROUTE - PASTI BEKERJA
    Route::get('/electricity-monitoring-stats', [ElectricityMonitoringController::class, 'getConsumptionStats'])->name('electricity-monitoring.stats');
    Route::get('/electricity-monitoring/check-date/{date}', [ElectricityMonitoringController::class, 'checkDateAvailability'])->name('electricity-monitoring.check-date');

// ========== ROUTES BARU UNTUK BUFFER SYSTEM ==========
    Route::post('/electricity-monitoring/buffer/store', [ElectricityMonitoringController::class, 'storeToBuffer'])->name('electricity-monitoring.buffer.store');
    Route::post('/electricity-monitoring/buffer/{bufferId}/approve', [ElectricityMonitoringController::class, 'approveBuffer'])->name('electricity-monitoring.buffer.approve');
    Route::post('/electricity-monitoring/buffer/{bufferId}/reject', [ElectricityMonitoringController::class, 'rejectBuffer'])->name('electricity-monitoring.buffer.reject');
    Route::post('/electricity-monitoring/{electricityMonitoring}/edit-to-buffer', [ElectricityMonitoringController::class, 'editToBuffer'])->name('electricity-monitoring.edit-to-buffer');
    Route::get('/electricity-monitoring/buffer/{date}/{timeSlot}', [ElectricityMonitoringController::class, 'getBufferData'])->name('electricity-monitoring.buffer.get-data');
    Route::get('/electricity-monitoring/buffer-status/{date}', [ElectricityMonitoringController::class, 'getBufferStatus'])->name('electricity-monitoring.buffer.status');
    Route::get('/electricity-monitoring/buffer/{bufferId}', [ElectricityMonitoringController::class, 'getBufferDetail'])->name('electricity-monitoring.buffer.detail');

// Route untuk cek status transfer data
    Route::get('/electricity-monitoring/transfer-status/{date}', [ElectricityMonitoringController::class, 'checkTransferStatus'])
        ->name('electricity-monitoring.transfer-status');

// Routes untuk approve/reject per tanggal
    Route::get('/electricity-monitoring/date/{date}/summary', [ElectricityMonitoringController::class, 'getDateSummary'])->name('electricity-monitoring.date.summary');
    Route::post('/electricity-monitoring/date/{date}/approve', [ElectricityMonitoringController::class, 'approveDate'])->name('electricity-monitoring.date.approve');
    Route::post('/electricity-monitoring/date/{date}/reject', [ElectricityMonitoringController::class, 'rejectDate'])->name('electricity-monitoring.date.reject');

// Tambahkan route ini di web.php
    Route::prefix('stock-report')->group(function () {
        Route::get('/', [StockReportController::class, 'index'])->name('stock-report.index');
        Route::get('/export', [StockReportController::class, 'export'])->name('stock-report.export');
    });

// Di web.php - update routes tool report
    Route::prefix('tool-report')->group(function () {
        Route::get('/', [ToolReportController::class, 'index'])->name('tool-report.index');
        Route::get('/export', [ToolReportController::class, 'export'])->name('tool-report.export');
        Route::get('/{itemId}/detail', [ToolReportController::class, 'getToolDetail'])->name('tool-report.detail');
    });

// Tambahkan route debug di web.php
    Route::get('/tool-report/debug/{itemId?}', [ToolReportController::class, 'debugToolReport'])
        ->name('tool-report.debug');

    Route::post('/logout', function () {
        Auth::logout();
        return redirect('/login');
    })->name('logout');
});
