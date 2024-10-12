<?php

use App\Http\Controllers\GroupController; 
use Illuminate\Support\Facades\Route;
use PHPUnit\Framework\Attributes\Group;

// Route::get('/', function () {
//     return view('welcome');
// });

// Route::get('/', function() {
//     return 'hello';
// });

Route::redirect('/', '/groups', 301);
Route::get('groups', [GroupController::class, 'index']) -> name('index');

Route::post('/groups', [GroupController::class, 'store']) -> name('groups.store');

Route::delete('groups/{group}/delete', [GroupController::class, 'delete']) -> name('group.delete');

