<?php

use App\Http\Controllers\NetProfitController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\OrderReportController;
use App\Http\Controllers\OtherIncomeController;
use App\Http\Controllers\OurAdController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\VideoEditorController;
use App\Http\Controllers\VideoEditorLedgerController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    if (auth()->check()) {
        if (auth()->user()?->role?->slug === 'client') {
            return redirect()->route('portal.dashboard');
        }
        return redirect()->route('dashboard');
    }
    return redirect()->route('login');
});

// Localization switch route (en / bn)
Route::get('/locale/{lang}', [\App\Http\Controllers\LocaleController::class, 'switch'])->name('locale.switch');

Route::middleware(['auth', 'verified', 'staff'])->group(function () {
    Route::get('/dashboard', [\App\Http\Controllers\DashboardController::class, 'index'])
        ->middleware('permission:dashboard.view')
        ->name('dashboard');

    // ==========================================
    // System Administration Routes (Permission Controlled)
    // ==========================================
    Route::middleware('permission:roles.manage')->group(function () {
        Route::get('/roles', [\App\Http\Controllers\RoleController::class, 'index'])->name('roles.index');
        Route::put('/roles/{role}', [\App\Http\Controllers\RoleController::class, 'update'])->name('roles.update');
    });

    Route::middleware('permission:users.manage')->group(function () {
        Route::get('/users', [\App\Http\Controllers\UserController::class, 'index'])->name('users.index');
        Route::post('/users', [\App\Http\Controllers\UserController::class, 'store'])->name('users.store');
        Route::put('/users/{user}', [\App\Http\Controllers\UserController::class, 'update'])->name('users.update');
    });

    Route::middleware('permission:settings.manage')->group(function () {
        Route::get('/settings', [\App\Http\Controllers\SettingController::class, 'index'])->name('settings.index');
        Route::post('/settings', [\App\Http\Controllers\SettingController::class, 'update'])->name('settings.update');
    });

    // Phase 8: Automation, APIs & Webhooks (SRS Section 39, 40)
    Route::middleware('permission:automation.manage')->group(function () {
        Route::get('/automation', [\App\Http\Controllers\AutomationController::class, 'index'])->name('automation.index');
        Route::post('/automation/tokens', [\App\Http\Controllers\AutomationController::class, 'storeToken'])->name('automation.tokens.store');
        Route::patch('/automation/tokens/{token}/toggle', [\App\Http\Controllers\AutomationController::class, 'toggleToken'])->name('automation.tokens.toggle');
        Route::delete('/automation/tokens/{token}', [\App\Http\Controllers\AutomationController::class, 'destroyToken'])->name('automation.tokens.destroy');
        Route::post('/automation/run-reminders', [\App\Http\Controllers\AutomationController::class, 'runReminders'])->name('automation.reminders.run');
        Route::post('/automation/test-whatsapp', [\App\Http\Controllers\AutomationController::class, 'testWhatsApp'])->name('automation.whatsapp.test');
    });

    // Phase 9: Database & File Backups (SRS Section 53)
    Route::middleware('permission:backups.manage')->group(function () {
        Route::get('/backups', [\App\Http\Controllers\BackupController::class, 'index'])->name('backups.index');
        Route::post('/backups/create', [\App\Http\Controllers\BackupController::class, 'create'])->name('backups.create');
        Route::get('/backups/download/{filename}', [\App\Http\Controllers\BackupController::class, 'download'])->name('backups.download');
        Route::delete('/backups/{filename}', [\App\Http\Controllers\BackupController::class, 'destroy'])->name('backups.destroy');
    });

    // ==========================================
    // Phase 2: CRM, Leads, Quotations & Customers
    // ==========================================
    Route::get('/leads/pipeline', [\App\Http\Controllers\LeadController::class, 'pipeline'])
        ->middleware('permission:leads.view,leads.create,leads.edit')
        ->name('leads.pipeline');
    Route::post('/leads/check-duplicate', [\App\Http\Controllers\LeadController::class, 'checkDuplicate'])
        ->middleware('permission:leads.create,leads.edit')
        ->name('leads.check-duplicate');
    Route::post('/leads/{lead}/convert', [\App\Http\Controllers\LeadController::class, 'convert'])
        ->middleware('permission:leads.convert,orders.create')
        ->name('leads.convert');
    Route::patch('/leads/{lead}/status', [\App\Http\Controllers\LeadController::class, 'updateStatus'])
        ->middleware('permission:leads.edit')
        ->name('leads.update-status');

    Route::resource('leads', \App\Http\Controllers\LeadController::class)
        ->only(['create', 'store'])
        ->middleware('permission:leads.create');
    Route::resource('leads', \App\Http\Controllers\LeadController::class)
        ->only(['edit', 'update'])
        ->middleware('permission:leads.edit');
    Route::resource('leads', \App\Http\Controllers\LeadController::class)
        ->only(['destroy'])
        ->middleware('permission:leads.delete');
    Route::resource('leads', \App\Http\Controllers\LeadController::class)
        ->only(['index', 'show'])
        ->middleware('permission:leads.view,leads.create,leads.edit');

    // Lead Follow-ups & Timeline
    Route::post('/leads/{lead}/follow-ups', [\App\Http\Controllers\LeadFollowUpController::class, 'store'])
        ->middleware('permission:leads.edit,leads.create')
        ->name('leads.follow-ups.store');
    Route::patch('/follow-ups/{followUp}/complete', [\App\Http\Controllers\LeadFollowUpController::class, 'complete'])
        ->middleware('permission:leads.edit,leads.create')
        ->name('follow-ups.complete');
    Route::delete('/follow-ups/{followUp}', [\App\Http\Controllers\LeadFollowUpController::class, 'destroy'])
        ->middleware('permission:leads.edit,leads.delete')
        ->name('follow-ups.destroy');

    // Quotations
    Route::patch('/quotations/{quotation}/status', [\App\Http\Controllers\QuotationController::class, 'updateStatus'])
        ->middleware('permission:quotations.manage')
        ->name('quotations.update-status');
    Route::resource('quotations', \App\Http\Controllers\QuotationController::class)
        ->only(['create', 'store'])
        ->middleware('permission:quotations.create,quotations.manage');
    Route::resource('quotations', \App\Http\Controllers\QuotationController::class)
        ->only(['edit', 'update', 'destroy'])
        ->middleware('permission:quotations.manage');
    Route::resource('quotations', \App\Http\Controllers\QuotationController::class)
        ->only(['index', 'show'])
        ->middleware('permission:quotations.create,quotations.manage');

    // Customers (Customer 360°)
    Route::middleware('permission:customers.manage')->group(function () {
        Route::post('/customers/{customer}/portal-account', [\App\Http\Controllers\CustomerController::class, 'createPortalAccount'])->name('customers.portal-account');
        Route::post('/customers/{customer}/portal-reset-password', [\App\Http\Controllers\CustomerController::class, 'resetPortalPassword'])->name('customers.portal-reset-password');
        Route::patch('/customers/{customer}/portal-toggle', [\App\Http\Controllers\CustomerController::class, 'togglePortalAccess'])->name('customers.portal-toggle');
        Route::resource('customers', \App\Http\Controllers\CustomerController::class)->only(['create', 'store', 'edit', 'update', 'destroy']);
    });
    Route::resource('customers', \App\Http\Controllers\CustomerController::class)
        ->only(['index', 'show'])
        ->middleware('permission:customers.view,customers.manage');

    // ==========================================
    // Phase 3: Orders, Projects & Task Management
    // ==========================================
    Route::get('/orders/search-clients', [OrderController::class, 'searchClients'])
        ->middleware('permission:orders.view,orders.create,orders.edit')
        ->name('orders.search-clients');
    Route::post('/orders/{order}/initialize-project', [OrderController::class, 'initializeProject'])
        ->middleware('permission:orders.edit,projects.manage')
        ->name('orders.initialize-project');
    Route::post('/orders/{order}/payments', [OrderController::class, 'addPayment'])
        ->middleware('permission:payments.record,orders.edit')
        ->name('orders.add-payment');
    Route::patch('/orders/{order}/status', [OrderController::class, 'updateStatus'])
        ->middleware('permission:orders.status,orders.edit')
        ->name('orders.update-status');
    Route::post('/orders/{order}/refund', [OrderController::class, 'recordRefund'])
        ->middleware('permission:orders.refund')
        ->name('orders.refund');
    Route::post('/orders/update-lead-temperature', [OrderController::class, 'updateLeadTemperature'])
        ->middleware('permission:orders.edit,orders.view')
        ->name('orders.update-lead-temperature');

    Route::resource('orders', OrderController::class)
        ->only(['create', 'store'])
        ->middleware('permission:orders.create');
    Route::resource('orders', OrderController::class)
        ->only(['edit', 'update'])
        ->middleware('permission:orders.edit');
    Route::resource('orders', OrderController::class)
        ->only(['destroy'])
        ->middleware('permission:orders.delete');
    Route::resource('orders', OrderController::class)
        ->only(['index', 'show'])
        ->middleware('permission:orders.view,orders.create,orders.edit');

    // Service / Order Matrix Report
    Route::get('/reports/order-report', [OrderReportController::class, 'index'])
        ->middleware('permission:orders.report')
        ->name('reports.order-report');

    // Ads Campaign Reports & Daily Tracking
    Route::post('/ads-reports/{adsReport}/toggle-check', [\App\Http\Controllers\AdsCampaignReportController::class, 'toggleCheck'])
        ->middleware('permission:ads_reports.manage')
        ->name('ads-reports.toggle-check');
    Route::resource('ads-reports', \App\Http\Controllers\AdsCampaignReportController::class)
        ->parameters(['ads-reports' => 'adsReport'])
        ->only(['create', 'store', 'edit', 'update', 'destroy'])
        ->middleware('permission:ads_reports.manage');
    Route::resource('ads-reports', \App\Http\Controllers\AdsCampaignReportController::class)
        ->parameters(['ads-reports' => 'adsReport'])
        ->only(['index', 'show'])
        ->middleware('permission:ads_reports.view,ads_reports.manage');

    // Our Ads Report
    Route::resource('our-ads', OurAdController::class)
        ->only(['create', 'store', 'edit', 'update', 'destroy'])
        ->middleware('permission:our_ads.manage');
    Route::resource('our-ads', OurAdController::class)
        ->only(['index', 'show'])
        ->middleware('permission:our_ads.view,our_ads.manage');

    // Projects
    Route::patch('/projects/{project}/status', [\App\Http\Controllers\ProjectController::class, 'updateStatus'])
        ->middleware('permission:projects.manage')
        ->name('projects.update-status');
    Route::resource('projects', \App\Http\Controllers\ProjectController::class)
        ->only(['create', 'store', 'edit', 'update', 'destroy'])
        ->middleware('permission:projects.manage');
    Route::resource('projects', \App\Http\Controllers\ProjectController::class)
        ->only(['index', 'show'])
        ->middleware('permission:projects.view,projects.manage');

    // Tasks & QA Workflow
    Route::get('/tasks/kanban', [\App\Http\Controllers\TaskController::class, 'kanban'])
        ->middleware('permission:tasks.view,tasks.manage,tasks.qa')
        ->name('tasks.kanban');
    Route::post('/tasks/{task}/submit-work', [\App\Http\Controllers\TaskController::class, 'submitWork'])
        ->middleware('permission:tasks.view,tasks.manage,work_logs.create')
        ->name('tasks.submit-work');
    Route::post('/tasks/{task}/qa-review', [\App\Http\Controllers\TaskController::class, 'qaReview'])
        ->middleware('permission:tasks.qa')
        ->name('tasks.qa-review');
    Route::patch('/tasks/{task}/status', [\App\Http\Controllers\TaskController::class, 'updateStatus'])
        ->middleware('permission:tasks.manage,tasks.qa,tasks.view')
        ->name('tasks.update-status');
    Route::resource('tasks', \App\Http\Controllers\TaskController::class)
        ->only(['create', 'store', 'edit', 'update', 'destroy'])
        ->middleware('permission:tasks.manage');
    Route::resource('tasks', \App\Http\Controllers\TaskController::class)
        ->only(['index', 'show'])
        ->middleware('permission:tasks.view,tasks.manage,tasks.qa');

    // ==========================================
    // Phase 4: Team, Video Editor Billing & Payouts
    // ==========================================
    Route::post('/video-billings/calculate-ajax', [\App\Http\Controllers\VideoBillingController::class, 'calculateAjax'])
        ->middleware('permission:video_billing.view,video_billing.manage')
        ->name('video-billings.calculate-ajax');
    Route::patch('/video-billings/{videoBilling}/approve', [\App\Http\Controllers\VideoBillingController::class, 'approve'])
        ->middleware('permission:video_billing.manage')
        ->name('video-billings.approve');
    Route::resource('video-billings', \App\Http\Controllers\VideoBillingController::class)
        ->only(['create', 'store', 'edit', 'update', 'destroy'])
        ->middleware('permission:video_billing.manage,video_billing.view');
    Route::resource('video-billings', \App\Http\Controllers\VideoBillingController::class)
        ->only(['index', 'show'])
        ->middleware('permission:video_billing.view,video_billing.manage');

    // Employees (Team Management)
    Route::resource('employees', \App\Http\Controllers\EmployeeController::class)
        ->only(['create', 'store', 'edit', 'update', 'destroy'])
        ->middleware('permission:employees.manage');
    Route::resource('employees', \App\Http\Controllers\EmployeeController::class)
        ->only(['index', 'show'])
        ->middleware('permission:employees.view,employees.manage');

    // Video Editors Management & Ledgers (Static routes before wildcard {videoEditor})
    Route::get('/video-editors/ledgers', [VideoEditorLedgerController::class, 'index'])
        ->middleware('permission:video_editor_ledger.view,video_editor_ledger.payment')
        ->name('video-editors.ledgers.index');
    Route::get('/video-editors/{videoEditor}/ledger', [VideoEditorLedgerController::class, 'show'])
        ->middleware('permission:video_editor_ledger.view,video_editor_ledger.payment')
        ->name('video-editors.ledgers.show');
    Route::post('/video-editors/{videoEditor}/ledger-payment', [VideoEditorLedgerController::class, 'storePayment'])
        ->middleware('permission:video_editor_ledger.payment')
        ->name('video-editors.ledgers.payment');

    Route::middleware('permission:video_editors.manage')->group(function () {
        Route::get('/video-editors/create', [VideoEditorController::class, 'create'])->name('video-editors.create');
        Route::post('/video-editors', [VideoEditorController::class, 'store'])->name('video-editors.store');
        Route::get('/video-editors/{videoEditor}/edit', [VideoEditorController::class, 'edit'])->name('video-editors.edit');
        Route::put('/video-editors/{videoEditor}', [VideoEditorController::class, 'update'])->name('video-editors.update');
        Route::delete('/video-editors/{videoEditor}', [VideoEditorController::class, 'destroy'])->name('video-editors.destroy');
    });
    Route::middleware('permission:video_editors.view,video_editors.manage')->group(function () {
        Route::get('/video-editors', [VideoEditorController::class, 'index'])->name('video-editors.index');
        Route::get('/video-editors/{videoEditor}', [VideoEditorController::class, 'show'])->name('video-editors.show');
    });

    // Employee Daily Reports
    Route::post('/daily-reports/{dailyReport}/feedback', [\App\Http\Controllers\EmployeeDailyReportController::class, 'feedback'])
        ->middleware('permission:daily_reports.feedback')
        ->name('daily-reports.feedback');
    Route::resource('daily-reports', \App\Http\Controllers\EmployeeDailyReportController::class)
        ->parameters(['daily-reports' => 'dailyReport'])
        ->only(['create', 'store', 'edit', 'update', 'destroy'])
        ->middleware('permission:daily_reports.manage');
    Route::resource('daily-reports', \App\Http\Controllers\EmployeeDailyReportController::class)
        ->parameters(['daily-reports' => 'dailyReport'])
        ->only(['index', 'show'])
        ->middleware('permission:daily_reports.view,daily_reports.manage,daily_reports.feedback');

    // Worklogs
    Route::patch('/worklogs/{worklog}/approve', [\App\Http\Controllers\WorklogController::class, 'approve'])
        ->middleware('permission:work_logs.approve')
        ->name('worklogs.approve');
    Route::resource('worklogs', \App\Http\Controllers\WorklogController::class)
        ->only(['index', 'store', 'destroy'])
        ->middleware('permission:work_logs.create,work_logs.approve');

    // Payouts
    Route::middleware('permission:payouts.manage')->group(function () {
        Route::get('/payouts/pending-ajax/{employee}', [\App\Http\Controllers\EmployeePayoutController::class, 'getEmployeePendingAjax'])->name('payouts.pending-ajax');
        Route::resource('payouts', \App\Http\Controllers\EmployeePayoutController::class);
    });

    // ==========================================
    // Phase 5: Support & Ticketing System (Internal)
    // ==========================================
    Route::patch('/support-tickets/{supportTicket}/assign', [\App\Http\Controllers\SupportTicketController::class, 'assign'])
        ->middleware('permission:tickets.manage')
        ->name('support-tickets.assign');
    Route::patch('/support-tickets/{supportTicket}/status', [\App\Http\Controllers\SupportTicketController::class, 'updateStatus'])
        ->middleware('permission:tickets.manage,tickets.resolve')
        ->name('support-tickets.status');
    Route::post('/support-tickets/{supportTicket}/reply', [\App\Http\Controllers\SupportTicketController::class, 'reply'])
        ->middleware('permission:tickets.resolve,tickets.manage')
        ->name('support-tickets.reply');
    Route::resource('support-tickets', \App\Http\Controllers\SupportTicketController::class)
        ->only(['edit', 'update', 'destroy'])
        ->middleware('permission:tickets.manage');
    Route::resource('support-tickets', \App\Http\Controllers\SupportTicketController::class)
        ->only(['create', 'store', 'index', 'show'])
        ->middleware('permission:tickets.view,tickets.manage,tickets.resolve');

    // ==========================================
    // Phase 6: Accounts, Finance, Renewal & Expenses
    // ==========================================
    // Invoices
    Route::resource('invoices', \App\Http\Controllers\InvoiceController::class)
        ->only(['create', 'store', 'edit', 'update', 'destroy'])
        ->middleware('permission:invoices.manage');
    Route::resource('invoices', \App\Http\Controllers\InvoiceController::class)
        ->only(['index', 'show'])
        ->middleware('permission:invoices.view,invoices.manage');

    // Others Income
    Route::resource('other-incomes', OtherIncomeController::class)
        ->only(['create', 'store', 'edit', 'update', 'destroy'])
        ->middleware('permission:other_incomes.manage');
    Route::resource('other-incomes', OtherIncomeController::class)
        ->only(['index', 'show'])
        ->middleware('permission:other_incomes.view,other_incomes.manage');

    // Client Collections & Money Receipts
    Route::resource('client-payments', \App\Http\Controllers\ClientPaymentController::class)
        ->only(['create', 'store'])
        ->middleware('permission:payments.record');
    Route::resource('client-payments', \App\Http\Controllers\ClientPaymentController::class)
        ->only(['destroy'])
        ->middleware('permission:payments.delete');
    Route::resource('client-payments', \App\Http\Controllers\ClientPaymentController::class)
        ->only(['index', 'show'])
        ->middleware('permission:payments.view,payments.record');

    // Service Renewals & Recurring Alerts
    Route::middleware('permission:renewals.manage')->group(function () {
        Route::post('/renewals/{renewal}/renew', [\App\Http\Controllers\ServiceRenewalController::class, 'renew'])->name('renewals.renew');
        Route::resource('renewals', \App\Http\Controllers\ServiceRenewalController::class);
    });

    // Expenses
    Route::resource('expenses', \App\Http\Controllers\ExpenseController::class)
        ->only(['create', 'store', 'edit', 'update', 'destroy'])
        ->middleware('permission:expenses.manage');
    Route::resource('expenses', \App\Http\Controllers\ExpenseController::class)
        ->only(['index', 'show'])
        ->middleware('permission:expenses.view,expenses.manage');

    // Net Profit Report
    Route::get('/net-profit-report', [NetProfitController::class, 'index'])
        ->middleware('permission:net_profit.view')
        ->name('net-profit.index');

    // Financial Dashboard & Finance Reports
    Route::middleware('permission:reports.financial')->group(function () {
        Route::get('/finance', [\App\Http\Controllers\FinanceController::class, 'index'])->name('finance.index');
        Route::get('/reports/finance', [\App\Http\Controllers\ReportController::class, 'finance'])->name('reports.finance');
    });

    // ==========================================
    // Phase 7: Business Intelligence & Reports
    // ==========================================
    Route::get('/reports', [\App\Http\Controllers\ReportController::class, 'index'])
        ->middleware('permission:reports.view')
        ->name('reports.index');
    Route::get('/reports/sales', [\App\Http\Controllers\ReportController::class, 'sales'])
        ->middleware('permission:reports.sales,reports.view')
        ->name('reports.sales');
    Route::get('/reports/production', [\App\Http\Controllers\ReportController::class, 'production'])
        ->middleware('permission:reports.production,reports.view')
        ->name('reports.production');
    Route::get('/reports/support', [\App\Http\Controllers\ReportController::class, 'support'])
        ->middleware('permission:reports.support,reports.view')
        ->name('reports.support');
    Route::get('/reports/export/{type}', [\App\Http\Controllers\ReportController::class, 'export'])
        ->middleware('permission:reports.export,reports.view')
        ->name('reports.export');

    // ==========================================
    // Phase 8: Notifications
    // ==========================================
    Route::middleware('permission:notifications.view')->group(function () {
        Route::get('/notifications', [\App\Http\Controllers\AutomationController::class, 'notifications'])->name('notifications.index');
        Route::patch('/notifications/{notification}/read', [\App\Http\Controllers\AutomationController::class, 'markAsRead'])->name('notifications.read');
        Route::post('/notifications/read-all', [\App\Http\Controllers\AutomationController::class, 'markAllAsRead'])->name('notifications.read-all');
    });
});

