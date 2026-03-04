<?php

use App\Http\Controllers\CadastroController;
use App\Http\Controllers\DespesaController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', [CadastroController::class, 'showForm'])->name('cadastro.form');
Route::get('/login', [CadastroController::class, 'showForm'])->name('login');
Route::post('/login', [CadastroController::class, 'login'])->name('login.store');
Route::post('/cadastro', [CadastroController::class, 'store'])->name('cadastro.store');

Route::post('/logout', function () {
    Auth::logout();
    request()->session()->invalidate();
    request()->session()->regenerateToken();

    return redirect()->route('login');
})->name('logout')->middleware('auth');

Route::middleware('auth')->group(function () {
    Route::get('/conversao', [DespesaController::class, 'index'])->name('conversao');
    Route::post('/conversao', [DespesaController::class, 'store'])->name('despesas.store');
});
