<?php

use App\Http\Controllers\ChamaController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');

});

Route::get('/dashboard', function () {
    return redirect()->route('chamas.index');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::resource('chamas', ChamaController::class)->only([
        'index', 'create', 'store', 'show'

    ]);

    Route::post('/chamas/{chama}/members', [ChamaController::class, 'addMember'])->name('chamas.members.store');
    Route::post('/chamas/{chama}/contributions', [ChamaController::class, 'storeContribution'])->name('chamas.contributions.store');
    Route::patch('/contributions/{contribution}/verify', [ChamaController::class, 'verifyContribution'])->name('contributions.verify');
    Route::post('/chamas/{chama}/loans', [ChamaController::class, 'storeLoan'])->name('chamas.loans.store');
    Route::patch('/loans/{loan}/approve', [ChamaController::class, 'approveLoan'])->name('loans.approve');
    Route::patch('/loans/{loan}/repay', [ChamaController::class,'repayLoan'])->name('loans.repay');
    Route::post('/chamas/{chama}/payouts', [ChamaController::class, 'storePayout'])->name('chamas.payouts.store');
    
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
