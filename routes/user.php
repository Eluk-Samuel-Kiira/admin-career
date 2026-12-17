<?php

use App\Http\Controllers\Admin\{ UserController, RoleController, PermissionController, DepartmentController };

// Permissions Routes
Route::middleware('auth')->prefix('admin')->group(function () {
    Route::get('/permissions', [PermissionController::class, 'permissions'])->name('admin.permissions');
    Route::get('/permissions/data', [PermissionController::class, 'getPermissions'])->name('admin.permissions.data');
    Route::post('/permissions', [PermissionController::class, 'storePermission'])->name('admin.permissions.store');
    Route::put('/permissions/{id}', [PermissionController::class, 'updatePermission'])->name('admin.permissions.update');
    Route::delete('/permissions/{id}', [PermissionController::class, 'deletePermission'])->name('admin.permissions.delete');
});


// Roles Routes
Route::middleware('auth')->prefix('admin')->group(function () {
    Route::get('/roles', [RoleController::class, 'index'])->name('admin.roles');
    Route::get('/roles/data', [RoleController::class, 'getRoles'])->name('admin.roles.data');
    Route::get('/roles/permissions/all', [RoleController::class, 'getPermissions'])->name('admin.roles.permissions');
    Route::get('/roles/{id}', [RoleController::class, 'getRole'])->name('admin.roles.get');
    Route::get('/roles/{id}/users', [RoleController::class, 'getRoleUsers'])->name('admin.roles.users');
    Route::post('/roles', [RoleController::class, 'storeRole'])->name('admin.roles.store');
    Route::put('/roles/{id}', [RoleController::class, 'updateRole'])->name('admin.roles.update');
    Route::delete('/roles/{id}', [RoleController::class, 'deleteRole'])->name('admin.roles.delete');
});



// Department Routes
Route::middleware('auth')->prefix('admin')->group(function () {
    Route::get('/departments', [DepartmentController::class, 'index'])->name('admin.departments');
    Route::get('/departments/data', [DepartmentController::class, 'getData'])->name('admin.departments.data');
    Route::get('/departments/all', [DepartmentController::class, 'getAll'])->name('admin.departments.all');
    Route::get('/departments/users', [DepartmentController::class, 'getUsers'])->name('admin.departments.users');
    Route::get('/departments/{id}', [DepartmentController::class, 'show'])->name('admin.departments.show');
    Route::post('/departments', [DepartmentController::class, 'store'])->name('admin.departments.store');
    Route::put('/departments/{id}', [DepartmentController::class, 'update'])->name('admin.departments.update');
    Route::delete('/departments/{id}', [DepartmentController::class, 'destroy'])->name('admin.departments.destroy');
    Route::post('/departments/{id}/toggle-status', [DepartmentController::class, 'toggleStatus'])->name('admin.departments.toggle-status');
});


// User Management Routes
Route::middleware('auth')->prefix('admin')->group(function () {
    Route::get('/users', [UserController::class, 'index'])->name('users.index');
    Route::get('/users/data', [UserController::class, 'getUsers'])->name('users.data');
    Route::get('/users/roles/all', [UserController::class, 'getRoles'])->name('users.roles');
    Route::get('/users/permissions/all', [UserController::class, 'getPermissions'])->name('users.permissions.all');
    Route::get('/users/departments', [UserController::class, 'getDepartments'])->name('users.departments');  // MOVED BEFORE {id}
    Route::get('/users/{id}/permissions', [UserController::class, 'getUserPermissions'])->name('users.permissions');
    Route::post('/users/{id}/assign-permission', [UserController::class, 'assignPermission'])->name('users.assign-permission');
    Route::post('/users/{id}/revoke-permission', [UserController::class, 'revokePermission'])->name('users.revoke-permission');
    Route::get('/users/{id}', [UserController::class, 'getUser'])->name('users.get');  // WILDCARD LAST
    Route::post('/users', [UserController::class, 'storeUser'])->name('users.store');
    Route::put('/users/{id}', [UserController::class, 'updateUser'])->name('users.update');
    Route::delete('/users/{id}', [UserController::class, 'deleteUser'])->name('users.delete');
    Route::patch('/users/{id}/toggle-status', [UserController::class, 'toggleUserStatus'])->name('users.toggle-status');
});

