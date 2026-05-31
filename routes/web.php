<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\Manager;
use App\Http\Controllers\Employee;
use Illuminate\Support\Facades\Route;

// ─── عام ──────────────────────────────────────────────────────────────────────
Route::get('/', fn () => redirect()->route('login'));

// ─── المصادقة (للزوار فقط) ───────────────────────────────────────────────────
Route::middleware('guest')->group(function () {
    Route::get('/login',  [LoginController::class, 'showLogin'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->name('login.post');
});

Route::post('/logout', [LoginController::class, 'logout'])
    ->name('logout')
    ->middleware('auth');

// ─── المدير ───────────────────────────────────────────────────────────────────
Route::prefix('manager')
    ->name('manager.')
    ->middleware(['auth', 'role:manager'])
    ->group(function () {

        // لوحة التحكم
        Route::get('/dashboard', [Manager\DashboardController::class, 'index'])
            ->name('dashboard');

        // المهام
        Route::resource('tasks', Manager\TaskController::class);
        Route::post('tasks/{task}/approve', [Manager\TaskController::class, 'approve'])
            ->name('tasks.approve');

        // الموظفون
        Route::resource('employees', Manager\EmployeeController::class);

        // العملاء
        Route::resource('customers', Manager\CustomerController::class);
        Route::post('customers/{customer}/notes',
            [Manager\CustomerController::class, 'storeNote'])
            ->name('customers.notes.store');
        Route::delete('customers/{customer}/notes/{note}',
            [Manager\CustomerController::class, 'destroyNote'])
            ->name('customers.notes.destroy');

        // التقارير
        Route::get('/reports', [Manager\ReportController::class, 'index'])
            ->name('reports');

        // ── أنواع الخدمات ──────────────────────────────────────────
        Route::get('/services',
            [Manager\CustomerServiceController::class, 'servicesList'])
            ->name('services.index');
        Route::post('/services',
            [Manager\CustomerServiceController::class, 'servicesStore'])
            ->name('services.store');
        Route::put('/services/{service}',
            [Manager\CustomerServiceController::class, 'servicesUpdate'])
            ->name('services.update');
        Route::delete('/services/{service}',
            [Manager\CustomerServiceController::class, 'servicesDestroy'])
            ->name('services.destroy');
        Route::get('/services/expiring',
            [Manager\CustomerServiceController::class, 'expiringSoon'])
            ->name('services.expiring');

        // ── اشتراكات العملاء (legacy) ───────────────────────────────
        Route::get('customers/{customer}/services',
            [Manager\CustomerServiceController::class, 'index'])
            ->name('customers.services.index');
        Route::post('customers/{customer}/services',
            [Manager\CustomerServiceController::class, 'store'])
            ->name('customers.services.store');
        Route::put('customers/{customer}/services/{subscription}',
            [Manager\CustomerServiceController::class, 'update'])
            ->name('customers.services.update');
        Route::delete('customers/{customer}/services/{subscription}',
            [Manager\CustomerServiceController::class, 'destroy'])
            ->name('customers.services.destroy');

        // ── وحدة الاشتراكات الكاملة ─────────────────────────────
        Route::resource('subscriptions', Manager\SubscriptionController::class);

        // اشتراكات عميل محدد
        Route::get('customers/{customer}/subscriptions',
            [Manager\SubscriptionController::class, 'forCustomer'])
            ->name('customers.subscriptions');
        Route::post('customers/{customer}/subscriptions',
            [Manager\SubscriptionController::class, 'storeForCustomer'])
            ->name('customers.subscriptions.store');
    });

// ─── الموظف ───────────────────────────────────────────────────────────────────
Route::prefix('employee')
    ->name('employee.')
    ->middleware(['auth', 'role:employee'])
    ->group(function () {

        // لوحة التحكم
        Route::get('/dashboard', [Employee\DashboardController::class, 'index'])
            ->name('dashboard');

        // المهام (قراءة فقط + تحديث الحالة والتقدم)
        Route::resource('tasks', Employee\TaskController::class)
            ->only(['index', 'show']);
        Route::post('tasks/{task}/status',
            [Employee\TaskController::class, 'updateStatus'])
            ->name('tasks.status');
        Route::post('tasks/{task}/progress',
            [Employee\TaskController::class, 'updateProgress'])
            ->name('tasks.progress');
    });

// ─── مشترك (المدير والموظف) ───────────────────────────────────────────────────
Route::middleware('auth')->group(function () {

    // التعليقات
    Route::post('tasks/{task}/comments',
        [CommentController::class, 'store'])
        ->name('comments.store');
    Route::delete('tasks/{task}/comments/{comment}',
        [CommentController::class, 'destroy'])
        ->name('comments.destroy');

    // الرسائل
    Route::get('/messages',
        [MessageController::class, 'index'])
        ->name('messages.index');
    Route::get('/messages/{contact}',
        [MessageController::class, 'show'])
        ->name('messages.show');
    Route::post('/messages/{contact}',
        [MessageController::class, 'store'])
        ->name('messages.store');

    // الإشعارات
    Route::get('/notifications',
        [NotificationController::class, 'index'])
        ->name('notifications.index');
    Route::post('/notifications/{notification}/read',
        [NotificationController::class, 'markRead'])
        ->name('notifications.read');
    Route::post('/notifications/read-all',
        [NotificationController::class, 'markAllRead'])
        ->name('notifications.read-all');
});
