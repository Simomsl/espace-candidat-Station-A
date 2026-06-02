<?php

use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\CandidateController;
use App\Http\Controllers\Admin\TrainingController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Candidate\CandidateDashboardController;
use App\Http\Controllers\Candidate\DocumentController;
use App\Http\Controllers\Candidate\MessageController;
use App\Http\Controllers\Candidate\ProjectController;
use App\Http\Controllers\LocaleController;
use App\Http\Controllers\ProgramController;
use App\Http\Controllers\PublicController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public Portal Routes
|--------------------------------------------------------------------------
*/
Route::get('/', [PublicController::class, 'home'])->name('home');
Route::get('/about', [PublicController::class, 'about'])->name('about');
Route::get('/programs', [ProgramController::class, 'index'])->name('programs.index');
Route::get('/lang/{locale}', [LocaleController::class, 'switch'])->name('lang.switch');

/*
|--------------------------------------------------------------------------
| QR Code Attendance Routes (Public — scan par téléphone)
|--------------------------------------------------------------------------
*/
Route::get('/scan/{token}', [AttendanceController::class, 'scan'])->name('attendance.scan');
Route::post('/scan/{token}', [AttendanceController::class, 'confirm'])->name('attendance.confirm');

/*
|--------------------------------------------------------------------------
| Authentication Routes (Guests only)
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

/*
|--------------------------------------------------------------------------
| Authenticated Shared Routes
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});

/*
|--------------------------------------------------------------------------
| Candidate Workspace Routes (Protected by Auth)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    // General overview & profile updates
    Route::get('/dashboard', [CandidateDashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard/programs', [CandidateDashboardController::class, 'programs'])->name('candidate.programs');
    Route::get('/dashboard/candidature', [CandidateDashboardController::class, 'candidatureStatus'])->name('candidate.candidature');
    Route::get('/dashboard/feedback', [CandidateDashboardController::class, 'feedback'])->name('candidate.feedback');
    Route::get('/dashboard/profile', [CandidateDashboardController::class, 'profile'])->name('candidate.profile');
    Route::put('/dashboard/profile', [CandidateDashboardController::class, 'updateProfile'])->name('candidate.profile.update');

    // Supporting documents uploads
    Route::get('/dashboard/documents', [DocumentController::class, 'index'])->name('candidate.documents.index');
    Route::post('/dashboard/documents', [DocumentController::class, 'store'])->name('candidate.documents.store');
    Route::delete('/dashboard/documents/{document}', [DocumentController::class, 'destroy'])->name('candidate.documents.destroy');

    // Direct discussions & chat messaging
    Route::get('/dashboard/messages', [MessageController::class, 'index'])->name('candidate.messages.index');
    Route::post('/dashboard/messages', [MessageController::class, 'store'])->name('candidate.messages.store');

    // Project creation & submission (Unified under ProjectController)
    Route::get('/dashboard/mon-projet', [ProjectController::class, 'create'])->name('candidate.project.create');
    Route::post('/dashboard/mon-projet/sauvegarder', [ProjectController::class, 'store'])->name('candidate.project.store');
    Route::get('/dashboard/mon-projet/imprimer', [ProjectController::class, 'printProject'])->name('candidate.project.print');
    Route::get('/dashboard/mon-projet/telecharger', [ProjectController::class, 'download'])
    ->name('candidate.project.download');

    // Mes Formations — Suivi des présences aux formations en présentiel
    Route::get('/dashboard/mes-formations', [CandidateDashboardController::class, 'mesFormations'])->name('candidate.formations');
});

/*
|--------------------------------------------------------------------------
| Admin Management Panel (Protected by Auth & Admin Role Middleware)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'admin'])->group(function () {
    // Admin dashboard metrics & analytical reports
    Route::get('/admin/dashboard', [AdminDashboardController::class, 'index'])->name('admin.dashboard');
    Route::get('/admin/statistics', [AdminDashboardController::class, 'statistics'])->name('admin.statistics');

    // Candidates repository & detailed profile reviews
    Route::get('/admin/candidates', [CandidateController::class, 'index'])->name('admin.candidates.index');
    Route::get('/admin/candidates/{candidate}', [CandidateController::class, 'show'])->name('admin.candidates.show');
    Route::put('/admin/candidates/{candidate}/status', [CandidateController::class, 'updateStatus'])->name('admin.candidates.updateStatus');
    Route::post('/admin/candidates/{candidate}/feedback', [CandidateController::class, 'storeFeedback'])->name('admin.candidates.storeFeedback');
    Route::post('/admin/candidates/{candidate}/message', [CandidateController::class, 'sendMessage'])->name('admin.candidates.sendMessage');

    // Candidatures review & modification (Secured inside Admin group)
    Route::get('/admin/candidature/{id}/edit', [AdminDashboardController::class, 'editCandidature'])->name('admin.candidature.edit');
    Route::get('/admin/candidature/{id}/preview', [AdminDashboardController::class, 'previewCandidature'])->name('admin.candidature.preview');
    Route::put('/admin/candidature/{id}/update', [AdminDashboardController::class, 'updateCandidature'])->name('admin.candidature.update');
    Route::post('/admin/candidates/{id}/affecter-programme', [AdminDashboardController::class, 'affecterProgramme'])->name('admin.candidatures.affecter');

    // Admin Programs CRUD operations
    Route::post('/programs', [ProgramController::class, 'store'])->name('programs.store');
    Route::put('/programs/{program}', [ProgramController::class, 'update'])->name('programs.update');
    Route::delete('/programs/{program}', [ProgramController::class, 'destroy'])->name('programs.destroy');

    // Admin Trainings & QR Code Sessions Management
    Route::get('/admin/trainings', [TrainingController::class, 'index'])->name('admin.trainings.index');
    Route::get('/admin/trainings/create', [TrainingController::class, 'create'])->name('admin.trainings.create');
    Route::post('/admin/trainings', [TrainingController::class, 'store'])->name('admin.trainings.store');
    Route::get('/admin/trainings/{training}', [TrainingController::class, 'show'])->name('admin.trainings.show');
    Route::delete('/admin/trainings/{training}', [TrainingController::class, 'destroy'])->name('admin.trainings.destroy');

    // Admin Training Assignment
    Route::get('/admin/trainings/{training}/assign', [TrainingController::class, 'assignForm'])->name('admin.trainings.assign.form');
    Route::post('/admin/trainings/{training}/assign', [TrainingController::class, 'assign'])->name('admin.trainings.assign');
    Route::get('/admin/trainings/{training}/qrcodes', [TrainingController::class, 'qrcodes'])->name('admin.trainings.qrcodes');
});