Route::prefix('admin')->middleware(['auth'])->group(function () {
    // Job Sharing
    Route::get('/job-sharing',           [\App\Http\Controllers\Job\JobSharingController::class, 'index'])->name('admin.job-sharing.index');
    Route::get('/job-sharing/data',      [\App\Http\Controllers\Job\JobSharingController::class, 'data'])->name('admin.job-sharing.data');
    Route::get('/job-sharing/batch/{n}', [\App\Http\Controllers\Job\JobSharingController::class, 'batch'])->name('admin.job-sharing.batch');
});

use App\Http\Controllers\JobSeeker\SeekerController;

Route::prefix('admin')->middleware(['auth'])->group(function () {

    // ── Listing & data ─────────────────────────────────────
    Route::get('/seekers',                    [SeekerController::class, 'index'])            ->name('admin.seekers.index');
    Route::get('/seekers/data',               [SeekerController::class, 'getData'])          ->name('admin.seekers.data');
    Route::get('/seekers/filters',            [SeekerController::class, 'getFilters'])       ->name('admin.seekers.filters');
    Route::get('/seekers/filters-by-country', [SeekerController::class, 'filtersByCountry']) ->name('admin.seekers.filters-by-country');

    // ── Drawer bodies ──────────────────────────────────────
    Route::get('/seekers/create-form',        [SeekerController::class, 'createForm'])       ->name('admin.seekers.create-form');
    Route::get('/seekers/{id}/edit-form',     [SeekerController::class, 'editForm'])         ->name('admin.seekers.edit-form');

    // ── File endpoints — MUST be above /seekers/{id} ───────
    Route::post  ('/seekers/{id}/cv',         [SeekerController::class, 'uploadCv'])         ->name('admin.seekers.cv.upload');
    Route::delete('/seekers/{id}/cv',         [SeekerController::class, 'deleteCv'])         ->name('admin.seekers.cv.delete');
    Route::post  ('/seekers/{id}/academic',   [SeekerController::class, 'uploadAcademic'])   ->name('admin.seekers.academic.upload');
    Route::delete('/seekers/{id}/academic',   [SeekerController::class, 'deleteAcademic'])   ->name('admin.seekers.academic.delete');
    Route::post  ('/seekers/{id}/re-extract', [SeekerController::class, 'reExtractCv'])      ->name('admin.seekers.re-extract');
    Route::get('/seekers/{id}/categories', [SeekerController::class, 'categoriesForSeeker'])
    ->name('admin.seekers.categories');

    // ── Persist (form only, no files) ──────────────────────
    Route::post('/seekers',                   [SeekerController::class, 'store'])            ->name('admin.seekers.store');
    Route::post('/seekers/{id}',              [SeekerController::class, 'update'])           ->name('admin.seekers.update');

    // ── Read-only views ────────────────────────────────────
    Route::get('/seekers/{id}/cv',            [SeekerController::class, 'viewCv'])           ->name('admin.seekers.cv');
    Route::get('/seekers/{id}/applications',  [SeekerController::class, 'applications'])     ->name('admin.seekers.applications');
    Route::get('/seekers/{id}',               [SeekerController::class, 'show'])             ->name('admin.seekers.show');
});



use App\Http\Controllers\Service\ServiceController;

Route::prefix('admin')->middleware(['auth'])->group(function () {

    // Services
    Route::get('/services', [ServiceController::class, 'index'])
        ->name('admin.services');
    Route::get('/services/data', [ServiceController::class, 'getData'])
        ->name('admin.services.data');
    Route::get('/services/{id}', [ServiceController::class, 'show'])
        ->name('admin.services.show');
    Route::post('/services', [ServiceController::class, 'store'])
        ->name('admin.services.store');
    Route::put('/services/{id}', [ServiceController::class, 'update'])
        ->name('admin.services.update');
    Route::delete('/services/{id}', [ServiceController::class, 'destroy'])
        ->name('admin.services.destroy');
    Route::post('/services/{id}/toggle-status', [ServiceController::class, 'toggleStatus'])
        ->name('admin.services.toggle-status');
});


use App\Http\Controllers\Service\ServicePriceController;

