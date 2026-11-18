<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Http;
use App\Http\Controllers\UserController;
use App\Http\Middleware\VerifyAuthentication;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ImovelController;
use App\Http\Controllers\ChatController;


// Route::get('/', function () {
//     return view('welcome');
// });



//Rotas privadas:
Route::middleware([VerifyAuthentication::class])->group(function() {
    
    Route::get('/usuarios', [UserController::class, 'index'])
        ->name('usuarios.index');  
       
    Route::get('/usuarios/{id}/edit', [UserController::class, 'edit'])
        ->name('usuarios.edit');

    Route::put('/usuarios/{id}', [UserController::class, 'update'])
        //  ->whereNumber('id');
        ->name('usuarios.update');

    Route::delete('/usuarios/{id}', [UserController::class, 'destroy'])
        ->name('usuarios.destroy'); 



    //Administrador:
    Route::get('/dashboard', [AdminController::class, 'index'])->name('dashboard');

    Route::resource('imoveis', ImovelController::class);

    Route::patch('/imoveis/{id}/ativo', [ImovelController::class, 'toggleAtivo'])
        ->name('imoveis.toggle');
});



    
//Rotas públicas:
Route::get('/usuarios/create', [UserController::class, 'create'])
    ->name('usuarios.create');

Route::post('/usuarios', [UserController::class, 'store'])
     ->name('usuarios.store');


  

Route::post('/login', [LoginController::class, 'login'])
    ->name('login');  

Route::post('/logout', [LoginController::class, 'logout'])
    ->name('logout');

Route::get('/', [HomeController::class, 'index'])
    ->name('home');



// Menu da pagina principal, falta criar essas paginas:     
Route::view('/sobre', 'sobre')
    ->name('sobre');

Route::view('/contato', 'contato')
    ->name('contato');


//IA
Route::post('/chat/enviar', [ChatController::class, 'enviar'])
    ->middleware('throttle:20,1')
    ->name('chat.enviar');
