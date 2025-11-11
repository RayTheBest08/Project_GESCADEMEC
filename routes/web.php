<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController; // << Ajoutez cette ligne
use App\Http\Controllers\{
    StudentController, LevelController, EnrollmentController,
    PaymentController, NeedController, ReportController
};


// 1. ROUTES D'AUTHENTIFICATION (Non sécurisées)

// Affiche le formulaire de connexion
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
// Traite la soumission du formulaire
Route::post('/login', [LoginController::class, 'login']);
// Déconnexion
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');


// 2. ROUTES DE L'APPLICATION (Sécurisées)

Route::middleware('auth')->group(function () {
    // La racine de l'application redirige vers la liste des étudiants si l'utilisateur est connecté
    Route::get('/', fn() => redirect()->route('students.index'));

    // Toutes vos routes existantes sont maintenant protégées par le middleware 'auth'
    Route::resource('students', StudentController::class)->only(['index','create','store','show' ,'edit','update','destroy']);
    Route::resource('levels', LevelController::class)->only(['index','create','store']);
    // Inscriptions
    Route::get('enrollments/create', [EnrollmentController::class, 'create'])->name('enrollments.create');
    Route::post('enrollments', [EnrollmentController::class, 'store'])->name('enrollments.store');
    Route::get('enrollments/{enrollment}', [EnrollmentController::class, 'show'])->name('enrollments.show');
    Route::get('enrollments/{enrollment}/receipt', [EnrollmentController::class, 'receipt'])->name('enrollments.receipt');
    // Paiements
    Route::get('payments', [PaymentController::class, 'index'])->name('payments.index');
    Route::post('payments', [PaymentController::class, 'store'])->name('payments.store');
    // BESOINS
    Route::get('needs', [NeedController::class, 'index'])->name('needs.index');
    Route::get('needs/create', [NeedController::class, 'create'])->name('needs.create');
    Route::post('needs', [NeedController::class, 'store'])->name('needs.store');

    // Rapports
    Route::get('reports/levels', [ReportController::class, 'levels'])->name('reports.levels');
    Route::get('reports/balances', [ReportController::class, 'balances'])->name('reports.balances');
});