Route::prefix('admin')->middleware(['auth'])->group(function () {

    // Service Prices
    Route::get('/service-prices', [ServicePriceController::class, 'index'])
        ->name('admin.service-prices');
    Route::get('/service-prices/data', [ServicePriceController::class, 'getData'])
        ->name('admin.service-prices.data');
    Route::get('/service-prices/services', [ServicePriceController::class, 'getServices'])
        ->name('admin.service-prices.services');
    Route::get('/service-prices/countries', [ServicePriceController::class, 'getCountries'])
        ->name('admin.service-prices.countries');
    Route::get('/service-prices/currencies', [ServicePriceController::class, 'getCurrencies'])
        ->name('admin.service-prices.currencies');
    Route::get('/service-prices/{id}', [ServicePriceController::class, 'show'])
        ->name('admin.service-prices.show');
    Route::post('/service-prices', [ServicePriceController::class, 'store'])
        ->name('admin.service-prices.store');
    Route::put('/service-prices/{id}', [ServicePriceController::class, 'update'])
        ->name('admin.service-prices.update');
    Route::delete('/service-prices/{id}', [ServicePriceController::class, 'destroy'])
        ->name('admin.service-prices.destroy');
    Route::post('/service-prices/{id}/toggle-status', [ServicePriceController::class, 'toggleStatus'])
        ->name('admin.service-prices.toggle-status');
});



use App\Http\Controllers\Service\CvReviewRequestController;

Route::prefix('admin')->middleware(['auth'])->group(function () {

    // ═════════════════════════════════════════════════════════════
    // CV Review Requests
    // ═════════════════════════════════════════════════════════════

    // ── 1. Page ────────────────────────────────────────────────
    Route::get('/cv-review-requests', [CvReviewRequestController::class, 'index'])
        ->name('admin.cv-review-requests');

    // ── 2. Static endpoints (must come before {id}) ────────────
    Route::get('/cv-review-requests/data',         [CvReviewRequestController::class, 'getData'])
        ->name('admin.cv-review-requests.data');
    Route::get('/cv-review-requests/stats',        [CvReviewRequestController::class, 'stats'])
        ->name('admin.cv-review-requests.stats');
    Route::get('/cv-review-requests/filters',      [CvReviewRequestController::class, 'filters'])
        ->name('admin.cv-review-requests.filters');
    Route::get('/cv-review-requests/search-seekers', [CvReviewRequestController::class, 'searchSeekers']);
    Route::get('/cv-review-requests/cv-search',      [CvReviewRequestController::class, 'cvSearch']);
    Route::get('/cv-review-requests/search-jobs',    [CvReviewRequestController::class, 'searchJobs']);

    // ── 3. POST: create (no {id}) ──────────────────────────────
    Route::post('/cv-review-requests/create-for-user',
        [CvReviewRequestController::class, 'createForUser'])
        ->name('admin.cv-review-requests.create-for-user');

    Route::post('/cv-review-requests/{id}/generate-missing',
    [CvReviewRequestController::class, 'generateMissing'])
    ->name('admin.cv-review-requests.generate-missing');
    

    // ── 4. POST/DELETE: static action endpoints on {id} ───────
    //     (declared before the wildcard GET /{id})
    Route::post('/cv-review-requests/{id}/submit-answers',
        [CvReviewRequestController::class, 'submitAnswers'])
        ->name('admin.cv-review-requests.submit-answers');

    Route::get('/cv-review-requests/{id}/cover-letter',
        [CvReviewRequestController::class, 'coverLetterDownload'])
        ->name('admin.cv-review-requests.cover-letter');

    Route::get('/cv-review-requests/{id}/detail',
        [CvReviewRequestController::class, 'detail'])
        ->name('admin.cv-review-requests.detail');

    Route::post('/cv-review-requests/{id}/status',
        [CvReviewRequestController::class, 'updateStatus'])
        ->name('admin.cv-review-requests.status');

    Route::post('/cv-review-requests/{id}/confirm-payment',
        [CvReviewRequestController::class, 'confirmPayment'])
        ->name('admin.cv-review-requests.confirm-payment');

    Route::post('/cv-review-requests/{id}/upload-delivered',
        [CvReviewRequestController::class, 'uploadDelivered'])
        ->name('admin.cv-review-requests.upload-delivered');

    Route::post('/cv-review-requests/{id}/run-ai-review',
        [CvReviewRequestController::class, 'runAiReview'])
        ->name('admin.cv-review-requests.run-ai-review');

    Route::post('/cv-review-requests/{id}/save-edited-review',
        [CvReviewRequestController::class, 'saveEditedReview'])
        ->name('admin.cv-review-requests.save-edited-review');

    Route::post('/cv-review-requests/{id}/deliver',
        [CvReviewRequestController::class, 'deliver'])
        ->name('admin.cv-review-requests.deliver');

    // ── 5. Bare {id} routes (LAST — wildcard) ──────────────────

    Route::post('cv-review-requests/{id}/update-answers', [CvReviewRequestController::class, 'updateAnswers'])
    ->name('admin.cv-review.update-answers');

    Route::get('/cv-review-requests/{id}/rewrite/download', [CvReviewRequestController::class, 'downloadRewritePdf'])
        ->name('admin.cv-review.rewrite.download');

    Route::get('/cv-review-requests/{id}/cover-letter/download', [CvReviewRequestController::class, 'downloadCoverLetterPdf'])
        ->name('admin.cv-review.cover-letter.download');

    Route::post('/cv-review-requests/{id}/save-document', [CvReviewRequestController::class, 'saveDocument'])
        ->name('admin.cv-review-requests.save-document');

    Route::get('/cv-review-requests/{id}',      [CvReviewRequestController::class, 'show'])
        ->name('admin.cv-review-requests.show');
    Route::put('/cv-review-requests/{id}',      [CvReviewRequestController::class, 'update'])
        ->name('admin.cv-review-requests.update');
    Route::delete('/cv-review-requests/{id}',   [CvReviewRequestController::class, 'destroy'])
        ->name('admin.cv-review-requests.destroy');
});





