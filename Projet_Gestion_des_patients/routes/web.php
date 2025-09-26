<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\medecinController;
use App\Http\Controllers\PatientController;
use App\Http\Controllers\Rendez_VousController;
use App\Http\Controllers\OrdonnanceController;
use App\Http\Controllers\DossierMedicalController;
use App\Http\Controllers\SecretaireController;
use App\Http\Controllers\ComptableController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\FacturationController;
use App\Http\Controllers\RapportController;
use App\Http\Controllers\VueGestionMedicaleController;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\TriggerController;
use App\Http\Controllers\ProcedureController;

Route::get('/', function() {
    return redirect('/login');
});
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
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











// Toutes ces routes nécessitent un utilisateur connecté
Route::middleware('auth')->group(function () {
    Route::resource('medecins', MedecinController::class);
    Route::resource('patients', PatientController::class);
    Route::resource('rendez_vous', Rendez_VousController::class);
    Route::resource('ordonnance', OrdonnanceController::class);
    Route::resource('dossiermedical', DossierMedicalController::class);
    Route::resource('secretaires', SecretaireController::class);
    Route::resource('comptables', ComptableController::class);
    Route::resource('facturations', FacturationController::class);
    Route::resource('vuegestionmedicales', VueGestionMedicaleController::class);
    Route::resource('rapports', RapportController::class);
    Route::resource('procedures', ProcedureController::class);
});


// Routes accessibles seulement aux médecins
Route::middleware(['auth','role:medecin'])->group(function(){
    Route::get('/patients', [PatientController::class,'index'])->name('patients.index');
    Route::get('/rendezvous', [Rendez_VousController::class,'index'])->name('rendezvous.index');
    Route::get('/ordonnance', [OrdonnanceController::class,'index'])->name('ordonnances.index');

    Route::get('/procedures', [ProcedureController::class, 'index'])->name('procedures.index');

});

// Routes accessibles seulement aux secrétaires
Route::middleware(['auth','role:secretaire'])->group(function(){
    Route::get('/gestion-rendez_vous', [Rendez_VousController::class,'gestion'])->name('rendez_vous.gestion');
    Route::get('/contact-patients', [ContactController::class,'index'])->name('contact.index');
});

// Routes accessibles seulement aux comptables
Route::middleware(['auth','role:comptable,medecin'])->group(function() {
Route::get('/patients', [PatientController::class, 'index'])->name('patients.index');

Route::get('/dossiers', [DossierMedicalController::class, 'index'])->name('dossiers.index');
Route::get('/vuegestionmedicales', [VueGestionMedicaleController::class, 'index'])->name('vuegestionmedicales.index');
Route::get('/vuegestionmedicales/create', [VueGestionMedicaleController::class, 'create'])->name('vuegestionmedicales.create');
Route::get('/facturations', [FacturationController::class,'index'])->name('facturations.index');

});



Route::get('triggers', [TriggerController::class, 'index'])->name('triggers.index');
Route::get('triggers/test-rdv', [TriggerController::class, 'testRdv'])->name('triggers.testRdv');
Route::get('triggers/test-ordonnance', [TriggerController::class, 'testOrdonnance'])->name('triggers.testOrdonnance');
Route::get('triggers/test-patient', [TriggerController::class, 'testPatientDelete'])->name('triggers.testPatient');

Route::middleware(['auth','role:admin'])->group(function() {







});

    // Patients actifs

    // Rendez-vous par méde

    // Historique des ordonnances
Route::get('/check-triggers', function () {
    $triggers = DB::select("SHOW TRIGGERS");
    return response()->json($triggers);
});



Route::get('/login', [AuthController::class, 'showLogin'])->name('auth.show');
Route::post('/login', [AuthController::class, 'login'])->name('auth.login');
Route::post('/logout', [AuthController::class, 'logout'])->name('auth.logout');

Route::get('/login', function () {
    return view('auth.login');
})->name('auth.show');



// Dashboards selon rôle
Route::get('/admin', function () {
    return view('dashboards.admin');
})->middleware(['auth','role:admin'])->name('admin.dashboard');

Route::get('/medecin', function () {
    return view('dashboards.medecin');
})->middleware(['auth','role:medecin'])->name('medecin.dashboard');

Route::get('/patient', function () {
    return view('dashboards.patient');
})->middleware(['auth','role:patient'])->name('patient.dashboard');

// Page de login
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('auth.login');




