<?php

use App\Http\Controllers\ManagementController;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Management Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', [ManagementController::class, 'index'])->name('management.index');

Route::get('user/all', [ManagementController::class, 'all_user'])->name('user.all');
Route::get('user/search', [ManagementController::class, 'search_user'])->name('user.search');

Route::get('user/{id}', [ManagementController::class, 'show_user'])->name('user.show');

Route::get('user/{id}/edit', [ManagementController::class, 'edit_user'])->name('user.edit');
Route::patch('user/{id}/update', [ManagementController::class, 'update_user'])->name('user.update');

Route::get('game-character/all', [ManagementController::class, 'all_game_character'])->name('game-character.all');
Route::get('game-character/{character_name}', [ManagementController::class, 'show_game_character'])->name('game-character.show');

Route::get('game-character/{character_name}/edit', [ManagementController::class, 'edit_game_character'])->name('game-character.edit');
Route::patch('game-character/{character_name}/update', [ManagementController::class, 'update_game_character'])->name('game-character.update');

Route::post('game-character/{character_name}/create', [ManagementController::class, 'create_own_character'])->name('game-own-character.create');

Route::get('game-info/all', [ManagementController::class, 'all_game_info'])->name('game-info.all');
Route::get('game-info/search', [ManagementController::class, 'search_game_info'])->name('game-info.search');

Route::get('game-info/{name}/edit', [ManagementController::class, 'edit_game_info'])->name('game-info.edit');
Route::patch('game-info/{name}/update', [ManagementController::class, 'update_game_info'])->name('game-info.update');

Route::get('chat/all', [ManagementController::class, 'all_chat'])->name('chat.all');
Route::get('chat/{id}', [ManagementController::class, 'show_chat'])->name('chat.show');
Route::get('chat/{id}/edit', [ManagementController::class, 'edit_chat'])->name('chat.edit');
Route::patch('chat/{id}/update', [ManagementController::class, 'update_chat'])->name('chat.update');
Route::delete('chat/{id}/delete', [ManagementController::class, 'delete_chat'])->name('chat.delete');