use App\Http\Controllers\Employer\AdminComplianceController;

Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/compliance',               [AdminComplianceController::class, 'index'])->name('compliance.index');
    Route::get('/compliance/data',          [AdminComplianceController::class, 'data'])->name('compliance.data');
    Route::get('/compliance/stats',         [AdminComplianceController::class, 'stats'])->name('compliance.stats');   // ← before {id}
    Route::get('/compliance/{id}',          [AdminComplianceController::class, 'show'])->name('compliance.show');
    Route::post('/compliance/{id}/verify',  [AdminComplianceController::class, 'verify'])->name('compliance.verify');
    Route::post('/compliance/{id}/reject',  [AdminComplianceController::class, 'reject'])->name('compliance.reject');
});


use App\Http\Controllers\Service\JobSubmissionController;

Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    // ... existing

    Route::get('/job-submissions',               [JobSubmissionController::class, 'index'])->name('job-submissions.index');
    Route::get('/job-submissions/data',          [JobSubmissionController::class, 'data'])->name('job-submissions.data');
    Route::get('/job-submissions/stats',         [JobSubmissionController::class, 'stats'])->name('job-submissions.stats');
    Route::get('/job-submissions/{uuid}',        [JobSubmissionController::class, 'show'])->name('job-submissions.show');
    Route::post('/job-submissions/{uuid}/mark-paid', [JobSubmissionController::class, 'markPaid'])->name('job-submissions.mark-paid');
    Route::post('/job-submissions/{uuid}/mark-published', [JobSubmissionController::class, 'markPublished'])
    ->name('job-submissions.mark-published');
    Route::post('/job-submissions/{uuid}/reject',    [JobSubmissionController::class, 'reject'])->name('job-submissions.reject');
});


use App\Http\Controllers\Employer\HiringRunsAdminController;

Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {

    Route::get('/hiring-runs',               [HiringRunsAdminController::class, 'index'])->name('hiring-runs.index');
    Route::get('/hiring-runs/data',          [HiringRunsAdminController::class, 'data'])->name('hiring-runs.data');
    Route::get('/hiring-runs/stats',         [HiringRunsAdminController::class, 'stats'])->name('hiring-runs.stats');
    Route::get('/hiring-runs/{uuid}',        [HiringRunsAdminController::class, 'show'])->name('hiring-runs.show');
    Route::get('/hiring-runs/{uuid}/detail', [HiringRunsAdminController::class, 'detail'])->name('hiring-runs.detail');
    Route::get('/hiring-runs/{uuid}/export', [HiringRunsAdminController::class, 'export'])->name('hiring-runs.export');
});


