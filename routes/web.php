<?php

use App\Http\Controllers\CinemaController;
use App\Http\Controllers\MovieController;
use App\Http\Controllers\PromoController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ScheduleController;
use App\Http\Controllers\TicketController;
use App\Models\Movie;
use App\Models\Promo;
use Illuminate\Support\Facades\Route;

Route::get('/', [MovieController::class, 'home'])->name('home');
Route::get('/movies/active', [MovieController::class, 'homeMovies'])->name('home.movies.all');
Route::get('/schedule/{movie_id}', [MovieController::class, 'movieSchedule'])->name('schedules.detail');
Route::get('/cinema/list',  [CinemaController::class, 'cinemaList'])->name('cinemas.list');
Route::get('/cinema/{cinema_id}/schedule',  [CinemaController::class, 'cinemaSchedule'])->name('cinemas.schedule');

Route::get('/login', function () {
    return view('auth.login');
})->name('auth.login');

Route::get('/signup', function () {
    return view('auth.signup');
})->name('auth.signup');

Route::post('/signup', [UserController::class, 'register'])
    ->name('signup.register');

Route::post('/login', [UserController::class, 'loginAuth'])
    ->name('login.auth');

Route::get('/logout', [UserController::class, 'logout'])
    ->name('logout');


Route::middleware('isAdmin')->prefix('/admin')->name('admin.')->group(function () { // middleware untuk memanggil middleware dan group untuk mengelompokan route agar mengikuti sifat sebelumnya
    // dasboard disimpan di middleware
    // prefix digunakan untuk menulis admin 1 kali dan dipanggil berkali kali
    Route::get('/ticket/chart', [TicketController::class, 'chart'])->name('tickets.chart');
    Route::get('/dasboard', function () {
        return view('admin.dasboard');
    })->name('dasboard');

    Route::prefix('/cinemas')->name('cinemas.')->group(function () {
        Route::get('/datatables', [CinemaController::class, 'datatables'])->name('datatables');
        Route::get('/', [CinemaController::class, 'index'])->name('index');
        Route::get('/create', [CinemaController::class, 'create'])->name('create');
        Route::post('/store', [CinemaController::class, 'store'])->name('store');
        Route::get('/edit/{id}', [CinemaController::class, 'edit'])->name('edit'); // placeholder mengirim dan mengambil dari controller secara spesifik
        Route::put('/update/{id}', [CinemaController::class, 'update'])->name('update');
        Route::delete('/delete/{id}', [CinemaController::class, 'destroy'])->name('delete');
        Route::get('/export', [CinemaController::class, 'exportExcel'])->name('export');
        Route::get('/trash', [CinemaController::class, 'trash'])->name('trash');
        Route::patch('/restore/{id}', [CinemaController::class, 'restore'])->name('restore');
        Route::delete('/delete-permanen/{id}', [CinemaController::class, 'deletePermanen'])->name('deletePermanen');
    });

    Route::prefix('/users')->name('users.')->group(function () {
        Route::get('/datatables', [UserController::class, 'datatables'])->name('datatables');
        Route::get('/', [UserController::class, 'index'])->name('istaf');
        Route::get('/create', [UserController::class, 'create'])->name('cstaf');
        Route::post('/store', [UserController::class, 'store'])->name('sstaf');
        Route::get('/edit/{id}', [UserController::class, 'edit'])->name('estaf');
        Route::put('/update/{id}', [UserController::class, 'update'])->name('ustaf');
        Route::delete('/delete/{id}', [UserController::class, 'destroy'])->name('dstaf');
        Route::get('/export', [UserController::class, 'exportExcel'])->name('export');
        Route::get('/trash', [UserController::class, 'trash'])->name('trash');
        Route::patch('/restore/{id}', [UserController::class, 'restore'])->name('restore');
        Route::delete('/delete-permanen/{id}', [UserController::class, 'deletePermanen'])->name('deletePermanen');
    });

    Route::prefix('/movies')->name('movies.')->group(function () {
        Route::get('/chart', [MovieController::class, 'chart'])->name('chart');
        Route::get('/datatables', [MovieController::class, 'datatables'])->name('datatables');
        Route::get('/', [MovieController::class, 'index'])->name('index');
        Route::get('/create', [MovieController::class, 'create'])->name('create');
        Route::post('/store', [MovieController::class, 'store'])->name('store');
        Route::get('/edit/{id}', [MovieController::class, 'edit'])->name('edit');
        Route::put('/update/{id}', [MovieController::class, 'update'])->name('update');
        Route::delete('/delete/{id}', [MovieController::class, 'destroy'])->name('delete');
        Route::patch('/nonaktif/{id}', [MovieController::class, 'nonaktif'])->name('nonaktif');
        Route::get('/export', [MovieController::class, 'exportExcel'])->name('export');
        Route::get('/trash', [MovieController::class, 'trash'])->name('trash');
        Route::patch('/restore/{id}', [MovieController::class, 'restore'])->name('restore');
        Route::delete('/delete-permanen/{id}', [MovieController::class, 'deletePermanen'])->name('deletePermanen');
    });
});

