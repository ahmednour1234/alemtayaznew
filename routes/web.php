<?php

use App\Http\Controllers\Admin\GlobalSearchController;
use App\Http\Controllers\Admin\HousingAssignmentController;
use App\Http\Controllers\Admin\HousingVisitController;
use App\Http\Controllers\Admin\TripController;
use App\Http\Controllers\Admin\SponsorshipTransferController;
use App\Http\Controllers\Admin\CalendarController;
use App\Http\Controllers\ComplaintTrackingController;
use App\Http\Controllers\Admin\AirportController;
use App\Http\Controllers\Admin\AgentController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\BranchController;
use App\Http\Controllers\Admin\ClientController;
use App\Http\Controllers\Admin\ComplaintController;
use App\Http\Controllers\Admin\ComplaintReportsController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ExpenseController;
use App\Http\Controllers\Admin\ExpenseTypeController;
use App\Http\Controllers\Admin\HousingController;
use App\Http\Controllers\Admin\IncomeController;
use App\Http\Controllers\Admin\IncomeTypeController;
use App\Http\Controllers\Admin\NationalityController;
use App\Http\Controllers\Admin\NotificationController;
use App\Http\Controllers\Admin\Reports\BranchStatementController;
use App\Http\Controllers\Admin\Reports\ContractReportsController;
use App\Http\Controllers\Admin\Reports\HousingReportsController;
use App\Http\Controllers\Admin\Reports\IncomeStatementController;
use App\Http\Controllers\Admin\Reports\TypeBreakdownController;
use App\Http\Controllers\Admin\Settings\AdminController as SettingsAdminController;
use App\Http\Controllers\Admin\Settings\PermissionController;
use App\Http\Controllers\Admin\Settings\RoleController;
use App\Http\Controllers\Admin\TransferController;
use App\Http\Controllers\Admin\RecruitmentContractController;
use App\Http\Controllers\Admin\WorkerController;
use Illuminate\Support\Facades\Route;

// ── Public website ───────────────────────────────────────────────────────────
Route::controller(\App\Http\Controllers\PublicSite\PageController::class)->group(function () {
    Route::get('/',      'home')->name('site.home');
    Route::get('/about', 'about')->name('site.about');
    Route::get('/terms',   'terms')->name('site.terms');
    Route::get('/privacy', 'privacy')->name('site.privacy');
});

Route::controller(\App\Http\Controllers\PublicSite\CvController::class)->group(function () {
    Route::get('/cvs',      'index')->name('site.cvs');
    Route::get('/cvs/{id}', 'show')->whereNumber('id')->name('site.cvs.show');

    // ملف السيرة PDF للزائر — يُخدَم من الكنترولر لا من القرص العام،
    // فالسير الجديدة على قرص خاص ولا تُخدَم إلا وهي متاحة.
    Route::get('/cvs/{id}/pdf', 'pdf')->whereNumber('id')->name('site.cvs.pdf');
    // فيديو العاملة المرفوع — يُخدَم ما دامت متاحة فقط
    Route::get('/cvs/{id}/video', 'video')->whereNumber('id')->name('site.cvs.video');

    // رابط مختصر لكل جنسية: /nationality/et — أوضح للزائر ولمحرّكات البحث
    // من ‎/cvs?nationality_id=3‎. يُقيَّد بالحروف والأرقام فقط.
    Route::get('/nationality/{key}', 'byNationality')
        ->where('key', '[A-Za-z0-9]{1,10}')
        ->name('site.cvs.nationality');

    // نقل الكفالة: عاملات داخل المملكة — صفحة عامة ورابط لكل جنسية
    Route::get('/transfer', 'transfer')->name('site.transfer');
    Route::get('/transfer/{key}', 'transferByNationality')
        ->where('key', '[A-Za-z0-9]{1,10}')
        ->name('site.transfer.nationality');
});

Route::controller(\App\Http\Controllers\PublicSite\ContactController::class)->group(function () {
    Route::get('/contact',  'show')->name('site.contact');

    // الطلب في صفحة مستقلة: «تواصل معنا» للبيانات، و«اطلب الآن» للنموذج
    Route::get('/order',    'order')->name('site.order');
    Route::post('/contact', 'store')->name('site.contact.store');
    Route::post('/lead',    'quickLead')->name('site.lead.store');
});

