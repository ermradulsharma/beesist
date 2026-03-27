<?php

use Illuminate\Support\Facades\Route;
use Modules\Blog\Http\Controllers\BlogController;
use Tabuna\Breadcrumbs\Trail;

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

if (! function_exists('blogRoutes')) {
    function blogRoutes($role)
    {
        Route::group(['as' => 'blog.', 'prefix' => 'blog'], function () use ($role) {
            Route::get('/', [BlogController::class, 'index'])->name('index')->breadcrumbs(function (Trail $trail) use ($role) {
                $trail->parent("{$role}.dashboard")->push(__('Blog Management'), route("{$role}.blog.index"));
            });
            Route::get('/create', [BlogController::class, 'create'])->name('create')->breadcrumbs(function (Trail $trail) use ($role) {
                $trail->parent("{$role}.blog.index")->push(__('Create Post'), route("{$role}.blog.create"));
            });
            Route::post('/store', [BlogController::class, 'store'])->name('store');
            Route::group(['prefix' => '{post}'], function () use ($role) {
                Route::get('/edit', [BlogController::class, 'edit'])->name('edit')->breadcrumbs(function (Trail $trail, $post) use ($role) {
                    $trail->parent("{$role}.blog.index")->push(__('Edit Post'), route("{$role}.blog.edit", $post));
                });
                Route::patch('/update', [BlogController::class, 'update'])->name('update');
                Route::delete('/destroy', [BlogController::class, 'destroy'])->name('destroy');
            });
        });
    }
}

Route::domain(config('app.domain'))->group(function () {
    Route::group(['prefix' => 'admin', 'as' => 'admin.', 'middleware' => 'admin'], function () {
        blogRoutes('admin');
    });

    Route::group(['prefix' => 'manager', 'as' => 'manager.', 'middleware' => 'manager'], function () {
        blogRoutes('manager');
    });

    Route::group(['prefix' => 'owner', 'as' => 'owner.', 'middleware' => 'owner'], function () {
        blogRoutes('owner');
    });

    Route::group(['prefix' => 'agent', 'as' => 'agent.', 'middleware' => 'agent'], function () {
        blogRoutes('agent');
    });
});
