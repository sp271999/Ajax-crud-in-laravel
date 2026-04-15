<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PostsController;
use App\Http\Controllers\AjaxController;
use App\Http\Controllers\FileController;
use App\Http\Controllers\CommentController;

Route::get('/posts/{post}/view', [PostsController::class, 'viewPost'])->name('posts.view');





Route::delete('/posts/delete-multiple', [PostsController::class, 'deleteMultiplePosts'])
    ->name('posts.delete-multiple');

/*
|--------------------------------------------------------------------------
| POSTS – MULTIPLE FILE DELETE (must be ABOVE resource route)
|--------------------------------------------------------------------------
*/
// Route::delete('/posts/file/delete-multiple', [PostsController::class, 'deleteMultiple'])
//     ->name('files.delete-multiple');


/*
|--------------------------------------------------------------------------
| POSTS RESOURCE ROUTE
|--------------------------------------------------------------------------
*/
Route::resource('posts', PostsController::class);


/*
|--------------------------------------------------------------------------
| POSTS EXTRA ROUTES
|--------------------------------------------------------------------------
*/

// AJAX list
Route::get('posts-list', [PostsController::class, 'list'])->name('posts.list');

// 🟢 Delete a single file (DO NOT place before resource route!)
Route::delete('posts/file/{file}', [PostsController::class, 'deleteFile'])
    ->name('posts.file.delete');

// File download
Route::get('/posts/file/download/{file}', [PostsController::class, 'downloadFile'])
    ->name('posts.file.download');

    Route::get('/posts/{post}/download-all', [PostsController::class, 'downloadAll'])
     ->name('posts.downloadAll');

    
    Route::post('/comments/store', [CommentController::class, 'store'])
    ->name('comments.store');




/*
|--------------------------------------------------------------------------
| AJAX TEST ROUTES
|--------------------------------------------------------------------------
*/
Route::get('/', [AjaxController::class, 'index']);
Route::get('/get-message', [AjaxController::class, 'getMessage'])->name('get.message');


/*
|--------------------------------------------------------------------------
| CUSTOM POST SHOW (⚠️ remove—it conflicts with resource route)
|--------------------------------------------------------------------------
*/
/*
REMOVE THIS — it overrides the resource show route (posts/{id})
Route::get('/posts/{id}', [PostsController::class, 'show'])->name('posts.view');
*/


/*
|--------------------------------------------------------------------------
| FILE CONTROLLER ROUTES
|--------------------------------------------------------------------------
*/
Route::get('file', [FileController::class, 'index']);
Route::get('list', [FileController::class, 'list']);
Route::post('file', [FileController::class, 'store']);
Route::delete('delete/{id}', [FileController::class, 'delete']);
Route::get('download/{id}', [FileController::class, 'download']);