// ── Language switch (ar / en / fil / si) ─────────────────────────────────────
Route::get('/locale/{locale}', [\App\Http\Controllers\LocaleController::class, 'switch'])->name('locale.switch');

// ── Public contract tracking ──────────────────────────────────────────────────
Route::get('/track', [RecruitmentContractController::class, 'publicTrack'])->name('contract.track');

// ── Public complaint tracking ──────────────────────────────────────────────────
Route::get('/complaint/track/{token}', [ComplaintTrackingController::class, 'show'])->name('complaint.track');

// ── Public worker CV/passport (sent via WhatsApp) ────────────────────────────
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('workers/{id}/cv',       [WorkerController::class, 'serveCV'])->name('workers.cv');
    Route::get('workers/{id}/passport', [WorkerController::class, 'servePassport'])->name('workers.passport');
});

// ── Admin Auth ────────────────────────────────────────────────────────────────
Route::prefix('admin')->name('admin.')->group(function () {

    Route::get('login',  [AuthController::class, 'showLogin'])->name('login');
    Route::post('login', [AuthController::class, 'login'])->name('login.post');

    // ── Protected ─────────────────────────────────────────────────────────────
    Route::middleware(['auth.admin', 'auto.permission', 'log.access'])->group(function () {

        Route::post('logout', [AuthController::class, 'logout'])->name('logout');

        // Global Search
        Route::get('search', [GlobalSearchController::class, 'search'])->name('search');

        // Dashboard
        Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');
        Route::post('dashboard/reject-all-pending',  [DashboardController::class, 'rejectAllPending'])->name('dashboard.reject-all-pending');
        Route::post('dashboard/approve-all-pending', [DashboardController::class, 'approveAllPending'])->name('dashboard.approve-all-pending');
        Route::get('dashboard/import-statement',          [DashboardController::class, 'importStatementPage'])->name('dashboard.import-statement');
        Route::get('dashboard/import-statement/template', [DashboardController::class, 'importStatementTemplate'])->name('dashboard.import-statement.template');
        Route::post('dashboard/import-statement',         [DashboardController::class, 'importStatement'])->name('dashboard.import-statement.store');
        Route::post('dashboard/import-flexible',          [DashboardController::class, 'importFlexible'])->name('dashboard.import-flexible.store');

        // Notifications
        Route::get('notifications',           [NotificationController::class, 'index'])->name('notifications.index');
        Route::post('notifications/read-all', [NotificationController::class, 'readAll'])->name('notifications.read-all');
        Route::get('notifications/{id}/read', [NotificationController::class, 'read'])->name('notifications.read');
        // Nationalities
        Route::post('nationalities/{id}/restore', [NationalityController::class, 'restore'])->name('nationalities.restore');
        Route::post('nationalities/{id}/toggle',  [NationalityController::class, 'toggleActive'])->name('nationalities.toggle');
        Route::resource('nationalities', NationalityController::class)->except('show');

        // Airports
        Route::post('airports/{id}/restore', [AirportController::class, 'restore'])->name('airports.restore');
        Route::post('airports/{id}/toggle',  [AirportController::class, 'toggleActive'])->name('airports.toggle');
        Route::resource('airports', AirportController::class)->except('show');

        // Branches
        Route::get('branches/trashed',         [BranchController::class, 'index'])->name('branches.trashed');
        Route::post('branches/{id}/restore',   [BranchController::class, 'restore'])->name('branches.restore');
        Route::post('branches/{id}/toggle',    [BranchController::class, 'toggleActive'])->name('branches.toggle');
        Route::resource('branches', BranchController::class);

        // Income Types
        Route::post('income-types/{id}/restore', [IncomeTypeController::class, 'restore'])->name('income-types.restore');
        Route::post('income-types/{id}/toggle',  [IncomeTypeController::class, 'toggleActive'])->name('income-types.toggle');
        Route::resource('income-types', IncomeTypeController::class);

        // Expense Types
        Route::post('expense-types/{id}/restore', [ExpenseTypeController::class, 'restore'])->name('expense-types.restore');
        Route::post('expense-types/{id}/toggle',  [ExpenseTypeController::class, 'toggleActive'])->name('expense-types.toggle');
        Route::resource('expense-types', ExpenseTypeController::class);

        // Housing (السكن)
        Route::post('housings/{id}/restore', [HousingController::class, 'restore'])->name('housings.restore');
        Route::post('housings/{id}/toggle',  [HousingController::class, 'toggleActive'])->name('housings.toggle');
        Route::resource('housings', HousingController::class)->except('show');

        // Complaints (الشكاوي)
        Route::get('complaints/reports', [ComplaintReportsController::class, 'index'])->name('complaints.reports');
        Route::post('complaints/{id}/restore', [ComplaintController::class, 'restore'])->name('complaints.restore');
        Route::delete('complaints/attachments/{attachmentId}', [ComplaintController::class, 'deleteAttachment'])->name('complaints.attachments.destroy');
        Route::resource('complaints', ComplaintController::class);

        // Incomes
        Route::get('incomes/export',          [IncomeController::class, 'export'])->name('incomes.export');
        Route::get('incomes/template',        [IncomeController::class, 'importTemplate'])->name('incomes.template');
        Route::post('incomes/import',         [IncomeController::class, 'import'])->name('incomes.import');
        Route::post('incomes/{id}/restore',   [IncomeController::class, 'restore'])->name('incomes.restore');
        Route::resource('incomes', IncomeController::class);

        // Expenses
        Route::get('expenses/export',                [ExpenseController::class, 'export'])->name('expenses.export');
        Route::get('expenses/template',              [ExpenseController::class, 'importTemplate'])->name('expenses.template');
        Route::post('expenses/import',               [ExpenseController::class, 'import'])->name('expenses.import');
        Route::get('expenses/recruitment-template',  [ExpenseController::class, 'recruitmentTemplate'])->name('expenses.recruitment-template');
        Route::post('expenses/recruitment-import',   [ExpenseController::class, 'recruitmentImport'])->name('expenses.recruitment-import');
        Route::get('expenses/{id}/print',     [ExpenseController::class, 'print'])->name('expenses.print');
        Route::post('expenses/{id}/approve',  [ExpenseController::class, 'approve'])->name('expenses.approve');
        Route::post('expenses/{id}/reject',   [ExpenseController::class, 'reject'])->name('expenses.reject');
        Route::post('expenses/{id}/restore',  [ExpenseController::class, 'restore'])->name('expenses.restore');
        Route::resource('expenses', ExpenseController::class);

        // Transfers
        Route::post('transfers/{id}/approve', [TransferController::class, 'approve'])->name('transfers.approve');
        Route::post('transfers/{id}/reject',  [TransferController::class, 'reject'])->name('transfers.reject');
        Route::post('transfers/{id}/restore', [TransferController::class, 'restore'])->name('transfers.restore');
        Route::resource('transfers', TransferController::class);

        // Reports
        Route::prefix('reports')->name('reports.')->group(function () {
            Route::get('branch-statement',        [BranchStatementController::class, 'index'])->name('branch-statement');
            Route::get('branch-statement/export', [BranchStatementController::class, 'export'])->name('branch-statement.export');
            Route::get('income-statement',        [IncomeStatementController::class, 'index'])->name('income-statement');
            Route::get('income-statement/export', [IncomeStatementController::class, 'export'])->name('income-statement.export');
            Route::get('type-breakdown',          [TypeBreakdownController::class, 'index'])->name('type-breakdown');
            Route::get('type-breakdown/details',  [TypeBreakdownController::class, 'details'])->name('type-breakdown.details');
            Route::get('type-breakdown/excel',    [TypeBreakdownController::class, 'exportExcel'])->name('type-breakdown.excel');
            Route::get('type-breakdown/pdf',      [TypeBreakdownController::class, 'exportPdf'])->name('type-breakdown.pdf');
            Route::get('contracts-received',      [ContractReportsController::class, 'received'])->name('contracts-received');
            Route::get('contracts-delayed',       [ContractReportsController::class, 'delayed'])->name('contracts-delayed');
            Route::get('contracts-stats',         [ContractReportsController::class, 'stats'])->name('contracts-stats');
            Route::get('housing-rentals',         [HousingReportsController::class, 'rentals'])->name('housing-rentals');
            Route::get('housing-settlements',     [HousingReportsController::class, 'settlements'])->name('housing-settlements');
        });

        // Security & Compliance logs (الأمن والتدقيق)
        Route::prefix('security')->name('security.')->group(function () {
            $sc = \App\Http\Controllers\Admin\Security\SecurityLogController::class;
            Route::get('incidents',              [$sc, 'incidents'])->name('incidents');
            Route::post('incidents/{id}/status', [$sc, 'updateIncidentStatus'])->name('incidents.status');
            Route::get('access-logs',            [$sc, 'accessLogs'])->name('access-logs');
            Route::get('failed-logins',          [$sc, 'failedLogins'])->name('failed-logins');
            Route::get('export-logs',            [$sc, 'exportLogs'])->name('export-logs');
            Route::get('permission-changes',     [$sc, 'permissionChanges'])->name('permission-changes');
        });

        // Settings
        Route::prefix('settings')->name('settings.')->group(function () {
            // Admins
            Route::post('admins/{id}/restore',  [SettingsAdminController::class, 'restore'])->name('admins.restore');
            Route::post('admins/{id}/toggle',   [SettingsAdminController::class, 'toggleActive'])->name('admins.toggle');
            Route::resource('admins', SettingsAdminController::class);

            // Roles
            Route::resource('roles', RoleController::class)->except('show');

            // Permissions (read-only view)
            Route::get('permissions', [PermissionController::class, 'index'])->name('permissions.index');

            // محتوى الموقع العام (بيانات التواصل والنصوص التعريفية)
            Route::get('site',  [\App\Http\Controllers\Admin\Settings\SiteSettingController::class, 'edit'])->name('site.edit');
            Route::put('site',  [\App\Http\Controllers\Admin\Settings\SiteSettingController::class, 'update'])->name('site.update');
        });

        // Clients
        Route::post('clients/quick-store',  [ClientController::class, 'quickStore'])->name('clients.quick-store');
        Route::post('clients/{id}/restore', [ClientController::class, 'restore'])->name('clients.restore');
        Route::resource('clients', ClientController::class);

        // Agents
        Route::post('agents/{id}/restore', [AgentController::class, 'restore'])->name('agents.restore');
        Route::resource('agents', AgentController::class);

        // Workers
        Route::get('workers/bulk',              [WorkerController::class, 'bulk'])->name('workers.bulk');
        Route::post('workers/bulk-store',       [WorkerController::class, 'bulkStore'])->name('workers.bulk-store');
        Route::post('workers/quick-store',      [WorkerController::class, 'quickStore'])->name('workers.quick-store');
        Route::post('workers/send-whatsapp',    [WorkerController::class, 'sendWhatsapp'])->name('workers.send-whatsapp');
        Route::delete('workers/bulk-destroy',   [WorkerController::class, 'bulkDestroy'])->name('workers.bulk-destroy');
        Route::get('workers/matching-ids',      [WorkerController::class, 'matchingIds'])->name('workers.matching-ids');
        Route::post('workers/{id}/restore',     [WorkerController::class, 'restore'])->name('workers.restore');
        Route::get('workers/{id}/assign',       [WorkerController::class, 'assign'])->name('workers.assign');
        Route::post('workers/{id}/assign',      [WorkerController::class, 'doAssign'])->name('workers.do-assign');
        Route::post('workers/{id}/unassign',    [WorkerController::class, 'unassign'])->name('workers.unassign');
        Route::post('workers/{id}/tamara',      [WorkerController::class, 'recordTamara'])->name('workers.tamara');

        Route::resource('workers', WorkerController::class);

        // ── بانرات الموقع الإعلانية ───────────────────────────────────────
        Route::post('banners/{id}/toggle', [\App\Http\Controllers\Admin\BannerController::class, 'toggle'])
            ->whereNumber('id')->name('banners.toggle');
        Route::resource('banners', \App\Http\Controllers\Admin\BannerController::class)->except('show');

        // Recruitment Contracts
        Route::post('contracts/{id}/update-status',  [RecruitmentContractController::class, 'updateStatus'])->name('contracts.update-status');
        Route::post('contracts/{id}/forward',        [RecruitmentContractController::class, 'forward'])->name('contracts.forward');
        Route::post('contracts/{id}/cancel-visa',    [RecruitmentContractController::class, 'cancelVisa'])->name('contracts.cancel-visa');
        Route::get('contracts/trashed',              [RecruitmentContractController::class, 'trashed'])->name('contracts.trashed');
        Route::post('contracts/{id}/restore',        [RecruitmentContractController::class, 'restore'])->name('contracts.restore');
        Route::delete('contracts/{id}/force-delete', [RecruitmentContractController::class, 'forceDelete'])->name('contracts.force-delete');
        Route::get('contracts/export',               [RecruitmentContractController::class, 'export'])->name('contracts.export');
        Route::get('contracts/template',             [RecruitmentContractController::class, 'template'])->name('contracts.template');
        Route::post('contracts/import',              [RecruitmentContractController::class, 'import'])->name('contracts.import');
        Route::get('contracts/status-template',      [RecruitmentContractController::class, 'statusTemplate'])->name('contracts.status-template');
        Route::post('contracts/status-import',       [RecruitmentContractController::class, 'statusImport'])->name('contracts.status-import');
        Route::post('contracts/bulk-delete',         [RecruitmentContractController::class, 'bulkDelete'])->name('contracts.bulk-delete');
        Route::get('contracts/{id}/print',           [RecruitmentContractController::class, 'printView'])->name('contracts.print');
        Route::resource('contracts', RecruitmentContractController::class);

        // Cities (distinct cities from branches)
        Route::get('cities', function () {
            $cities = \App\Models\Branch::whereNotNull('city')
                ->select('city', \Illuminate\Support\Facades\DB::raw('count(*) as branches_count'))
                ->groupBy('city')
                ->orderBy('city')
                ->get();
            return view('admin.cities.index', compact('cities'));
        })->name('cities.index');

        // Marketing
        Route::prefix('marketing')->name('marketing.')->group(function () {
            Route::post('campaigns/{campaign}/import-sheet', [\App\Http\Controllers\Admin\Marketing\CampaignController::class, 'importSheet'])->name('campaigns.import-sheet');
            Route::post('campaigns/{campaign}/reassign-unassigned', [\App\Http\Controllers\Admin\Marketing\CampaignController::class, 'reassignUnassigned'])->name('campaigns.reassign-unassigned');
            Route::resource('campaigns', \App\Http\Controllers\Admin\Marketing\CampaignController::class);

            Route::post('leads/{lead}/call',    [\App\Http\Controllers\Admin\Marketing\LeadController::class, 'logCall'])->name('leads.call');
            Route::post('leads/{lead}/convert', [\App\Http\Controllers\Admin\Marketing\LeadController::class, 'convert'])->name('leads.convert');
            Route::resource('leads', \App\Http\Controllers\Admin\Marketing\LeadController::class)->except(['create', 'edit']);

            // طلبات الموقع الإلكتروني — قائمة مستقلة غير مقيّدة بالمُسند إليه
            Route::get('website-leads', [\App\Http\Controllers\Admin\Marketing\WebsiteLeadController::class, 'index'])->name('website-leads.index');
            Route::post('website-leads/{lead}/assign', [\App\Http\Controllers\Admin\Marketing\WebsiteLeadController::class, 'assign'])->name('website-leads.assign');

            Route::get('reports', [\App\Http\Controllers\Admin\Marketing\ReportsController::class, 'index'])->name('reports');
            // تقارير السوشيال (Meta) + مزامنة يدوية
            Route::get('social',       [\App\Http\Controllers\Admin\Marketing\SocialReportController::class, 'index'])->name('social');
            Route::post('social/sync', [\App\Http\Controllers\Admin\Marketing\SocialReportController::class, 'sync'])->name('social.sync');
            Route::get('staff-performance', [\App\Http\Controllers\Admin\Marketing\StaffPerformanceController::class, 'index'])->name('staff-performance');

            // Leads board (branch-grouped dashboard + auto-assign)
            Route::get('leads-board', [\App\Http\Controllers\Admin\Marketing\LeadsBoardController::class, 'index'])->name('leads-board');
            Route::post('leads-board/{branch}/auto-assign', [\App\Http\Controllers\Admin\Marketing\LeadsBoardController::class, 'autoAssign'])->name('leads-board.auto-assign');
        });

        // Housing Assignments (تعيينات السكن)
        Route::get('housing-assignments',                     [HousingAssignmentController::class, 'index'])->name('housing-assignments.index');
        Route::get('housing-assignments/create',              [HousingAssignmentController::class, 'create'])->name('housing-assignments.create');
        Route::post('housing-assignments',                    [HousingAssignmentController::class, 'store'])->name('housing-assignments.store');
        Route::patch('housing-assignments/{id}/checkout',     [HousingAssignmentController::class, 'checkout'])->name('housing-assignments.checkout');
        Route::patch('housing-assignments/{id}',              [HousingAssignmentController::class, 'update'])->name('housing-assignments.update');
        Route::delete('housing-assignments/{id}',             [HousingAssignmentController::class, 'destroy'])->name('housing-assignments.destroy');
        Route::get('housing-visits/reports',                  [HousingVisitController::class, 'reports'])->name('housing-visits.reports');
        Route::resource('housing-visits', HousingVisitController::class);

        // Trips (الرحلات)
        Route::post('trips/{trip}/workers',                   [TripController::class, 'addWorker'])->name('trips.add-worker');
        Route::post('trips/{trip}/workers/bulk',              [TripController::class, 'addWorkersBulk'])->name('trips.add-workers-bulk');
        Route::delete('trips/{trip}/workers/{worker}',        [TripController::class, 'removeWorker'])->name('trips.remove-worker');
        Route::get('trips/{trip}/checklist',                  [TripController::class, 'showChecklist'])->name('trips.checklist');
        Route::post('trips/{trip}/checklist',                 [TripController::class, 'submitChecklist'])->name('trips.checklist.submit');
        Route::patch('trips/{trip}/complete',                 [TripController::class, 'complete'])->name('trips.complete');
        Route::get('trips/{trip}/print',                      [TripController::class, 'print'])->name('trips.print');
        Route::resource('trips', TripController::class);

        // Sponsorship Transfers (عقود نقل الكفالة)
        Route::get('sponsorship-transfers/reports',             [SponsorshipTransferController::class, 'reports'])->name('sponsorship-transfers.reports');
        Route::post('sponsorship-transfers/{id}/update-status', [SponsorshipTransferController::class, 'updateStatus'])->name('sponsorship-transfers.update-status');
        Route::get('sponsorship-transfers/{id}/print',          [SponsorshipTransferController::class, 'print'])->name('sponsorship-transfers.print');
        Route::resource('sponsorship-transfers', SponsorshipTransferController::class);

        // Calendar (التقويم)
        Route::get('calendar',        [CalendarController::class, 'index'])->name('calendar.index');
        Route::get('calendar/events', [CalendarController::class, 'events'])->name('calendar.events');

        // ── الموارد البشرية (HR) ──────────────────────────────────────────────
        Route::prefix('hr')->name('hr.')->group(function () {
            // الموظفين
            Route::resource('employees', \App\Http\Controllers\Admin\HR\EmployeeController::class)
                ->except('show');
            Route::get('employees/{employee}', [\App\Http\Controllers\Admin\HR\EmployeeController::class, 'show'])
                ->name('employees.show');

            // وثائق الشركة/الموظفين (خاصة)
            Route::get('documents/{document}/download', [\App\Http\Controllers\Admin\HR\EmployeeDocumentController::class, 'download'])
                ->name('documents.download');
            Route::resource('documents', \App\Http\Controllers\Admin\HR\EmployeeDocumentController::class)
                ->parameters(['documents' => 'document'])
                ->except('show');

            // الإجازات
            Route::post('leaves/{leave}/decide', [\App\Http\Controllers\Admin\HR\EmployeeLeaveController::class, 'decide'])
                ->name('leaves.decide');
            Route::resource('leaves', \App\Http\Controllers\Admin\HR\EmployeeLeaveController::class)
                ->parameters(['leaves' => 'leave'])
                ->except('show');

            // التأمين الطبي
            Route::resource('insurances', \App\Http\Controllers\Admin\HR\EmployeeMedicalInsuranceController::class)
                ->parameters(['insurances' => 'insurance'])
                ->except('show');
        });

    });
});

