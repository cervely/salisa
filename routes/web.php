<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RepositoryController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PdfController;
use App\Http\Controllers\UtilisateurController;
use App\Models\User;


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

// Route::get('/', function () {
//     return view('welcome');
// });


// Route::view('/cv/un', 'cv/un');


// page d'accueil
Route::get('/',[HomeController::class,'index'])->name('accueil');



/***Routes Get & POst des pages connexion et Incription****/

Route::get('/{slug}/getNts', [HomeController::class, 'getConnexion'])->name('getConnexion');
Route::post('/{slug}/ntsgo', [HomeController::class, 'postConnexion'])->name('postConnexion');


// Route Compte
route::prefix('compte')->group(function () {

  Route::get('/pdf/', [PdfController::class, 'goPdf']);

  /*****Route de la page de compte utilisateur*******/
  route::get('/nts/', [RepositoryController::class, 'indexCompte'])->name('accueil.compte');

  route::get('/{slug}/', [RepositoryController::class, 'getPages'])->name('getPages');
  route::get('/{slug}/list', [RepositoryController::class, 'listPages'])->name('listPages');

  /********Route d'ajout des informations de compte**********************/
  route::post('/{slug}/', [RepositoryController::class, 'postPage'])->name('postPage');
  // route::post('/{slug}/', [RepositoryController::class, 'postPage'])->name('postPage');
  route::post('/add/{slug}/', [RepositoryController::class, 'postPage'])->name('postPage');



  /****************Route de modification d'informationde CV ****************/
  route::put('/{slug}/{id}/edit',[RepositoryController::class,'update'])->name('goUpdate');
  route::get('/update/{slug}/{id}/', [RepositoryController::class, 'getUpdate'])->name('getUpdate');


  // route de modification de la section user
  route::put('/{slug}/edit', [UtilisateurController::class, 'editParams'])->name('editParams');




  /*********Route de Suppression d'une information *************************************/
  route::get('/sup/{slug}/{id}',[RepositoryController::class, 'getdel'])->name('getsup');




});



/* Route de déconnection d'un utilisateur connecter */
Route::get('/logout/', [UtilisateurController::class, 'destroy'])->name('deconnect');
