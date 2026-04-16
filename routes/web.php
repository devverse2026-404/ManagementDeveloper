<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\RegistrationController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\UnitController;
use App\Http\Controllers\SaleController;
use App\Http\Controllers\FinanceController;
use App\Http\Controllers\ProgressController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\ReportFinanceController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\BudgetController;

// Auth Routes
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [RegistrationController::class, 'showRegister'])->name('register');
Route::post('/register', [RegistrationController::class, 'register']);
Route::get('/register/verify', [RegistrationController::class, 'showVerification'])->name('register.verify');
Route::get('/register/verify/{user}', [RegistrationController::class, 'verifyLink'])->name('register.verify.link')->middleware('signed');
Route::post('/register/verify', [RegistrationController::class, 'verify'])->name('register.verify.submit');
Route::post('/register/resend-code', [RegistrationController::class, 'resendVerificationCode'])->name('register.resend-code');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Protected Routes
Route::middleware(['auth', 'active'])->group(function () {
    // Dashboard
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard.main');
    

    
    // Units
    Route::resource('units', UnitController::class);
    Route::get('/units-import', [UnitController::class, 'importForm'])->name('units.importForm');
    Route::post('/units/import', [UnitController::class, 'import'])->name('units.import');
    
    // Sales
    Route::resource('sales', SaleController::class);
    Route::get('/sales-import', [SaleController::class, 'importForm'])->name('sales.importForm');
    Route::post('/sales/import', [SaleController::class, 'import'])->name('sales.import');
    
    // Finances
    Route::resource('finances', FinanceController::class);
    Route::get('/finances/{finance}/receipt', [FinanceController::class, 'receipt'])->name('finances.receipt');
    Route::get('/finances/import', [FinanceController::class, 'import'])->name('finances.import');
    Route::get('/finances/category/{category}', [FinanceController::class, 'byCategory'])->name('finances.by-category');
    
    // User Management (Super Admin Only)
    Route::middleware('admin.role:super_admin')->group(function () {
        Route::post('users/{user}/approve', [UserController::class, 'approve'])->name('users.approve');
        Route::resource('users', UserController::class);
        // Super Admin can create/delete companies
        Route::resource('companies', \App\Http\Controllers\CompanyController::class)->only(['create', 'store', 'destroy']);
    });

    // Company management (Super Admin + Admin Operator)
    Route::resource('companies', \App\Http\Controllers\CompanyController::class)->only(['index', 'show', 'edit', 'update']);

    // Projects & Employees (Handled in controllers for granularity)
    Route::resource('projects', ProjectController::class);
    Route::post('projects/{project}/sales', [\App\Http\Controllers\ProjectSaleController::class, 'store'])->name('projects.sales.store');
    Route::get('projects/{project}/sales/{projectSale}/edit', [\App\Http\Controllers\ProjectSaleController::class, 'edit'])->name('projects.sales.edit');
    Route::put('projects/{project}/sales/{projectSale}', [\App\Http\Controllers\ProjectSaleController::class, 'update'])->name('projects.sales.update');
    Route::delete('projects/{project}/sales/{projectSale}', [\App\Http\Controllers\ProjectSaleController::class, 'destroy'])->name('projects.sales.destroy');
    Route::resource('employees', EmployeeController::class);

    // Budget Management
    Route::group(['prefix' => 'projects/{project}/budget', 'as' => 'budget.'], function () {
        Route::get('/', [BudgetController::class, 'index'])->name('index');
        Route::get('/create', [BudgetController::class, 'create'])->name('create');
        Route::post('/', [BudgetController::class, 'store'])->name('store');
        Route::post('/load-template', [BudgetController::class, 'loadPlanTemplate'])->name('loadTemplate');

        Route::get('/export', [BudgetController::class, 'export'])->name('export');
        Route::get('/print', [BudgetController::class, 'print'])->name('print');
        Route::get('/{budgetItem}/edit', [BudgetController::class, 'edit'])->name('edit');
        Route::put('/{budgetItem}', [BudgetController::class, 'update'])->name('update');
        Route::delete('/{budgetItem}', [BudgetController::class, 'destroy'])->name('destroy');
    });

    // Progress Management
    Route::group(['prefix' => 'projects/{project}/progress', 'as' => 'progress.'], function () {
        Route::get('/', [ProgressController::class, 'index'])->name('index');
        Route::get('/create', [ProgressController::class, 'create'])->name('create');
        Route::post('/', [ProgressController::class, 'store'])->name('store');
        Route::get('/{progress}/edit', [ProgressController::class, 'edit'])->name('edit');
        Route::put('/{progress}', [ProgressController::class, 'update'])->name('update');
        Route::delete('/{progress}', [ProgressController::class, 'destroy'])->name('destroy');
    });

    // Reports
    Route::prefix('reports')->name('reports.')->group(function () {
        Route::get('/', [ReportController::class, 'index'])->name('index');
        Route::get('/{project}/finance', [ReportController::class, 'finance'])->name('finance');
        Route::get('/{project}/sales', [ReportController::class, 'sales'])->name('sales');
        Route::get('/{project}/project', [ReportController::class, 'project'])->name('project');
        Route::get('/{project}/export/{type}', [ReportController::class, 'export'])->name('export');
    });

    // Finance Reports
    Route::prefix('reports/finance')->name('reports.finance.')->group(function () {
        Route::get('/', [ReportFinanceController::class, 'index'])->name('index');
        Route::get('/{project}/summary', [ReportFinanceController::class, 'summary'])->name('summary');
        Route::get('/{project}/cash-in', [ReportFinanceController::class, 'detailCashIn'])->name('cash-in');
        Route::get('/{project}/cash-out', [ReportFinanceController::class, 'detailCashOut'])->name('cash-out');
        Route::get('/{project}/export-pdf', [ReportFinanceController::class, 'exportPdf'])->name('export-pdf');
    });
});

// Redirect to dashboard
Route::get('/home', [DashboardController::class, 'index'])->name('home');
