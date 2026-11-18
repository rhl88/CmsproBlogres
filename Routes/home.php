<?php

/**
 * CmsproBlogres 前端路由
 *
 * 由 ServiceProvider::registerHomeRoutes() 加载，使用 web 中间件。
 * 默认通过 /res/ 路径前缀访问（路径前缀可在后台设置中修改）。
 *
 * 路由清单：
 * - GET  /   资源频道首页
 * - GET  /category/{slug}   分类资源列表
 * - GET  /resources/{id}   资源详情
 * - GET  /resources/{id}/download   下载跳转（统计下载次数）
 */

use App\Apps\CmsproBlogres\Controllers\Home\ResourceController;
use Illuminate\Support\Facades\Route;

Route::get('/', [ResourceController::class, 'index'])->name('blogres.home');
Route::get('category/{slug}', [ResourceController::class, 'category'])
    ->where('slug', '[a-z0-9\-]+')
    ->name('blogres.category');
Route::get('resources/{id}', [ResourceController::class, 'show'])
    ->where('id', '[0-9]+')
    ->name('blogres.resource.show');
Route::get('resources/{id}/download', [ResourceController::class, 'download'])
    ->where('id', '[0-9]+')
    ->name('blogres.resource.download');