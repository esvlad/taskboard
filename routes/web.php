<?php

use App\Http\Controllers\Boards\Cards\CardController;
use App\Http\Controllers\Boards\SettingsController;
use App\Http\Controllers\Boards\Statuses\StatusController;
use App\Http\Controllers\Cards\Checklists\ChecklistController;
use App\Http\Controllers\Cards\TaskFieldsController;
use App\Http\Controllers\Comments\CommentsController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Files\FileController;
use App\Http\Controllers\Profile\ProfileController;
use App\Http\Controllers\Projects\Boards\BoardController;
use App\Http\Controllers\Projects\Boards\BoardFilesController;
use App\Http\Controllers\Projects\Files\ArchiveController;
use App\Http\Controllers\Projects\Files\ProjectFilesController;
use App\Http\Controllers\Projects\ProjectController;
use App\Http\Controllers\Users\UsersController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('panel')
        : redirect()->route('login');
})->name('home');

Route::middleware('auth')->group(function () {
    Route::get('/panel', [DashboardController::class, 'index'])->name('panel');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/login', [ProfileController::class, 'updateLogin'])->name('profile.login.update');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password.update');

    Route::get('/users', [UsersController::class, 'index'])->name('users.index');
    Route::post('/users', [UsersController::class, 'store'])->name('users.store');
    Route::put('/users/{user}', [UsersController::class, 'update'])->name('users.update');
    Route::delete('/users/{user}', [UsersController::class, 'destroy'])->name('users.destroy');
    Route::patch('/users/{user}/status', [UsersController::class, 'updateStatus'])->name('users.status.update');

    Route::post('/files', [FileController::class, 'store'])->name('files.store');

    Route::post('/comments', [CommentsController::class, 'store'])->name('comments.store');
    Route::put('/comments/{comment}', [CommentsController::class, 'update'])->name('comments.update');
    Route::delete('/comments/{comment}', [CommentsController::class, 'destroy'])->name('comments.destroy');

    Route::get('/projects', [ProjectController::class, 'index'])->name('projects.index');
    Route::post('/projects', [ProjectController::class, 'store'])->name('projects.store');
    Route::get('/projects/{project}', [ProjectController::class, 'show'])->name('projects.show');
    Route::put('/projects/{project}', [ProjectController::class, 'update'])->name('projects.update');
    Route::delete('/projects/{project}', [ProjectController::class, 'destroy'])->name('projects.destroy');
    Route::post('/projects/{project}/participants', [ProjectController::class, 'addParticipant'])->name('projects.participants.store');
    Route::delete('/projects/{project}/participants/{user}', [ProjectController::class, 'removeParticipant'])->name('projects.participants.destroy');

    Route::get('/projects/{project}/files', [ProjectFilesController::class, 'index'])->name('projects.files.index');
    Route::post('/projects/{project}/files/folders', [ProjectFilesController::class, 'storeFolder'])->name('projects.files.folders.store');
    Route::put('/projects/{project}/files/folders/{folder}', [ProjectFilesController::class, 'updateFolder'])->name('projects.files.folders.update');
    Route::put('/projects/{project}/files/folders/{folder}/permissions', [ProjectFilesController::class, 'updateFolderPermissions'])->name('projects.files.folders.permissions.update');
    Route::post('/projects/{project}/files/upload', [ProjectFilesController::class, 'upload'])->name('projects.files.upload');
    Route::post('/projects/{project}/files/{file}/deletion-request', [ProjectFilesController::class, 'storeDeletionRequest'])->name('projects.files.deletion-requests.store');
    Route::patch('/projects/{project}/files/deletion-requests/{deletionRequest}', [ProjectFilesController::class, 'updateDeletionRequest'])->name('projects.files.deletion-requests.update');
    Route::delete('/projects/{project}/files/{file}', [ProjectFilesController::class, 'destroyFile'])->name('projects.files.files.destroy');

    Route::get('/projects/{project}/files/archive', [ArchiveController::class, 'index'])->name('projects.files.archive.index');
    Route::patch('/projects/{project}/files/archive/{file}/restore', [ArchiveController::class, 'restore'])->name('projects.files.archive.restore');

    Route::get('/projects/{project}/boards', [BoardController::class, 'index'])->name('projects.boards.index');
    Route::post('/projects/{project}/boards', [BoardController::class, 'store'])->name('projects.boards.store');
    Route::get('/projects/{project}/boards/{board}', [BoardController::class, 'show'])->name('projects.boards.show');
    Route::put('/projects/{project}/boards/{board}', [BoardController::class, 'update'])->name('projects.boards.update');
    Route::delete('/projects/{project}/boards/{board}', [BoardController::class, 'destroy'])->name('projects.boards.destroy');
    Route::get('/projects/{project}/boards/{board}/files', [BoardFilesController::class, 'index'])->name('projects.boards.files.index');
    Route::post('/projects/{project}/boards/{board}/files/upload', [BoardFilesController::class, 'upload'])->name('projects.boards.files.upload');

    Route::get('/boards/{board}/statuses', [StatusController::class, 'index'])->name('boards.statuses.index');
    Route::post('/boards/{board}/statuses', [StatusController::class, 'store'])->name('boards.statuses.store');
    Route::post('/boards/{board}/statuses/reorder', [StatusController::class, 'reorder'])->name('boards.statuses.reorder');
    Route::put('/boards/{board}/statuses/{status}', [StatusController::class, 'update'])->name('boards.statuses.update');
    Route::delete('/boards/{board}/statuses/{status}', [StatusController::class, 'destroy'])->name('boards.statuses.destroy');

    Route::get('/boards/{board}/cards', [CardController::class, 'index'])->name('boards.cards.index');
    Route::post('/boards/{board}/cards', [CardController::class, 'store'])->name('boards.cards.store');
    Route::post('/boards/{board}/cards/reorder', [CardController::class, 'reorder'])->name('boards.cards.reorder');
    Route::put('/boards/{board}/cards/{card}', [CardController::class, 'update'])->name('boards.cards.update');
    Route::delete('/boards/{board}/cards/{card}', [CardController::class, 'destroy'])->name('boards.cards.destroy');
    Route::post('/boards/{board}/cards/{card}/move', [CardController::class, 'move'])->name('boards.cards.move');

    Route::post('/boards/{board}/cards/{card}/checklists', [ChecklistController::class, 'store'])->name('boards.cards.checklists.store');
    Route::put('/boards/{board}/cards/{card}/checklists/{checklist}', [ChecklistController::class, 'update'])->name('boards.cards.checklists.update');
    Route::delete('/boards/{board}/cards/{card}/checklists/{checklist}', [ChecklistController::class, 'destroy'])->name('boards.cards.checklists.destroy');
    Route::post('/boards/{board}/cards/{card}/checklists/{checklist}/items', [ChecklistController::class, 'storeItem'])->name('boards.cards.checklists.items.store');
    Route::put('/boards/{board}/cards/{card}/checklists/{checklist}/items/{item}', [ChecklistController::class, 'updateItem'])->name('boards.cards.checklists.items.update');
    Route::delete('/boards/{board}/cards/{card}/checklists/{checklist}/items/{item}', [ChecklistController::class, 'destroyItem'])->name('boards.cards.checklists.items.destroy');

    Route::patch('/boards/{board}/cards/{card}/task', [TaskFieldsController::class, 'update'])->name('boards.cards.task.update');
    Route::post('/boards/{board}/cards/{card}/task/start', [TaskFieldsController::class, 'start'])->name('boards.cards.task.start');
    Route::post('/boards/{board}/cards/{card}/task/stop', [TaskFieldsController::class, 'stop'])->name('boards.cards.task.stop');
    Route::post('/boards/{board}/cards/{card}/task/close', [TaskFieldsController::class, 'close'])->name('boards.cards.task.close');

    Route::get('/boards/{board}/settings', [SettingsController::class, 'edit'])->name('boards.settings.edit');
    Route::put('/boards/{board}/settings', [SettingsController::class, 'update'])->name('boards.settings.update');
});
