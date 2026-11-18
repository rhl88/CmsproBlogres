<?php

/**
 * CmsproBlogres 后台路由
 *
 * 由 ServiceProvider::registerRoutes() 加载，统一前缀 /admin/cmspro/blogres，
 * 使用 web + auth:admin + permission:admin 中间件。
 *
 * 路由清单：
 * - 资源管理：GET /resources（列表页）、GET /resources/form（表单页）、/resources/api/*（API）
 * - 分类管理：GET /categories（列表页）、GET /categories/form（表单页）、/categories/api/*（API）
 * - 设置：GET/POST /settings
 */

use App\Apps\CmsproBlogres\Controllers\Admin\CategoryController;
use App\Apps\CmsproBlogres\Controllers\Admin\ResourceController;
use App\Apps\CmsproBlogres\Controllers\Admin\SettingController;
use Illuminate\Support\Facades\Route;

// 资源管理
Route::get('resources', [ResourceController::class, 'index'])->name('blogres.admin.resources.index');
Route::get('resources/form', [ResourceController::class, 'form'])->name('blogres.admin.resources.form');
Route::prefix('resources/api')->group(function () {
    Route::get('list', [ResourceController::class, 'list'])->name('blogres.admin.resources.list');
    Route::get('{id}', [ResourceController::class, 'show'])->where('id', '[0-9]+')->name('blogres.admin.resources.show');
    Route::post('store', [ResourceController::class, 'store'])->name('blogres.admin.resources.store');
    Route::put('update/{id}', [ResourceController::class, 'update'])->where('id', '[0-9]+')->name('blogres.admin.resources.update');
    Route::delete('destroy/{id}', [ResourceController::class, 'destroy'])->where('id', '[0-9]+')->name('blogres.admin.resources.destroy');
    Route::post('status/{id}', [ResourceController::class, 'changeStatus'])->where('id', '[0-9]+')->name('blogres.admin.resources.status');
});

// 分类管理
Route::get('categories', [CategoryController::class, 'index'])->name('blogres.admin.categories.index');
Route::get('categories/form', [CategoryController::class, 'form'])->name('blogres.admin.categories.form');
Route::prefix('categories/api')->group(function () {
    Route::get('list', [CategoryController::class, 'list'])->name('blogres.admin.categories.list');
    Route::get('{id}', [CategoryController::class, 'show'])->where('id', '[0-9]+')->name('blogres.admin.categories.show');
    Route::post('store', [CategoryController::class, 'store'])->name('blogres.admin.categories.store');
    Route::put('update/{id}', [CategoryController::class, 'update'])->where('id', '[0-9]+')->name('blogres.admin.categories.update');
    Route::delete('destroy/{id}', [CategoryController::class, 'destroy'])->where('id', '[0-9]+')->name('blogres.admin.categories.destroy');
});

// 设置
Route::get('settings', [SettingController::class, 'index'])->name('blogres.admin.settings');
Route::post('settings', [SettingController::class, 'save']);