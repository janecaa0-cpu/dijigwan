<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

/*
|--------------------------------------------------------------------------
| CONTROLLERS
|--------------------------------------------------------------------------
*/

use App\Http\Controllers\HomeController;
use App\Http\Controllers\AboutController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Auth\RegisterController;

/* ADMIN */
use App\Http\Controllers\BorrowerController;
use App\Http\Controllers\OfficerController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Admin\LoanController as AdminLoanController;
use App\Http\Controllers\Admin\ReviewController as AdminReviewController;

/* OFFICER */
use App\Http\Controllers\Officer\CategoryController as OfficerCategoryController;
use App\Http\Controllers\Officer\BookController as OfficerBookController;
use App\Http\Controllers\Officer\LoanController as OfficerLoanController;

/* BORROWER */
use App\Http\Controllers\Borrower\CategoryController as BorrowerCategoryController;
use App\Http\Controllers\Borrower\DashboardController;
use App\Http\Controllers\Borrower\BookController as BorrowerBookController;
use App\Http\Controllers\Borrower\ProfileController as BorrowerProfileController;
use App\Http\Controllers\Borrower\ReviewController as BorrowerReviewController;


/*
|--------------------------------------------------------------------------
| PUBLIC
|--------------------------------------------------------------------------
*/

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/about', [AboutController::class, 'index'])->name('about');


/*
|--------------------------------------------------------------------------
| AUTH
|--------------------------------------------------------------------------
*/

Route::get('/login', [AuthController::class, 'loginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);

Route::get('/register', [RegisterController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [RegisterController::class, 'register']);

Route::post('/logout', function () {
    Auth::guard('web')->logout();
    Auth::guard('officer')->logout();

    request()->session()->invalidate();
    request()->session()->regenerateToken();

    return redirect('/');
})->name('logout');


/*
|--------------------------------------------------------------------------
| BORROWER AREA
|--------------------------------------------------------------------------
*/

Route::middleware(['auth:web'])
    ->prefix('borrower')
    ->name('borrower.')
    ->group(function () {

        Route::get('/dashboard', [DashboardController::class, 'index'])
            ->name('dashboard');

        /* COLLECTION */
        Route::get('/collections', [BorrowerBookController::class, 'collections'])
            ->name('collections.index');

        /* FAVORITE */
        Route::post('/favorite/{book}', [BorrowerBookController::class, 'toggleFavorite'])
            ->name('favorite.toggle');

        /* PROFILE */
        Route::prefix('profile')->name('profile.')->group(function () {
            Route::get('/edit', [BorrowerProfileController::class, 'edit'])->name('edit');
            Route::post('/update', [BorrowerProfileController::class, 'update'])->name('update');
        });

        /* CATEGORY */
        Route::prefix('categories')->name('category.')->group(function () {
            Route::get('/', [BorrowerCategoryController::class, 'index'])->name('index');
            Route::get('/{id}', [BorrowerCategoryController::class, 'show'])->name('show');
        });

        /* BOOK DETAIL */
        Route::get('/book/{book}', [BorrowerBookController::class, 'show'])
            ->name('book.show');

        /* BORROW */
        Route::post('/borrow', [BorrowerBookController::class, 'borrow'])
            ->name('borrow.store');

        /* LOANS */
        Route::prefix('loans')->name('loans.')->group(function () {
            Route::get('/', [BorrowerBookController::class, 'loans'])->name('index');
            Route::get('/{loan}', [BorrowerBookController::class, 'loanDetail'])->name('show');
        });

        /* ================= REVIEW ================= */
        Route::post('/book/{book}/review',
            [BorrowerReviewController::class, 'store']
        )->name('reviews.store'); // <-- jangan diubah
    });

/*
|--------------------------------------------------------------------------
| OFFICER AREA
|--------------------------------------------------------------------------
*/

Route::middleware(['auth:officer'])
    ->prefix('officer')
    ->name('officer.')
    ->group(function () {

        Route::view('/dashboard', 'officer.dashboard')->name('dashboard');

        Route::resource('category', OfficerCategoryController::class);
        Route::resource('book', OfficerBookController::class);

        Route::prefix('loan')->name('loan.')->group(function () {

            Route::get('/', [OfficerLoanController::class, 'index'])->name('index');
            Route::get('/report', [OfficerLoanController::class, 'report'])->name('report');
            Route::get('/report/export', [OfficerLoanController::class, 'exportReport'])->name('export');

            Route::get('/{loan}', [OfficerLoanController::class, 'show'])->name('show');

            Route::post('/{loan}/approve', [OfficerLoanController::class, 'approve'])->name('approve');
            Route::post('/{loan}/reject', [OfficerLoanController::class, 'reject'])->name('reject');
            Route::post('/{loan}/borrowing', [OfficerLoanController::class, 'borrowing'])->name('borrowing');
            Route::post('/{loan}/returned', [OfficerLoanController::class, 'returned'])->name('returned');
        });
    });



/*
|--------------------------------------------------------------------------
| ADMIN AREA
|--------------------------------------------------------------------------
*/

Route::middleware(['auth:web'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        Route::view('/dashboard', 'admin.dashboard')->name('dashboard');

        Route::resource('borrower', BorrowerController::class)
            ->only(['index','create','store','destroy']);

        Route::resource('officer', OfficerController::class)
            ->only(['index','create','store','destroy']);

        Route::resource('book', BookController::class);
        Route::resource('category', AdminCategoryController::class);

        /* LOAN */
        Route::prefix('loan')->name('loan.')->group(function () {
            Route::get('/', [AdminLoanController::class, 'index'])->name('index');
            Route::get('/{loan}', [AdminLoanController::class, 'show'])->name('show');
            Route::post('/{loan}/return', [AdminLoanController::class, 'returnBook'])->name('return');
        });

        /* REPORT */
        Route::prefix('report')->name('report.')->group(function () {
            Route::get('/', [ReportController::class, 'index'])->name('index');
            Route::get('/export', [ReportController::class, 'export'])->name('export');
        });

        /*
        |--------------------------------------------------------------------------
        | REVIEW MANAGEMENT (ADMIN LIHAT REVIEW USER)
        |--------------------------------------------------------------------------
        */

        // Resource utama: index, show, update, destroy
        Route::resource('review', AdminReviewController::class)
            ->except(['create','store']);

        // Toggle status langsung klik Show/Hide
        Route::patch('/review/{review}/toggle',
            [AdminReviewController::class, 'toggleStatus']
        )->name('review.toggle');
    });