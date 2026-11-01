<?php

use App\Http\Controllers\Backend\ActivityLogController;
use App\Http\Controllers\Backend\Approvals\ApprovalInboxController;
use App\Http\Controllers\Backend\Approvals\ApprovalRequestController;
use App\Http\Controllers\Backend\Approvals\ApprovalWorkflowController;
use App\Http\Controllers\Backend\AttachmentController;
use App\Http\Controllers\Backend\Attendance\AttendanceRecordController;
use App\Http\Controllers\Backend\Attendance\AttendanceReportController;
use App\Http\Controllers\Backend\Attendance\AttendanceShiftController;
use App\Http\Controllers\Backend\AuthController;
use App\Http\Controllers\Backend\DashboardApiController;
use App\Http\Controllers\Backend\DashboardController;
use App\Http\Controllers\Backend\MediaLibraryController;
use App\Http\Controllers\Backend\DepartmentController;
use App\Http\Controllers\Backend\DesignationController;
use App\Http\Controllers\Backend\DocumentCategoryController;
use App\Http\Controllers\Backend\DocumentController;
use App\Http\Controllers\Backend\DocumentFolderController;
use App\Http\Controllers\Backend\Labour\LabourAttendanceController;
use App\Http\Controllers\Backend\Labour\LabourController;
use App\Http\Controllers\Backend\Labour\LabourWeeklyPayrollController;
use App\Http\Controllers\Backend\Documents\DigitalSignatureController;
use App\Http\Controllers\Backend\Documents\PrintableDocumentController;
use App\Http\Controllers\Backend\EmployeeController;
use App\Http\Controllers\Backend\Equipment\EquipmentCategoryController;
use App\Http\Controllers\Backend\Equipment\EquipmentController;
use App\Http\Controllers\Backend\Equipment\EquipmentMaintenancePlanController;
use App\Http\Controllers\Backend\Equipment\EquipmentMaintenanceRecordController;
use App\Http\Controllers\Backend\Equipment\EquipmentMeterReadingController;
use App\Http\Controllers\Backend\Equipment\EquipmentMovementController;
use App\Http\Controllers\Backend\Equipment\EquipmentStatusHistoryController;
use App\Http\Controllers\Backend\Equipment\Reports\EquipmentCostReportController;
use App\Http\Controllers\Backend\Equipment\Reports\EquipmentLifecycleReportController;
use App\Http\Controllers\Backend\Equipment\Reports\EquipmentLocationReportController;
use App\Http\Controllers\Backend\Equipment\Reports\EquipmentMovementReportController;
use App\Http\Controllers\Backend\Equipment\Reports\EquipmentSiteDistributionReportController;
use App\Http\Controllers\Backend\Equipment\Reports\EquipmentStatusReportController;
use App\Http\Controllers\Backend\Equipment\Reports\EquipmentUtilizationReportController;
use App\Http\Controllers\Backend\Maintenance\Reports\MaintenanceCostReportController;
use App\Http\Controllers\Backend\Maintenance\Reports\MaintenanceDowntimeReportController;
use App\Http\Controllers\Backend\Maintenance\Reports\MaintenanceServiceHistoryReportController;
use App\Http\Controllers\Backend\Maintenance\Reports\MaintenanceSiteReportController;
use App\Http\Controllers\Backend\Maintenance\Reports\MaintenanceSummaryReportController;
use App\Http\Controllers\Backend\Maintenance\Reports\MaintenanceUpcomingReportController;
use App\Http\Controllers\Backend\GeneralSettingController;
use App\Http\Controllers\Backend\Inventory\InventoryStockController;
use App\Http\Controllers\Backend\Inventory\InventoryTransactionController;
use App\Http\Controllers\Backend\Inventory\MaterialCategoryController;
use App\Http\Controllers\Backend\Inventory\MaterialController;
use App\Http\Controllers\Backend\Inventory\StockAdjustmentController;
use App\Http\Controllers\Backend\Inventory\StockAlertController;
use App\Http\Controllers\Backend\Inventory\SupplierController;
use App\Http\Controllers\Backend\Inventory\UnitOfMeasureController;
use App\Http\Controllers\Backend\LanguageController;
use App\Http\Controllers\Backend\MaterialIssuance\MaterialIssueRequestController;
use App\Http\Controllers\Backend\MaterialTransferController;
use App\Http\Controllers\Backend\NotificationController;
use App\Http\Controllers\Backend\NotificationPreferenceController;
use App\Http\Controllers\Backend\PushSubscriptionController;
use App\Http\Controllers\Backend\Occupancy\OccupancyReportController;
use App\Http\Controllers\Backend\Occupancy\OccupantController;
use App\Http\Controllers\Backend\ProgressReportController;
use App\Http\Controllers\Backend\ProjectController;
use App\Http\Controllers\Backend\Purchasing\PurchaseReceiptController;
use App\Http\Controllers\Backend\Purchasing\PurchaseReorderRequestController;
use App\Http\Controllers\Backend\Purchasing\PurchaseReturnController;
use App\Http\Controllers\Backend\Reports\InventoryReportController;
use App\Http\Controllers\Backend\Reports\LabourSummaryReportController;
use App\Http\Controllers\Backend\Reports\ProjectCostForecastReportController;
use App\Http\Controllers\Backend\Reports\ProjectSiteReportController;
use App\Http\Controllers\Backend\Reports\ReportExportController;
use App\Http\Controllers\Backend\Reports\SubcontractorSummaryReportController;
use App\Http\Controllers\Backend\Subcontractors\PaymentCertificateController;
use App\Http\Controllers\Backend\Subcontractors\SubcontractorContractController;
use App\Http\Controllers\Backend\Subcontractors\SubcontractorController;
use App\Http\Controllers\Backend\Subcontractors\SubcontractorStatementController;
use App\Http\Controllers\Backend\RoleController;
use App\Http\Controllers\Backend\SiteController;
use App\Http\Controllers\Backend\SiteStoreLookupController;
use App\Http\Controllers\Backend\SystemLogController;
use App\Http\Controllers\Backend\UserController;
use App\Http\Controllers\Modules\Company\CompanyProfileController;
use Illuminate\Support\Facades\Route;

/**
 * Route for Language switch route used by admin header dropdown
 */
