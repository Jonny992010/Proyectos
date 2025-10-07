<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PropietarioController;
use App\Http\Controllers\PagoController;
use App\Http\Controllers\UsersController;

Route::get('/', function () {
    return view('prehome');
});
Route::get('/home', function () {
    return view('home');
});
Route::get('/invitado', function () {
    return view('invitado');
});
Route::get('/cuenta', function () {
    return view('opcionCuenta');
});
Route::get('/historial', function () {
    return view('historial');
});


Route::get('login', [AuthController::class, 'index'])->name('login');
Route::post('post-login', [AuthController::class, 'postLogin'])->name('login.post'); 
Route::get('registration', [AuthController::class, 'registration'])->name('register');
Route::post('post-registration', [AuthController::class, 'postRegistration'])->name('register.post'); 
Route::get('home', [AuthController::class, 'home']); 
Route::get('logout', [AuthController::class, 'logout'])->name('logout');

Route::group (['middleware' => 'admin'], function(){
    Route::get('admin.home', [HomeController::class,'home']);
});

Route::group (['middleware' => 'user'], function(){
    Route::get('home', [HomeController::class,'home']);
});

Route::get('/propietarios',[PropietarioController::class,'index']);
Route::get('/propietarios/crear',[PropietarioController::class,'create']);
Route::post('/propietarios/crear',[PropietarioController::class,'store']);
Route::get('/propietarios/editar/{curp}',[PropietarioController::class,'edit']);
Route::put('/propietarios/editar/{curp}',[PropietarioController::class,'update']);
Route::get('/propietarios/ver/{id}', [PropietarioController::class, 'show']);
Route::get('/propietarios/eliminar/{curp}',[PropietarioController::class,'destroy']);
Route::get('/verPropietariosEnDeuda/{curp}',[PagoController::class,'verPropietariosEnDeuda'])->name('verPropietariosEnDeuda');
Route::get('/verPropietariosPagos/{curp}', [PagoController::class, 'verPropietariosPagos'])->name('verPropietariosPagos');

Route::get('/searchP',[PropietarioController::class,'searchP']);
Route::get('/searchUsuarios',[PropietarioController::class,'searchUsuarios']);
Route::get('/searchUsuariosPagos',[PropietarioController::class,'searchUsuariosPagos']);
Route::get('/search',[PagoController::class,'search']);


Route::get('/pagos',[PropietarioController::class, 'verPagosPropietarios'])->name('pagos');
Route::get('/adeudos', [PropietarioController::class, 'verAdeudosPropietarios'])->name('adeudos');
Route::get('/pagos/crear',[PagoController::class,'create']);
Route::post('/pagos/crear',[PagoController::class,'store']);
Route::get('/pagos/editar/{id}',[PagoController::class,'edit']);
Route::put('/pagos/editar/{id}',[PagoController::class,'update']);
Route::get('/adeudos/eliminar/{id}',[PagoController::class,'destroyAdeudo']);
Route::get('/pagos/eliminar/{id}',[PagoController::class,'destroy']);
Route::get('/pagos/ver/{id}', [PagoController::class, 'show']);
Route::get('/searchAdeudosInvitado',[PagoController::class,'searchAdeudosInvitado']);
Route::get('/invitado',[PagoController::class,'search']);
Route::get('/searchPagado',[PagoController::class,'searchPagado']);
Route::get('/searchAdeudosEnGeneral',[PagoController::class,'searchAdeudosEnGeneral']);



Route::get('/users', [UsersController::class, 'index'])->name('users.index');
Route::get('/users/crear', [UsersController::class, 'create'])->name('users.create');
Route::post('/users', [UsersController::class, 'store'])->name('users.store');
Route::get('/users/{users}/edit', [UsersController::class, 'edit'])->name('users.edit');
Route::put('/users/{users}', [UsersController::class, 'update'])->name('users.update');
Route::delete('/users/{user}', [UsersController::class, 'destroy'])->name('users.destroy');
Route::get('/users/{user}', [UsersController::class, 'show'])->name('users.show');


Route::get('/pdf-redirect/{idpago}', function ($idpago) {
    return view('admin.pagos.pdfredirect', ['idpago' => $idpago]);
})->name('pdfredirect');

Route::get('/generate-pdf/{idpago}', [PagoController::class, 'generatePDF'])->name('generate.pdf');
Route::get('pagos/descargar/{id}', [PagoController::class, 'generatePDF']);



