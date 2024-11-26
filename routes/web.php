<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\BankAccountsController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ExpensesController;
use App\Http\Controllers\ProfitsController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
})->name('home');

//Rotas de autenticação
Route::get('login', [LoginController::class, 'login'])->name('login');
Route::post('login/authenticate', [LoginController::class, 'authenticate'])->name('authenticate');
Route::get('logout', [LoginController::class, 'logout'])->name('logout');


//Rotas Autenticadas    
Route::middleware(['auth'])->group(function () {

    //Rotas do dashboard
    Route::prefix('dashboard')->group(function(){

        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    });

    //Rotas das contas Bnacárias
    Route::prefix('banks')->group(function(){

        //Metodos Get
        Route::get('/', [BankAccountsController::class, 'index'])->name('banks');
        Route::get('/showAll', [BankAccountsController::class, 'showAll'])->name('banks.showAll');
        Route::get('/{id}', [BankAccountsController::class, 'show'])->name('banks.show');

        //Metodos Post
        Route::post('/store', [BankAccountsController::class, 'store'])->name('banks.store');
        
        // Demais Metodos
        Route::delete('/destroy/{id}', [BankAccountsController::class, 'destroy'])->name('banks.destroy');
        Route::patch('/{id}', [BankAccountsController::class, 'update'])->name('banks.update');
    });

    //Rotas de Despesas
    Route::prefix('expenses')->group(function(){

        //Metodos Get
        Route::get('/', [ExpensesController::class, 'index'])->name('expenses');

        //Metodos Post
        
        // Demais Metodos

    });

     //Rotas de Profits
     Route::prefix('profits')->group(function(){

        //Metodos Get
        Route::get('/', [ProfitsController::class, 'index'])->name('profits');
        Route::get('/list', [ProfitsController::class, 'list'])->name('profits.list');

        //Metodos Post
        
        // Demais Metodos

    });
});