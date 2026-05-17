<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EtudiantController;
use App\Http\Controllers\NoteController;
use App\Http\Controllers\StatistiqueController;
use App\Http\Controllers\AdminProfileController;
use App\Http\Controllers\NotificationController;


// ── Racine ────────────────────────────────────────────────
Route::get('/', function () {
    return redirect()->route('dashboard');
});

// ── Dashboard ─────────────────────────────────────────────
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->name('dashboard');

// ── Étudiants ─────────────────────────────────────────────
Route::get('/etudiants/recherche', [EtudiantController::class, 'recherche'])
    ->name('etudiants.recherche');

Route::resource('etudiants', EtudiantController::class);

// ── Notes ─────────────────────────────────────────────────
Route::get('/notes', [NoteController::class, 'index'])
    ->name('notes.index');

Route::get('/etudiants/{etudiant}/notes/create', [NoteController::class, 'create'])
    ->name('notes.create');

Route::post('/notes', [NoteController::class, 'store'])
    ->name('notes.store');

Route::get('/notes/{note}/edit', [NoteController::class, 'edit'])
    ->name('notes.edit');

Route::put('/notes/{note}', [NoteController::class, 'update'])
    ->name('notes.update');

Route::delete('/notes/{note}', [NoteController::class, 'destroy'])
    ->name('notes.destroy');

// ── Statistiques ──────────────────────────────────────────
Route::get('/statistiques', [StatistiqueController::class, 'index'])
    ->name('statistiques');


// Profil Admin
Route::get('/admin/profile',          [AdminProfileController::class, 'edit'])->name('admin.profile');
Route::post('/admin/profile/update',  [AdminProfileController::class, 'update'])->name('admin.profile.update');
Route::post('/admin/photo/upload',    [AdminProfileController::class, 'uploadPhoto'])->name('admin.photo.upload');
Route::delete('/admin/photo/delete',  [AdminProfileController::class, 'deletePhoto'])->name('admin.photo.delete');


// Notifications
Route::post('/notifications/{notification}/lue',   [NotificationController::class, 'marquerLue'])->name('notifications.lue');
Route::post('/notifications/toutes-lues',          [NotificationController::class, 'marquerToutesLues'])->name('notifications.toutesLues');
Route::delete('/notifications/{notification}',     [NotificationController::class, 'supprimer'])->name('notifications.supprimer');
Route::delete('/notifications',                    [NotificationController::class, 'supprimerToutes'])->name('notifications.supprimerToutes');