/*
|--------------------------------------------------------------------------
| Uploaded file delivery
|--------------------------------------------------------------------------
| Serves files from storage/app/public through PHP, the same way the worker
| CV/passport routes above already do in production.
|
| Deliberately NOT mounted at /storage: that path collides with the public/
| storage symlink, and when the link is missing or stale Apache answers 403
| before PHP ever runs. /file/... has no such collision.
*/
/*
|--------------------------------------------------------------------------
| لوحة إدارة السير الذاتية (CV Panel)
|--------------------------------------------------------------------------
| منظومة مستقلة عن لوحة الإدارة العامة: المنسّق يرفع سير الجنسيات المسندة
| إليه، وخدمة العملاء تحجز، والمديرون يشرفون ويُسندون الجنسيات.
| تستخدم حارس admin نفسه، والوصول محكوم بـ cv.panel لا بالصلاحيات العامة.
*/
// دخول اللوحة — خارج حماية auth.admin، وله شاشته الخاصة لا شاشة لوحة الإدارة
Route::prefix('cv-panel')->name('cv-panel.')->group(function () {
    Route::get('login',  [\App\Http\Controllers\CvPanel\AuthController::class, 'showLogin'])->name('login');
    Route::post('login', [\App\Http\Controllers\CvPanel\AuthController::class, 'login'])->name('login.post');
});

