<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategorieController;
use App\Http\Controllers\ProduitController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\VenteController;
use App\Http\Controllers\FournisseurController;
use App\Http\Controllers\AchatController;
use App\Http\Controllers\RapportController;
use App\Http\Controllers\UserController;


//page de connexion
Route::get('sign-in', [AuthController::class, 'verification'])->name('login');
Route::post('sign-in', [AuthController::class, 'login']);

// Routes protégées (authentifiées)
Route::middleware('auth')->group(function(){
    Route::get('/', function() {
        return view('home');    
    })->name('home');
    Route::get('dashboard', function() {
        return view('home');    
    })->name('dashboard');
    Route::get('logout', [AuthController::class, 'logout'])->name('logout');
});

Route::resource('categories', CategorieController::class);
Route::resource('produits', ProduitController::class);
Route::resource('clients', ClientController::class);
Route::resource('ventes', VenteController::class);
Route::resource('fournisseurs', FournisseurController::class);
Route::resource('achats', AchatController::class);

Route::get('/produits/alertes', [ProduitController::class, 'alertes'])
    ->name('produits.alertes');

Route::get('/products/stock-faible', [ProduitController::class, 'stockFaible']);
Route::get('/products/expiration', [ProduitController::class, 'expiration']);
Route::get('/fournisseurs/{id}/historique', [FournisseurController::class, 'historique'])
    ->name('fournisseurs.historique');
Route::get('/achats/{id}', [AchatController::class, 'show'])->name('achats.show');
Route::get('/achats/{id}/pdf', [AchatController::class, 'pdf'])
    ->name('achats.pdf');
Route::get('/achats/{id}/recevoir', [AchatController::class, 'recevoir'])
    ->name('achats.recevoir');

Route::get('/achats/{id}/annuler', [AchatController::class, 'annuler'])
    ->name('achats.annuler');

Route::get('/ventes/{id}/pdf', [VenteController::class, 'pdf'])
    ->name('ventes.pdf');

Route::get('/ventes/{id}/annuler', [VenteController::class, 'annuler'])
    ->name('ventes.annuler');
 Route::get('/ventes/{id}/rembourser', [VenteController::class, 'rembourser'])
    ->name('ventes.rembourser'); 
 Route::post('/ventes/{id}/remboursement',
[VenteController::class,'effectuerRemboursement'])
->name('ventes.effectuerRemboursement');     

Route::get('/clients/{id}/historique', [ClientController::class, 'historique'])
    ->name('clients.historique');
 Route::get('/rapports/ventes',[RapportController::class,'ventes'])
    ->name('rapports.ventes'); 
 Route::get('/rapports/achats',[RapportController::class,'achats'])
    ->name('rapports.achats'); 
 Route::get('/rapports/stocks',[RapportController::class,'stocks'])
    ->name('rapports.stocks');
 Route::get('/rapports/top-produits',[RapportController::class,'topProduits'])
    ->name('rapports.top-produits');
 Route::get('/rapports/benefices',[RapportController::class,'benefices'])
    ->name('rapports.benefices');
Route::get('/rapports/{type}/pdf',[RapportController::class,'pdf'])
   ->name('rapports.pdf');
Route::get('/rapports/{type}/excel',[RapportController::class,'excel'])
   ->name('rapports.excel');
Route::post('/users/{user}/statut',[UserController::class,'statut'])
   ->name('users.statut');
Route::resource('users', UserController::class);

Route::post('/users/{user}/statut', [UserController::class, 'statut'])
    ->name('users.statut');

Route::get('/profile', [UserController::class, 'profile'])
    ->name('profile');

Route::put('/profile/update', [UserController::class, 'updateProfile'])
    ->name('profile.update');

Route::put('/profile/password', [UserController::class, 'updatePassword'])
    ->name('profile.password');

Route::post('/profile/photo', [UserController::class, 'updatePhoto'])
    ->name('profile.photo');


// Les routes CRUD pour `categories` sont déjà définies par Route::resource