// ==========================================
// Phase 5: Public Client Support Portal
// ==========================================
Route::get('/support', [\App\Http\Controllers\PublicSupportController::class, 'create'])->name('public-support.create');
Route::post('/support', [\App\Http\Controllers\PublicSupportController::class, 'store'])->name('public-support.store');
Route::get('/support/track/{ticket_no?}', [\App\Http\Controllers\PublicSupportController::class, 'track'])->name('public-support.track');
Route::post('/support/track/{ticket_no}/reply', [\App\Http\Controllers\PublicSupportController::class, 'reply'])->name('public-support.reply');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// ==========================================
// Client Self-Service Portal Routes
// ==========================================
Route::middleware(['auth'])->prefix('portal')->name('portal.')->group(function () {
    Route::get('/', [\App\Http\Controllers\PortalController::class, 'dashboard'])->name('dashboard');

    // Projects
    Route::get('/projects', [\App\Http\Controllers\PortalController::class, 'projects'])->name('projects.index');
    Route::get('/projects/{project}', [\App\Http\Controllers\PortalController::class, 'showProject'])->name('projects.show');

    // Invoices
    Route::get('/invoices', [\App\Http\Controllers\PortalController::class, 'invoices'])->name('invoices.index');
    Route::get('/invoices/{invoice}', [\App\Http\Controllers\PortalController::class, 'showInvoice'])->name('invoices.show');

    // Support Tickets
    Route::get('/tickets', [\App\Http\Controllers\PortalController::class, 'tickets'])->name('tickets.index');
    Route::get('/tickets/create', [\App\Http\Controllers\PortalController::class, 'createTicket'])->name('tickets.create');
    Route::post('/tickets', [\App\Http\Controllers\PortalController::class, 'storeTicket'])->name('tickets.store');
    Route::get('/tickets/{ticket}', [\App\Http\Controllers\PortalController::class, 'showTicket'])->name('tickets.show');
    Route::post('/tickets/{ticket}/reply', [\App\Http\Controllers\PortalController::class, 'replyTicket'])->name('tickets.reply');

    // Profile & Security
    Route::get('/profile', [\App\Http\Controllers\PortalController::class, 'profile'])->name('profile');
    Route::post('/profile', [\App\Http\Controllers\PortalController::class, 'updateProfile'])->name('profile.update');
});

require __DIR__ . '/auth.php';