Route::prefix('cv-panel')->name('cv-panel.')
    ->middleware(['auth.admin', 'cv.panel', 'log.access'])
    ->group(function () {
        Route::post('logout', [\App\Http\Controllers\CvPanel\AuthController::class, 'logout'])->name('logout');

        // الإشعارات داخل اللوحة
        Route::get('notifications',           [\App\Http\Controllers\CvPanel\NotificationController::class, 'index'])->name('notifications.index');
        Route::post('notifications/read-all', [\App\Http\Controllers\CvPanel\NotificationController::class, 'readAll'])->name('notifications.read-all');
        Route::get('notifications/{id}/read', [\App\Http\Controllers\CvPanel\NotificationController::class, 'read'])->whereNumber('id')->name('notifications.read');
        Route::get('/', [\App\Http\Controllers\CvPanel\DashboardController::class, 'index'])->name('dashboard');

        // رفع السير دفعة واحدة
        Route::get('upload',  [\App\Http\Controllers\CvPanel\CvUploadController::class, 'create'])->name('upload');
        Route::post('upload', [\App\Http\Controllers\CvPanel\CvUploadController::class, 'store'])->name('upload.store');

        // مستخدمو اللوحة — للمديرين (يتحقّق الكنترولر)
        Route::get('users',              [\App\Http\Controllers\CvPanel\UserController::class, 'index'])->name('users.index');
        Route::post('users',             [\App\Http\Controllers\CvPanel\UserController::class, 'store'])->name('users.store');
        Route::put('users/{id}',         [\App\Http\Controllers\CvPanel\UserController::class, 'update'])->whereNumber('id')->name('users.update');
        Route::post('users/{id}/toggle', [\App\Http\Controllers\CvPanel\UserController::class, 'toggle'])->whereNumber('id')->name('users.toggle');

        // دليل الشرح — متاح لكل مستخدمي اللوحة
        Route::get('guide', [\App\Http\Controllers\CvPanel\GuideController::class, 'index'])->name('guide');

        // قائمة السير
        Route::get('cvs', [\App\Http\Controllers\CvPanel\CvController::class, 'index'])->name('cvs.index');
        Route::get('cvs/{id}/file', [\App\Http\Controllers\CvPanel\CvController::class, 'file'])
            ->whereNumber('id')->name('cvs.file');

        // متابعة المحجوز — للمنسّق على جنسياته
        // فيديو العاملة: رابط أو ملف
        Route::get('cvs/{id}/video',      [\App\Http\Controllers\CvPanel\VideoController::class, 'edit'])->whereNumber('id')->name('cvs.video');
        Route::post('cvs/{id}/video',     [\App\Http\Controllers\CvPanel\VideoController::class, 'update'])->whereNumber('id')->name('cvs.video.update');
        Route::post('cvs/{id}/video/chunk', [\App\Http\Controllers\CvPanel\VideoController::class, 'chunk'])->whereNumber('id')->name('cvs.video.chunk');
        Route::get('cvs/{id}/video/file', [\App\Http\Controllers\CvPanel\VideoController::class, 'file'])->whereNumber('id')->name('cvs.video.file');
        Route::get('cvs/reserved', [\App\Http\Controllers\CvPanel\CvController::class, 'reserved'])->name('cvs.reserved');
        Route::post('cvs/{id}/assigned', [\App\Http\Controllers\CvPanel\CvController::class, 'markAssigned'])
            ->whereNumber('id')->name('cvs.assigned');
        Route::post('cvs/{id}/republish', [\App\Http\Controllers\CvPanel\CvController::class, 'republish'])
            ->whereNumber('id')->name('cvs.republish');

        // حذف جماعي
        Route::delete('cvs', [\App\Http\Controllers\CvPanel\CvController::class, 'bulkDestroy'])->name('cvs.bulk-destroy');

        // حذف سيرة — للمنسّق على جنسياته فقط (يتحقّق الكنترولر)
        Route::delete('cvs/{id}', [\App\Http\Controllers\CvPanel\CvController::class, 'destroy'])
            ->whereNumber('id')->name('cvs.destroy');

        // الحجز — خدمة العملاء تحجز السيرة للعميل لمدة محدودة
        Route::get('clients/search', [\App\Http\Controllers\CvPanel\ReservationController::class, 'searchClients'])
            ->name('clients.search');
        Route::get('cvs/{id}/reserve',  [\App\Http\Controllers\CvPanel\ReservationController::class, 'create'])
            ->whereNumber('id')->name('reserve');
        Route::post('cvs/{id}/reserve', [\App\Http\Controllers\CvPanel\ReservationController::class, 'store'])
            ->whereNumber('id')->name('reserve.store');

        // إلغاء الحجز وسداد تمارا — منطقهما في WorkerService نفسه المستخدم
        // في لوحة الإدارة، فقاعدة «صاحب الحجز وحده» تُطبَّق في المكانين.
        Route::delete('cvs/{id}/reserve', [\App\Http\Controllers\CvPanel\ReservationController::class, 'destroy'])
            ->whereNumber('id')->name('reserve.destroy');
        Route::post('cvs/{id}/tamara',   [\App\Http\Controllers\CvPanel\ReservationController::class, 'tamara'])
            ->whereNumber('id')->name('tamara');

        // إسناد الجنسيات للمنسّقين — للمديرين فقط (يتحقّق الكنترولر)
        Route::get('coordinators',       [\App\Http\Controllers\CvPanel\CoordinatorController::class, 'index'])->name('coordinators.index');
        Route::put('coordinators/{id}',  [\App\Http\Controllers\CvPanel\CoordinatorController::class, 'update'])->name('coordinators.update');
    });

Route::get('file/{path}', function (string $path) {
    // Block traversal outside storage/app/public.
    if (str_contains($path, '..')) {
        abort(404);
    }

    $full = storage_path('app/public/'.$path);
    abort_if(! is_file($full), 404);

    return response()->file($full, [
        'Content-Type'        => mime_content_type($full) ?: 'application/octet-stream',
        'Content-Disposition' => 'inline; filename="'.basename($path).'"',
    ]);
})->where('path', '.*')->name('file.show');