Route::middleware('IsStaff')->prefix('/staff')->name('staff.')->group(function () {

    Route::get('/dashboard', function () {
        return view('staff.dashboard');
    })->name('dashboard');

    Route::prefix('/promo')->name('promo.')->group(function (){
        Route::get('/', [PromoController::class, 'index'])->name('index');
        Route::get('/datatables', [PromoController::class, 'datatables'])->name('datatables');
        Route::get('/create', [PromoController::class, 'create'])->name('create');
        Route::post('/store', [PromoController::class, 'store'])->name('store');
        Route::get('/edit/{id}', [PromoController::class, 'edit'])->name('edit');
        Route::put('/update/{id}', [PromoController::class, 'update'])->name('update');
        Route::delete('/delete/{id}', [PromoController::class, 'destroy'])->name('delete');
        Route::get('/export', [PromoController::class, 'exportExcel'])->name('export');
        Route::get('/trash', [PromoController::class, 'trash'])->name('trash');
        Route::patch('/restore/{id}', [PromoController::class, 'restore'])->name('restore');
        Route::delete('/delete-permanen/{id}', [PromoController::class, 'deletePermanen'])->name('deletePermanen');
    });

    Route::prefix('/schedule')->name('schedule.')->group(function (){
        Route::get('/datatables', [ScheduleController::class, 'datatables'])->name('datatables');
         Route::get('/', [ScheduleController::class, 'index'])->name('index');
        Route::post('/store', [ScheduleController::class, 'store'])->name('store');
        Route::get('/edit/{id}', [ScheduleController::class, 'edit'])->name('edit');
        Route::patch('/update/{id}', [ScheduleController::class, 'update'])->name('update');
        Route::delete('/delete/{id}', [ScheduleController::class, 'destroy'])->name('delete');
        Route::get('/trash', [ScheduleController::class, 'trash'])->name('trash');
        Route::patch('/restore/{id}', [ScheduleController::class, 'restore'])->name('restore');
        Route::delete('/delete-permanen/{id}', [ScheduleController::class, 'deletePermanen'])->name('deletePermanen');
        Route::get('/export', [ScheduleController::class, 'exportExcel'])->name('export');


    });
});

Route::middleware('isUser')->group(function() {
        route::get('/schedule/{scheduleId}/hours/{hourId}/ticket', [TicketController::class,'showSeats'])->name
        ('schedule.show_seats');
        route::prefix('/tickets')->name('tickets.')->group(function() {
            route::post('/', [TicketController::class, 'store'])->name('store');
            route::get('/{ticketId}/order', [TicketController::class, 'ticketOrderPage'])->name('order');
            Route::post('/barcode', [TicketController::class, 'createBarcode'])->name('barcode');
            Route::get('/{ticketId}/payment', [TicketController::class, 'ticketPaymentPage'])->name('payment.page');
            Route::patch('/{ticketId}/payment/update',[TicketController::class, 'updateStatusTicket'])->name('payment.update');
            Route::get('/{ticketId}/show', [TicketController::class, 'show'])->name('show');
            route::get('/{ticketId}/export/pdf', [TicketController::class, 'exportPdf'])->name('export.pdf');
            Route::get('/list', [TicketController::class, 'index'])->name('index');
            
        });
});