Route::get('/change-language/{language}', function (string $language) {
    session(['locale' => $language]);
    app()->setLocale($language);

    return back();
})->name('admin.change.language');

Route::name('admin.')->group(function () {

    // Guest routes (not authenticated)
    Route::name('auth.')->group(function () {
        Route::middleware('guest:web')->group(function () {
            // Login Routes
            Route::get('/', [AuthController::class, 'login'])->name('login');
            Route::post('/login', [AuthController::class, 'authenticate'])->name('login.submit');

            // Forgot Password Routes
            Route::get('/forgot-password', [AuthController::class, 'forgetPassword'])->name('forget.password.request');
            Route::post('/forgot-password', [AuthController::class, 'sendResetLink'])->name('forget.password.submit');
            // Reset Password Routes
            Route::get('/reset-password/{token}', [AuthController::class, 'showResetForm'])->name('reset.password');
            Route::post('/reset-password', [AuthController::class, 'resetPassword'])->name('reset.password.update');
        });

        Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    });

    Route::middleware(['auth:web', 'active-user', 'check-permission', 'system-logs', 'demo'])->group(function () {

        Route::controller(AuthController::class)->prefix('profile')->name('profile.')->group(function () {
            Route::get('/edit', 'editProfile')->name('edit');
            Route::put('/update', 'updateProfile')->name('update');
            Route::get('/change-password', 'editPassword')->name('password.edit');
            Route::put('/change-password', 'updatePassword')->name('password.update');
        });

        Route::get('/dashboard', [DashboardController::class, 'dashboard'])->name('dashboard.index');
        // Route::get('/components', [DashboardController::class, 'components'])->name('components');

        Route::prefix('dashboard/api')->name('dashboard.api.')->withoutMiddleware('check-permission')->group(function () {
            Route::get('/widgets',          [DashboardApiController::class, 'widgets'])->name('widgets');
            Route::get('/project-health',   [DashboardApiController::class, 'projectHealth'])->name('project-health');
            Route::get('/charts',           [DashboardApiController::class, 'charts'])->name('charts');
            Route::get('/maintenance',      [DashboardApiController::class, 'maintenance'])->name('maintenance');
            Route::get('/stock-alerts',     [DashboardApiController::class, 'stockAlerts'])->name('stock-alerts');
            Route::get('/transfers',        [DashboardApiController::class, 'transfers'])->name('transfers');
            Route::get('/progress-reports', [DashboardApiController::class, 'progressReports'])->name('progress-reports');
            Route::get('/equipment',        [DashboardApiController::class, 'equipment'])->name('equipment');
            Route::get('/hr',               [DashboardApiController::class, 'hr'])->name('hr');
            Route::get('/occupancy',        [DashboardApiController::class, 'occupancy'])->name('occupancy');
            Route::get('/media',            [DashboardApiController::class, 'media'])->name('media');
        });
        Route::controller(NotificationController::class)->prefix('notifications')->name('notifications.')->group(function () {
            Route::get('/', 'index')->name('index');
            Route::patch('/mark-all-read', 'markAllRead')->name('mark-all-read');
            Route::patch('/{notification}/mark-read', 'markRead')->name('mark-read');
            Route::patch('/{notification}/mark-unread', 'markUnread')->name('mark-unread');
        });
        Route::controller(NotificationPreferenceController::class)->prefix('notification-preferences')->name('notification-preferences.')->group(function () {
            Route::get('/', 'index')->name('index');
            Route::put('/update', 'update')->name('update');
        });
        Route::controller(PushSubscriptionController::class)->prefix('push-subscriptions')->name('push-subscriptions.')->group(function () {
            Route::post('/', 'store')->name('store');
            Route::delete('/', 'destroy')->name('destroy');
            Route::post('/test', 'test')->name('test');
        });
        Route::prefix('lookups')->name('lookups.')->group(function () {
            Route::get('/site-stores', [SiteStoreLookupController::class, 'index'])->name('site-stores');
        });
        Route::get('/attachments/{attachment}/download', [AttachmentController::class, 'download'])->name('attachments.download');
        Route::get('/printable-documents/{printableDocument}/download', [PrintableDocumentController::class, 'download'])->name('printable-documents.download');
        Route::post('/digital-signatures', [DigitalSignatureController::class, 'store'])->name('digital-signatures.store');
        Route::prefix('reports')->name('reports.')->group(function () {
            Route::get('/project-site', [ProjectSiteReportController::class, 'index'])->name('project-site.index');
            Route::get('/subcontractor-summary', [SubcontractorSummaryReportController::class, 'index'])->name('subcontractor-summary.index');
            Route::get('/labour-summary', [LabourSummaryReportController::class, 'index'])->name('labour-summary.index');
            Route::get('/cost-forecast', [ProjectCostForecastReportController::class, 'index'])->name('cost-forecast.index');
            Route::get('/cost-forecast/print', [ProjectCostForecastReportController::class, 'print'])->name('cost-forecast.print');
            Route::get('/inventory', [InventoryReportController::class, 'index'])->name('inventory.index');
            Route::prefix('inventory-reports')->name('inventory.')->group(function () {
                Route::get('/stock', [InventoryReportController::class, 'stock'])->name('stock.index');
                Route::get('/stock/print', [InventoryReportController::class, 'stockPrint'])->name('stock.print');
                Route::get('/material-cost', [InventoryReportController::class, 'materialCost'])->name('material-cost.index');
                Route::get('/material-cost/print', [InventoryReportController::class, 'materialCostPrint'])->name('material-cost.print');
                Route::get('/site-material-cost', [InventoryReportController::class, 'siteMaterialCost'])->name('site-material-cost.index');
                Route::get('/site-material-cost/print', [InventoryReportController::class, 'siteMaterialCostPrint'])->name('site-material-cost.print');
                Route::get('/receipts', [InventoryReportController::class, 'receipts'])->name('receipts.index');
                Route::get('/receipts/print', [InventoryReportController::class, 'receiptsPrint'])->name('receipts.print');
                Route::get('/issues', [InventoryReportController::class, 'issues'])->name('issues.index');
                Route::get('/issues/print', [InventoryReportController::class, 'issuesPrint'])->name('issues.print');
                Route::get('/transfers', [InventoryReportController::class, 'transfers'])->name('transfers.index');
                Route::get('/transfers/print', [InventoryReportController::class, 'transfersPrint'])->name('transfers.print');
                Route::get('/consumption', [InventoryReportController::class, 'consumption'])->name('consumption.index');
                Route::get('/consumption/print', [InventoryReportController::class, 'consumptionPrint'])->name('consumption.print');
                Route::get('/wastage', [InventoryReportController::class, 'wastage'])->name('wastage.index');
                Route::get('/wastage/print', [InventoryReportController::class, 'wastagePrint'])->name('wastage.print');
                Route::get('/adjustments', [InventoryReportController::class, 'adjustments'])->name('adjustments.index');
                Route::get('/adjustments/print', [InventoryReportController::class, 'adjustmentsPrint'])->name('adjustments.print');
                Route::get('/valuation', [InventoryReportController::class, 'valuation'])->name('valuation.index');
                Route::get('/valuation/print', [InventoryReportController::class, 'valuationPrint'])->name('valuation.print');
                Route::get('/material-ledger', [InventoryReportController::class, 'materialLedger'])->name('material-ledger.index');
                Route::get('/material-ledger/print', [InventoryReportController::class, 'materialLedgerPrint'])->name('material-ledger.print');
                Route::get('/material-movement', [InventoryReportController::class, 'materialMovement'])->name('material-movement.index');
                Route::get('/material-movement/print', [InventoryReportController::class, 'materialMovementPrint'])->name('material-movement.print');
            });
            Route::post('/exports', [ReportExportController::class, 'store'])->name('exports.store');
            Route::get('/exports/{reportExport}/download', [ReportExportController::class, 'download'])->name('exports.download');
        });

        Route::controller(ProjectController::class)->prefix('projects')->name('projects.')->group(function () {
            Route::get('/', 'index')->name('index');
            Route::get('/create', 'create')->name('create');
            Route::post('/store', 'store')->name('store');
            Route::get('/{project}/show', 'show')->name('show');
            Route::get('/{project}/edit', 'edit')->name('edit');
            Route::put('/{project}/update', 'update')->name('update');
            Route::get('/{project}/archive', 'archiveToggle')->name('archive');
            Route::delete('/{project}/destroy', 'destroy')->name('destroy');
        });

        Route::controller(AttachmentController::class)->prefix('projects')->name('projects.attachments.')->group(function () {
            Route::post('/{project}/attachments/store', 'storeForProject')->name('store');
            Route::delete('/{project}/attachments/{attachment}', 'destroyForProject')->name('destroy');
        });

        Route::controller(SiteController::class)->prefix('sites')->name('sites.')->group(function () {
            Route::get('/', 'index')->name('index');
            Route::get('/create', 'create')->name('create');
            Route::post('/store', 'store')->name('store');
            Route::get('/assignments', 'assignments')->name('assignments');
            Route::post('/assignments/store', 'storeAssignment')->name('assignments.store');
            Route::put('/assignments/{siteManagerAssignment}/update', 'updateAssignment')->name('assignments.update');
            Route::get('/overview', 'overview')->name('overview');
            Route::get('/{site}/show', 'show')->name('show');
            Route::get('/{site}/consolidated', 'consolidated')->name('consolidated');
            Route::get('/{site}/edit', 'edit')->name('edit');
            Route::put('/{site}/update', 'update')->name('update');
            Route::patch('/{site}/archive', 'archiveToggle')->name('archive');
            Route::patch('/{site}/toggle-active', 'activeToggle')->name('toggleActive');
            Route::delete('/{site}/destroy', 'destroy')->name('destroy');
        });

        Route::controller(MediaLibraryController::class)->prefix('media-library')->name('media-library.')->group(function () {
            Route::get('/', 'index')->name('index');
            Route::get('/folder', 'folder')->name('folder');
            Route::get('/category', 'category')->name('category');
            Route::post('/upload', 'store')->name('store');

            // Folder management
            Route::post('/folders', 'storeFolder')->name('folders.store');
            Route::put('/folders/{mediaFolder}', 'updateFolder')->name('folders.update');
            Route::delete('/folders/{mediaFolder}', 'destroyFolder')->name('folders.destroy');

            // Category management
            Route::post('/categories', 'storeCategory')->name('categories.store');
            Route::put('/categories/{mediaCategory}', 'updateCategory')->name('categories.update');
            Route::delete('/categories/{mediaCategory}', 'destroyCategory')->name('categories.destroy');
        });

        Route::controller(DocumentController::class)->prefix('documents')->name('documents.')->group(function () {
            Route::get('/', 'index')->name('index');
            Route::get('/create', 'create')->name('create');
            Route::post('/store', 'store')->name('store');
            Route::get('/{document}/versions-table', 'versionsTable')->name('versions.table');
            Route::get('/{document}/access-logs-table', 'accessLogsTable')->name('access-logs.table');
            Route::get('/{document}/show', 'show')->name('show');
            Route::get('/{document}/edit', 'edit')->name('edit');
            Route::put('/{document}/update', 'update')->name('update');
            Route::patch('/{document}/archive', 'archive')->name('archive');
            Route::post('/{document}/versions/store', 'storeVersion')->name('versions.store');
        });

        Route::controller(DocumentCategoryController::class)->prefix('documents/categories')->name('documents.categories.')->group(function () {
            Route::get('/', 'index')->name('index');
            Route::get('/create', 'create')->name('create');
            Route::post('/store', 'store')->name('store');
            Route::get('/{category}/edit', 'edit')->name('edit');
            Route::put('/{category}/update', 'update')->name('update');
        });

        Route::controller(DocumentFolderController::class)->prefix('documents/folders')->name('documents.folders.')->group(function () {
            Route::get('/', 'index')->name('index');
            Route::get('/create', 'create')->name('create');
            Route::post('/store', 'store')->name('store');
            Route::get('/{folder}/edit', 'edit')->name('edit');
            Route::put('/{folder}/update', 'update')->name('update');
            Route::delete('/{folder}/destroy', 'destroy')->name('destroy');
        });

        Route::controller(DocumentController::class)->prefix('documents/versions')->name('documents.versions.')->group(function () {
            Route::get('/{version}/download', 'downloadVersion')->name('download');
        });

        Route::controller(AttachmentController::class)->prefix('sites')->name('sites.attachments.')->group(function () {
            Route::post('/{site}/attachments/store', 'storeForSite')->name('store');
            Route::delete('/{site}/attachments/{attachment}', 'destroyForSite')->name('destroy');
        });

        Route::controller(ProgressReportController::class)->prefix('progress-reports')->name('progress-reports.')->group(function () {
            Route::get('/', 'index')->name('index');
            Route::get('/create', 'create')->name('create');
            Route::post('/store', 'store')->name('store');
            Route::get('/{progressReport}/show', 'show')->name('show');
            Route::get('/{progressReport}/edit', 'edit')->name('edit');
            Route::put('/{progressReport}/update', 'update')->name('update');
            Route::delete('/{progressReport}/destroy', 'destroy')->name('destroy');
            Route::post('/{progressReport}/revise', 'revise')->name('revise');
            Route::patch('/{progressReport}/submit', 'submit')->name('submit');
            Route::patch('/{progressReport}/review', 'review')->name('review');
            Route::patch('/{progressReport}/return', 'returnToAuthor')->name('return');
            Route::patch('/{progressReport}/approve', 'approve')->name('approve');
        });

        Route::prefix('approvals')->name('approvals.')->group(function () {
            Route::controller(ApprovalWorkflowController::class)->prefix('workflows')->name('workflows.')->group(function () {
                Route::get('/', 'index')->name('index');
                // Route::get('/create', 'create')->name('create');
                Route::post('/store', 'store')->name('store');
                Route::get('/{workflow}/edit', 'edit')->name('edit');
                Route::put('/{workflow}/update', 'update')->name('update');
            });

            Route::controller(ApprovalRequestController::class)->prefix('requests')->name('requests.')->group(function () {
                Route::get('/', 'index')->name('index');
                Route::get('/create', 'create')->name('create');
                Route::get('/workflow-records', 'workflowRecords')->name('workflow-records');
                Route::post('/store', 'store')->name('store');
                Route::get('/{approvalRequest}/show', 'show')->name('show');
                Route::get('/{approvalRequest}/edit', 'edit')->name('edit');
                Route::put('/{approvalRequest}/update', 'update')->name('update');
                Route::patch('/{approvalRequest}/submit', 'submit')->name('submit');
                Route::patch('/{approvalRequest}/approve', 'approve')->name('approve');
                Route::patch('/{approvalRequest}/reject', 'reject')->name('reject');
                Route::patch('/{approvalRequest}/return', 'returnToRequester')->name('return');
                Route::patch('/{approvalRequest}/cancel', 'cancel')->name('cancel');
                Route::get('/{approvalRequest}/print', 'print')->name('print');
            });

            Route::controller(ApprovalInboxController::class)->prefix('inbox')->name('inbox.')->group(function () {
                Route::get('/', 'index')->name('index');
            });
        });

        Route::prefix('inventory')->name('inventory.')->group(function () {
            Route::controller(MaterialCategoryController::class)->prefix('categories')->name('categories.')->group(function () {
                Route::get('/', 'index')->name('index');
                Route::get('/create', 'create')->name('create');
                Route::post('/store', 'store')->name('store');
                Route::get('/{category}/edit', 'edit')->name('edit');
                Route::put('/{category}/update', 'update')->name('update');
            });

            Route::controller(UnitOfMeasureController::class)->prefix('units')->name('units.')->group(function () {
                Route::get('/', 'index')->name('index');
                Route::get('/create', 'create')->name('create');
                Route::post('/store', 'store')->name('store');
                Route::get('/{unit}/edit', 'edit')->name('edit');
                Route::put('/{unit}/update', 'update')->name('update');
            });

            Route::controller(MaterialController::class)->prefix('materials')->name('materials.')->group(function () {
                Route::get('/', 'index')->name('index');
                Route::get('/create', 'create')->name('create');
                Route::post('/store', 'store')->name('store');
                Route::get('/{material}/edit', 'edit')->name('edit');
                Route::put('/{material}/update', 'update')->name('update');
            });

            Route::controller(SupplierController::class)->prefix('suppliers')->name('suppliers.')->group(function () {
                Route::get('/', 'index')->name('index');
                Route::get('/create', 'create')->name('create');
                Route::post('/store', 'store')->name('store');
                Route::get('/{supplier}/edit', 'edit')->name('edit');
                Route::put('/{supplier}/update', 'update')->name('update');
            });

            Route::controller(InventoryStockController::class)->prefix('stocks')->name('stocks.')->group(function () {
                Route::get('/', 'index')->name('index');
                Route::get('/opening-balance/create', 'createOpeningBalance')->name('opening-balance.create');
                Route::post('/opening-balance/store', 'storeOpeningBalance')->name('opening-balance.store');
            });

            Route::controller(InventoryTransactionController::class)->prefix('transactions')->name('transactions.')->group(function () {
                Route::get('/', 'index')->name('index');
            });
        });

        Route::controller(StockAlertController::class)->prefix('stock-alerts')->name('stock-alerts.')->group(function () {
            Route::get('/', 'index')->name('index');
            Route::patch('/{alert}/acknowledge', 'acknowledge')->name('acknowledge');
            Route::patch('/{alert}/resolve', 'resolve')->name('resolve');
            Route::patch('/{alert}/ignore', 'ignore')->name('ignore');
        });

        Route::controller(StockAdjustmentController::class)->prefix('stock-adjustments')->name('stock-adjustments.')->group(function () {
            Route::get('/', 'index')->name('index');
            Route::get('/create', 'create')->name('create');
            Route::post('/store', 'store')->name('store');
            Route::get('/{stockAdjustment}/show', 'show')->name('show');
            Route::patch('/{stockAdjustment}/approve', 'approve')->name('approve');
            Route::patch('/{stockAdjustment}/reject', 'reject')->name('reject');
        });

        Route::controller(MaterialIssueRequestController::class)->prefix('material-issuances')->name('material-issuances.')->group(function () {
            Route::get('/', 'index')->name('index');
            Route::get('/create', 'create')->name('create');
            Route::post('/store', 'store')->name('store');
            Route::get('/{materialIssueRequest}/show', 'show')->name('show');
            Route::get('/{materialIssueRequest}/edit', 'edit')->name('edit');
            Route::put('/{materialIssueRequest}/update', 'update')->name('update');
            Route::patch('/{materialIssueRequest}/submit', 'submit')->name('submit');
            Route::patch('/{materialIssueRequest}/approve', 'approve')->name('approve');
            Route::patch('/{materialIssueRequest}/reject', 'reject')->name('reject');
            Route::patch('/{materialIssueRequest}/confirm', 'confirm')->name('confirm');
            Route::patch('/{materialIssueRequest}/issue', 'issue')->name('issue');
            Route::post('/{materialIssueRequest}/return', 'returnUnused')->name('return');
            Route::patch('/{materialIssueRequest}/close', 'close')->name('close');
            Route::get('/{materialIssueRequest}/print', 'print')->name('print');
        });

        Route::controller(MaterialTransferController::class)->prefix('material-transfers')->name('material-transfers.')->group(function () {
            Route::get('/', 'index')->name('index');
            Route::get('/create', 'create')->name('create');
            Route::post('/store', 'store')->name('store');
            Route::get('/{materialTransfer}/show', 'show')->name('show');
            Route::get('/{materialTransfer}/edit', 'edit')->name('edit');
            Route::put('/{materialTransfer}/update', 'update')->name('update');
            Route::patch('/{materialTransfer}/submit', 'submit')->name('submit');
            Route::patch('/{materialTransfer}/approve', 'approve')->name('approve');
            Route::patch('/{materialTransfer}/reject', 'reject')->name('reject');
            Route::patch('/{materialTransfer}/dispatch', 'dispatch')->name('dispatch');
            Route::patch('/{materialTransfer}/receive', 'receive')->name('receive');
            Route::patch('/{materialTransfer}/close', 'close')->name('close');
            Route::patch('/{materialTransfer}/cancel', 'cancel')->name('cancel');
        });

        Route::prefix('attendance')->name('attendance.')->group(function () {
            Route::controller(AttendanceShiftController::class)->prefix('shifts')->name('shifts.')->group(function () {
                Route::get('/', 'index')->name('index');
                Route::get('/create', 'create')->name('create');
                Route::post('/store', 'store')->name('store');
                Route::get('/{shift}/edit', 'edit')->name('edit');
                Route::put('/{shift}/update', 'update')->name('update');
            });

            Route::controller(AttendanceRecordController::class)->prefix('records')->name('records.')->group(function () {
                Route::get('/', 'index')->name('index');
                Route::get('/create', 'create')->name('create');
                Route::post('/store', 'store')->name('store');
                Route::get('/{record}/show', 'show')->name('show');
                Route::get('/{record}/edit', 'edit')->name('edit');
                Route::put('/{record}/update', 'update')->name('update');
            });

            Route::controller(AttendanceReportController::class)->prefix('reports')->name('reports.')->group(function () {
                Route::get('/', 'index')->name('index');
            });
        });

        Route::prefix('occupancy')->name('occupancy.')->group(function () {
            Route::controller(OccupantController::class)->prefix('allocations')->name('allocations.')->group(function () {
                Route::get('/', 'allocationsIndex')->name('index');
                Route::get('/create', 'createAllocation')->name('create');
                Route::post('/store', 'storeAllocation')->name('store');
            });

            Route::controller(OccupantController::class)->prefix('occupants')->name('occupants.')->group(function () {
                Route::get('/', 'index')->name('index');
                Route::get('/create', 'create')->name('create');
                Route::post('/store', 'store')->name('store');
                Route::get('/{occupant}/show', 'show')->name('show');
                Route::get('/{occupant}/edit', 'edit')->name('edit');
                Route::put('/{occupant}/update', 'update')->name('update');
                Route::get('/{occupant}/allocate', 'createOccupantAllocation')->name('allocations.create');
                Route::post('/{occupant}/allocate', 'storeOccupantAllocation')->name('allocations.store');
                Route::get('/{occupant}/transfer', 'createTransfer')->name('transfers.create');
                Route::post('/{occupant}/transfer', 'storeTransfer')->name('transfers.store');
                Route::get('/{occupant}/release', 'createRelease')->name('releases.create');
                Route::post('/{occupant}/release', 'storeRelease')->name('releases.store');
            });

            Route::controller(OccupancyReportController::class)->prefix('reports')->name('reports.')->group(function () {
                Route::get('/site-breakdown', 'siteBreakdown')->name('site-breakdown.index');
                Route::get('/site-breakdown/print', 'siteBreakdownPrint')->name('site-breakdown.print');
                Route::get('/allocation-history', 'allocationHistory')->name('allocation-history.index');
                Route::get('/allocation-history/print', 'allocationHistoryPrint')->name('allocation-history.print');
            });
        });

        Route::controller(AttachmentController::class)->prefix('progress-reports')->name('progress-reports.attachments.')->group(function () {
            Route::post('/{progressReport}/attachments/store', 'storeForProgressReport')->name('store');
            Route::delete('/{progressReport}/attachments/{attachment}', 'destroyForProgressReport')->name('destroy');
        });

        Route::prefix('purchasing')->name('purchasing.')->group(function () {
            Route::controller(PurchaseReorderRequestController::class)->prefix('reorders')->name('reorders.')->group(function () {
                Route::get('/', 'index')->name('index');
                Route::get('/create', 'create')->name('create');
                Route::post('/store', 'store')->name('store');
                Route::get('/{purchaseReorderRequest}/show', 'show')->name('show');
                Route::get('/{purchaseReorderRequest}/edit', 'edit')->name('edit');
                Route::put('/{purchaseReorderRequest}/update', 'update')->name('update');
                Route::patch('/{purchaseReorderRequest}/submit', 'submit')->name('submit');
                Route::get('/{purchaseReorderRequest}/print', 'print')->name('print');
            });

            Route::controller(PurchaseReceiptController::class)->prefix('receipts')->name('receipts.')->group(function () {
                Route::get('/', 'index')->name('index');
                Route::get('/create', 'create')->name('create');
                Route::post('/store', 'store')->name('store');
                Route::get('/{purchaseReceipt}/show', 'show')->name('show');
                Route::get('/{purchaseReceipt}/print', 'print')->name('print');
            });

            Route::controller(PurchaseReturnController::class)->prefix('returns')->name('returns.')->group(function () {
                Route::get('/', 'index')->name('index');
                Route::get('/create', 'create')->name('create');
                Route::post('/store', 'store')->name('store');
                Route::get('/{purchaseReturn}/show', 'show')->name('show');
                Route::patch('/{purchaseReturn}/submit', 'submit')->name('submit');
                Route::patch('/{purchaseReturn}/approve', 'approve')->name('approve');
                Route::patch('/{purchaseReturn}/cancel', 'cancel')->name('cancel');
                Route::get('/lookup-receipt', 'lookupReceipt')->name('lookup-receipt');
            });
        });

        Route::controller(AttachmentController::class)->prefix('purchase-receipts')->name('purchase-receipts.attachments.')->group(function () {
            Route::post('/{purchaseReceipt}/attachments/store', 'storeForPurchaseReceipt')->name('store');
            Route::delete('/{purchaseReceipt}/attachments/{attachment}', 'destroyForPurchaseReceipt')->name('destroy');
        });

        Route::controller(AttachmentController::class)->prefix('material-transfers')->name('material-transfers.attachments.')->group(function () {
            Route::post('/{materialTransfer}/attachments/store', 'storeForMaterialTransfer')->name('store');
            Route::delete('/{materialTransfer}/attachments/{attachment}', 'destroyForMaterialTransfer')->name('destroy');
        });

        Route::controller(DepartmentController::class)->prefix('departments')->name('departments.')->group(function () {
            Route::get('/', 'index')->name('index');
            Route::get('/create', 'create')->name('create');
            Route::post('/store', 'store')->name('store');
            Route::get('/{department}/edit', 'edit')->name('edit');
            Route::put('/{department}/update', 'update')->name('update');
            Route::get('/{department}/archive', 'archiveToggle')->name('archive');
        });

        Route::controller(DesignationController::class)->prefix('designations')->name('designations.')->group(function () {
            Route::get('/', 'index')->name('index');
            Route::get('/create', 'create')->name('create');
            Route::post('/store', 'store')->name('store');
            Route::get('/{designation}/edit', 'edit')->name('edit');
            Route::put('/{designation}/update', 'update')->name('update');
            Route::get('/{designation}/archive', 'archiveToggle')->name('archive');
        });

        Route::controller(EmployeeController::class)->prefix('employees')->name('employees.')->group(function () {
            Route::get('/', 'index')->name('index');
            Route::get('/create', 'create')->name('create');
            Route::post('/store', 'store')->name('store');
            Route::get('/{employee}/show', 'show')->name('show');
            Route::get('/{employee}/edit', 'edit')->name('edit');
            Route::get('/{employee}/assignments', 'editAssignments')->name('assignments.edit');
            Route::put('/{employee}/update', 'update')->name('update');
            Route::put('/{employee}/assignments', 'updateAssignments')->name('assignments.update');
            Route::get('/{employee}/archive', 'archiveToggle')->name('archive');
        });

        Route::controller(AttachmentController::class)->prefix('employees')->name('employees.attachments.')->group(function () {
            Route::post('/{employee}/attachments/store', 'storeForEmployee')->name('store');
            Route::delete('/{employee}/attachments/{attachment}', 'destroyForEmployee')->name('destroy');
        });

        Route::prefix('equipment')->name('equipment.')->group(function () {
            Route::controller(EquipmentCategoryController::class)->prefix('categories')->name('categories.')->group(function () {
                Route::get('/', 'index')->name('index');
                Route::get('/create', 'create')->name('create');
                Route::post('/store', 'store')->name('store');
                Route::get('/{category}/edit', 'edit')->name('edit');
                Route::put('/{category}/update', 'update')->name('update');
            });

            Route::controller(EquipmentMovementController::class)->prefix('movements')->name('movements.')->group(function () {
                Route::get('/', 'index')->name('index');
            });

            Route::controller(EquipmentMovementController::class)->group(function () {
                Route::get('/dispatch-records/create', 'createDispatch')->name('dispatches.create');
                Route::post('/dispatch-records/store', 'storeDispatch')->name('dispatches.store');
                Route::get('/arrival-records/create', 'createArrival')->name('arrivals.create');
                Route::post('/arrival-records/store', 'storeArrival')->name('arrivals.store');
            });

            Route::controller(EquipmentController::class)->prefix('assets')->name('assets.')->group(function () {
                Route::get('/', 'index')->name('index');
                Route::get('/create', 'create')->name('create');
                Route::post('/store', 'store')->name('store');
                Route::get('/assignments/create', 'createAssignment')->name('assignments.create');
                Route::post('/assignments/store/{equipment?}', 'storeAssignment')->name('assignments.store');
                Route::get('/{equipment}/show', 'show')->name('show');
                Route::get('/{equipment}/edit', 'edit')->name('edit');
                Route::put('/{equipment}/update', 'update')->name('update');
                Route::patch('/{equipment}/archive', 'archiveToggle')->name('archive');
            });

            Route::controller(EquipmentController::class)->prefix('assignments')->name('assignments.')->group(function () {
                Route::get('/', 'assignmentsIndex')->name('index');
            });

            Route::controller(EquipmentMeterReadingController::class)->prefix('meter-readings')->name('meter-readings.')->group(function () {
                Route::get('/', 'index')->name('index');
                Route::get('/create', 'create')->name('create');
                Route::post('/store', 'store')->name('store');
            });

            Route::controller(EquipmentStatusHistoryController::class)->prefix('status-history')->name('status-history.')->group(function () {
                Route::get('/', 'index')->name('index');
                Route::get('/create', 'create')->name('create');
                Route::post('/store', 'store')->name('store');
            });

            Route::controller(EquipmentMovementController::class)->prefix('assets/{equipment}/movements')->name('movements.')->group(function () {
                Route::post('/store', 'store')->name('store');
                Route::get('/{movement}/show', 'show')->name('show');
                Route::patch('/{movement}/submit', 'submit')->name('submit');
                Route::patch('/{movement}/approve', 'approve')->name('approve');
                Route::patch('/{movement}/reject', 'reject')->name('reject');
                Route::patch('/{movement}/return', 'returnToRequester')->name('return');
                Route::patch('/{movement}/dispatch', 'dispatch')->name('dispatch');
                Route::patch('/{movement}/receive', 'receive')->name('receive');
                Route::patch('/{movement}/cancel', 'cancel')->name('cancel');
                Route::get('/{movement}/print', 'print')->name('print');
            });

            Route::controller(EquipmentMaintenancePlanController::class)->prefix('maintenance-plans')->name('maintenance-plans.')->group(function () {
                Route::get('/', 'index')->name('index');
                Route::get('/create', 'create')->name('create');
                Route::post('/store', 'store')->name('store');
                Route::put('/{plan}/update', 'update')->name('update');
            });

            Route::controller(EquipmentMaintenanceRecordController::class)->prefix('maintenance')->name('maintenance.')->group(function () {
                Route::get('/', 'index')->name('index');
                Route::get('/create', 'create')->name('create');
                Route::post('/store', 'store')->name('store');
                Route::get('/{maintenanceRecord}/show', 'show')->name('show');
                Route::get('/{maintenanceRecord}/edit', 'edit')->name('edit');
                Route::put('/{maintenanceRecord}/update', 'update')->name('update');
                Route::patch('/{maintenanceRecord}/submit', 'submit')->name('submit');
                Route::patch('/{maintenanceRecord}/start', 'start')->name('start');
                Route::patch('/{maintenanceRecord}/complete', 'complete')->name('complete');
                Route::patch('/{maintenanceRecord}/cancel', 'cancel')->name('cancel');
                Route::get('/{maintenanceRecord}/print', 'print')->name('print');
            });

            Route::prefix('reports')->name('reports.')->group(function () {
                Route::controller(EquipmentStatusReportController::class)->prefix('status')->name('status.')->group(function () {
                    Route::get('/', 'index')->name('index');
                    Route::get('/print', 'print')->name('print');
                });

                Route::controller(EquipmentUtilizationReportController::class)->prefix('utilization')->name('utilization.')->group(function () {
                    Route::get('/', 'index')->name('index');
                    Route::get('/print', 'print')->name('print');
                });

                Route::controller(EquipmentLocationReportController::class)->prefix('location')->name('location.')->group(function () {
                    Route::get('/', 'index')->name('index');
                    Route::get('/print', 'print')->name('print');
                });

                Route::controller(EquipmentMovementReportController::class)->prefix('movement')->name('movement.')->group(function () {
                    Route::get('/', 'index')->name('index');
                    Route::get('/print', 'print')->name('print');
                });

                Route::controller(EquipmentCostReportController::class)->prefix('cost')->name('cost.')->group(function () {
                    Route::get('/', 'index')->name('index');
                    Route::get('/print', 'print')->name('print');
                });

                Route::controller(EquipmentSiteDistributionReportController::class)->prefix('distribution')->name('distribution.')->group(function () {
                    Route::get('/', 'index')->name('index');
                    Route::get('/print', 'print')->name('print');
                });

                Route::controller(EquipmentLifecycleReportController::class)->prefix('lifecycle')->name('lifecycle.')->group(function () {
                    Route::get('/', 'index')->name('index');
                    Route::get('/print', 'print')->name('print');
                });
            });
        });

        Route::controller(AttachmentController::class)->prefix('equipment')->name('equipment.attachments.')->group(function () {
            Route::post('/{equipment}/attachments/store', 'storeForEquipment')->name('store');
            Route::delete('/{equipment}/attachments/{attachment}', 'destroyForEquipment')->name('destroy');
            Route::post('/{equipment}/movements/{equipmentMovement}/attachments/store', 'storeForEquipmentMovement')->name('movements.store');
            Route::delete('/{equipment}/movements/{equipmentMovement}/attachments/{attachment}', 'destroyForEquipmentMovement')->name('movements.destroy');
            Route::post('/maintenance/{maintenanceRecord}/attachments/store', 'storeForEquipmentMaintenance')->name('maintenance.store');
            Route::delete('/maintenance/{maintenanceRecord}/attachments/{attachment}', 'destroyForEquipmentMaintenance')->name('maintenance.destroy');
        });

        Route::prefix('maintenance')->name('maintenance.')->group(function () {
            Route::prefix('reports')->name('reports.')->group(function () {
                Route::controller(MaintenanceSummaryReportController::class)->prefix('summary')->name('summary.')->group(function () {
                    Route::get('/', 'index')->name('index');
                    Route::get('/print', 'print')->name('print');
                });

                Route::controller(MaintenanceCostReportController::class)->prefix('cost')->name('cost.')->group(function () {
                    Route::get('/', 'index')->name('index');
                    Route::get('/print', 'print')->name('print');
                });

                Route::controller(MaintenanceServiceHistoryReportController::class)->prefix('service-history')->name('service-history.')->group(function () {
                    Route::get('/', 'index')->name('index');
                    Route::get('/print', 'print')->name('print');
                });

                Route::controller(MaintenanceDowntimeReportController::class)->prefix('downtime')->name('downtime.')->group(function () {
                    Route::get('/', 'index')->name('index');
                    Route::get('/print', 'print')->name('print');
                });

                Route::controller(MaintenanceUpcomingReportController::class)->prefix('upcoming')->name('upcoming.')->group(function () {
                    Route::get('/', 'index')->name('index');
                    Route::get('/print', 'print')->name('print');
                });

                Route::controller(MaintenanceSiteReportController::class)->prefix('site')->name('site.')->group(function () {
                    Route::get('/', 'index')->name('index');
                    Route::get('/print', 'print')->name('print');
                });
            });
        });

        /**
         * Language routes list
         */
        Route::controller(LanguageController::class)->prefix('language')->name('language.')->group(function () {
            Route::get('/', 'index')->name('index');
            Route::get('/create', 'create')->name('create');
            Route::post('/store', 'store')->name('store');
            Route::get('/{language}/edit', 'edit')->name('edit');
            Route::put('/{language}/update', 'update')->name('update');
            Route::delete('/{language}/delete', 'delete')->name('delete');
            Route::post('/{language}/export', 'export')->name('export');
            Route::post('/{language}/import', 'import')->name('import');
            Route::get('/{language}/set-default', 'setDefault')->name('setDefault');
        });

        /**
         * Route list for role management
         */
        Route::controller(RoleController::class)->prefix('roles')->name('roles.')->group(function () {
            Route::get('/', 'index')->name('index');
            Route::get('/create', 'create')->name('create');
            Route::post('/store', 'store')->name('store');
            Route::get('/{id}/edit', 'edit')->name('edit');
            Route::put('/{id}/update', 'update')->name('update');
            Route::delete('/{id}/destroy', 'destroy')->name('destroy');
            Route::get('/{id}/permissions', 'getPermissions')->name('permissions');
        });

        // admin employee
        // Route::controller(AdminEmployeeController::class)->prefix('admin-employee')->name('admin-employee.')->group(function () {
        //     Route::get('/', 'index')->name('index');
        //     Route::get('/create', 'create')->name('create');
        //     Route::post('/store', 'store')->name('store');
        //     Route::get('/{employee}/edit', 'edit')->name('edit');
        //     Route::post('/{employee}/update', 'update')->name('update');
        //     Route::delete('/{employee}', 'destroy')->name('destroy');
        // });

        /**
         * Route list user management
         */
        Route::controller(UserController::class)->prefix('users')->name('users.')->group(function () {
            Route::get('/', 'index')->name('index');
            Route::get('/create', 'create')->name('create');
            Route::post('/store', 'store')->name('store');
            Route::get('/{user}/edit', 'edit')->name('edit');
            Route::put('/{user}/update', 'update')->name('update');
            Route::get('/{user}/toggle', 'statusToggle')->name('toggle');
            Route::delete('/{user}/destroy', 'destroy')->name('destroy');
        });

        Route::controller(CompanyProfileController::class)->prefix('company-profile')->name('company-profile.')->group(function () {
            Route::get('/', 'index')->name('index');
            Route::post('/update', 'update')->name('update');
        });

        Route::controller(ActivityLogController::class)->prefix('activity-logs')->name('activity-logs.')->group(function () {
            Route::get('/', 'index')->name('index');
            Route::get('/{activity}', 'show')->name('show');
        });

        /**
         * Route list for System Log
         */
        Route::controller(SystemLogController::class)->prefix('system-log')->name('system-log.')->group(function () {
            Route::get('/', 'index')->name('index');
            Route::get('/{id}/show', 'show')->name('show');
            Route::delete('/{id}/destroy', 'destroy')->name('destroy');
        });

        /**
         * Subcontractor management (master + contracts)
         */
        Route::prefix('subcontractors')->name('subcontractors.')->group(function () {
            Route::controller(SubcontractorController::class)->prefix('subcontractors')->name('subcontractors.')->group(function () {
                Route::get('/', 'index')->name('index');
                Route::get('/create', 'create')->name('create');
                Route::post('/store', 'store')->name('store');
                Route::get('/{subcontractor}/show', 'show')->name('show');
                Route::get('/{subcontractor}/edit', 'edit')->name('edit');
                Route::put('/{subcontractor}/update', 'update')->name('update');
            });

            Route::controller(SubcontractorContractController::class)->prefix('contracts')->name('contracts.')->group(function () {
                Route::get('/', 'index')->name('index');
                Route::get('/create', 'create')->name('create');
                Route::post('/store', 'store')->name('store');
                Route::get('/{contract}/show', 'show')->name('show');
                Route::get('/{contract}/edit', 'edit')->name('edit');
                Route::put('/{contract}/update', 'update')->name('update');
            });

            Route::controller(PaymentCertificateController::class)->prefix('certificates')->name('certificates.')->group(function () {
                Route::get('/', 'index')->name('index');
                Route::get('/export', 'export')->name('export');
                Route::get('/create', 'create')->name('create');
                Route::post('/store', 'store')->name('store');
                Route::get('/{certificate}/show', 'show')->name('show');
                Route::get('/{certificate}/edit', 'edit')->name('edit');
                Route::put('/{certificate}/update', 'update')->name('update');
                Route::patch('/{certificate}/submit', 'submit')->name('submit');
                Route::patch('/{certificate}/approve', 'approve')->name('approve');
                Route::patch('/{certificate}/reject', 'reject')->name('reject');
                Route::patch('/{certificate}/pay', 'pay')->name('pay');
                Route::get('/{certificate}/print', 'print')->name('print');
                Route::get('/{certificate}/tax-receipt', 'printReceipt')->name('print-receipt');
            });

            Route::controller(SubcontractorStatementController::class)->prefix('statements')->name('statements.')->group(function () {
                Route::get('/', 'index')->name('index');
                Route::get('/{contract}/show', 'show')->name('show');
            });
        });

        /**
         * Casual labour management
         */
        Route::prefix('labour')->name('labour.')->group(function () {
            Route::controller(LabourController::class)->prefix('labourers')->name('labourers.')->group(function () {
                Route::get('/', 'index')->name('index');
                Route::get('/create', 'create')->name('create');
                Route::post('/store', 'store')->name('store');
                Route::get('/{labourer}/show', 'show')->name('show');
                Route::get('/{labourer}/edit', 'edit')->name('edit');
                Route::put('/{labourer}/update', 'update')->name('update');
            });

            Route::controller(LabourAttendanceController::class)->prefix('attendances')->name('attendances.')->group(function () {
                Route::get('/', 'index')->name('index');
                Route::get('/create', 'create')->name('create');
                Route::post('/store', 'store')->name('store');
            });

            Route::controller(LabourWeeklyPayrollController::class)->prefix('payrolls')->name('payrolls.')->group(function () {
                Route::get('/', 'index')->name('index');
                Route::get('/create', 'create')->name('create');
                Route::post('/store', 'store')->name('store');
                Route::get('/{payroll}/show', 'show')->name('show');
                Route::patch('/{payroll}/finalize', 'finalize')->name('finalize');
                Route::get('/{payroll}/export', 'export')->name('export');
            });
        });

        // Marketing campaign
        Route::controller(GeneralSettingController::class)->prefix('general-setting')->name('general-setting.')->group(function () {
            Route::get('/', 'index')->name('index');
            Route::post('/update', 'update')->name('update');
        });
    });
});
