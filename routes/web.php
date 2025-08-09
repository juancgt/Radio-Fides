<?php

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function ($guard = null) {
    if (Auth::guard($guard)->guest()) 
        return view('welcome');
    else
        return redirect('home');
});

Auth::routes();

//Route::group(['middleware' => ['permission:ADMINISTRADOR']], function() {
    Route::get('/home', 'HomeController@index')->name('home');
    Route::resource('/home','HomeController');
    Route::resource('/role','RoleController');
    Route::resource('/permission','PermissionController');
    Route::resource('/user','UserController');
    Route::resource('/perfil','PerfilController');
    Route::resource('/categoria','CategoriaController');
    Route::resource('/entrevistado','EntrevistadoController');
    Route::resource('/nota','NotaController');
    Route::resource('/archivo','ArchivoController');
    /*Route::resource('clase', 'ClaseController');
    Route::resource('instructor','InstructorController');
    Route::resource('horario_clase','Horario_claseController');*/
//});