use App\Http\Controllers\Admin\AlertDispatchController;
use App\Http\Controllers\Admin\CoverLetterController;

Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {

    Route::get('/alerts',            [AlertDispatchController::class, 'index'])->name('alerts.index');
    Route::post('/alerts/preview',   [AlertDispatchController::class, 'preview'])->name('alerts.preview');
    Route::post('/alerts/dispatch',  [AlertDispatchController::class, 'dispatch'])->name('alerts.dispatch');
    Route::get('/alerts/log',        [AlertDispatchController::class, 'log'])->name('alerts.log');
    Route::post('/alerts/bulk-delete', [AlertDispatchController::class, 'bulkDelete'])->name('alerts.bulk-delete');


    Route::get('/cover-letters',                 [CoverLetterController::class, 'index'])->name('cover-letters.index');
    Route::get('/cover-letters/data',            [CoverLetterController::class, 'data'])->name('cover-letters.data');
    Route::get('/cover-letters/{uuid}',          [CoverLetterController::class, 'show'])->name('cover-letters.show');
    Route::get('/cover-letters/{uuid}/download', [CoverLetterController::class, 'download'])->name('cover-letters.download');
    
    Route::get('/alerts/seekers',            [AlertDispatchController::class, 'seekers'])->name('alerts.seekers');
    Route::post('/alerts/send-to-selected',  [AlertDispatchController::class, 'sendToSelected'])->name('alerts.send-to-selected');

    
    Route::get('/alerts/queue-status',  [AlertDispatchController::class, 'queueStatus'])->name('alerts.queue-status');
    Route::post('/alerts/retry-failed', [AlertDispatchController::class, 'retryFailed'])->name('alerts.retry-failed');

});



use App\Http\Controllers\Employer\EmployerSubscriptionController;

Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/employer-subscriptions',              [EmployerSubscriptionController::class, 'index'])->name('employer-subscriptions.index');
    Route::get('/employer-subscriptions/stats',        [EmployerSubscriptionController::class, 'stats'])->name('employer-subscriptions.stats');
    Route::get('/employer-subscriptions/data',         [EmployerSubscriptionController::class, 'data'])->name('employer-subscriptions.data');
    Route::get('/employer-subscriptions/payments',     [EmployerSubscriptionController::class, 'payments'])->name('employer-subscriptions.payments');  // ← ADD
    Route::get('/employer-subscriptions/{uuid}',       [EmployerSubscriptionController::class, 'show'])->name('employer-subscriptions.show');
    // Admin: record a deposit & activate a subscription
    Route::get   ('/subscriptions/manual-create-form', [EmployerSubscriptionController::class, 'manualCreateForm'])  ->name('employer-subscriptions.manual-create-form');
    Route::post  ('/subscriptions/manual-deposit',     [EmployerSubscriptionController::class, 'manualDeposit'])      ->name('employer-subscriptions.manual-deposit');
    Route::get   ('/subscriptions/service-options',    [EmployerSubscriptionController::class, 'serviceOptions'])     ->name('employer-subscriptions.service-options');
    Route::get   ('/subscriptions/user-search',        [EmployerSubscriptionController::class, 'userSearch'])          ->name('employer-subscriptions.user-search');
    Route::post('/employer-subscriptions/{uuid}/extend', [EmployerSubscriptionController::class, 'extend'])
        ->name('admin.employer-subscriptions.extend');
    Route::post('/employer-subscriptions/{uuid}/cancel', [EmployerSubscriptionController::class, 'cancel'])
        ->name('employer-subscriptions.cancel');
});


// routes/web.php (main app, inside admin group)
use App\Http\Controllers\Admin\ManualEmailController;

Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/manual-email',                    [ManualEmailController::class, 'index'])->name('manual-email.index');
    Route::get('/manual-email/search',             [ManualEmailController::class, 'searchUsers'])->name('manual-email.search');
    Route::get('/manual-email/bulk-recipients',    [ManualEmailController::class, 'bulkRecipients'])->name('manual-email.bulk-recipients');
    Route::post('/manual-email/upload',            [ManualEmailController::class, 'upload'])->name('manual-email.upload');
    Route::post('/manual-email/send',              [ManualEmailController::class, 'send'])->name('manual-email.send');
    Route::get('/manual-email/log',                [ManualEmailController::class, 'log'])->name('manual-email.log');
    Route::get('/manual-email/{id}',               [ManualEmailController::class, 'show'])->whereNumber('id')->name('manual-email.show');
    Route::delete('/manual-email/{id}',            [ManualEmailController::class, 'destroy'])->whereNumber('id')->name('manual-email.destroy');
    Route::post('/manual-email/bulk-delete',       [ManualEmailController::class, 'bulkDelete'])->name('manual-email.bulk-delete');

    Route::post('/manual-email/send-application', [ManualEmailController::class, 'sendApplication'])->name('manual-email.send-application');
});

