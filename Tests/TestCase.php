<?php

namespace App\Apps\CmsproBlogres\Tests;

use App\Apps\CmsproBlogres\Models\Category;
use App\Apps\CmsproBlogres\Models\Resource;
use App\Apps\CmsproBlogres\ServiceProvider;
use App\Models\AdminRole;
use App\Models\AdminUser;
use App\Models\ConfigGroup;
use App\Models\ConfigItem;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase as BaseTestCase;

/**
 * 建站资源应用测试基类
 *
 * 使用 RefreshDatabase 运行系统核心表迁移，再手动加载应用专属迁移
 * 创建 app_cmspro_blogres_* 业务表。
 */
abstract class TestCase extends BaseTestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->runAppMigrations();

        if (!$this->app->providerIsLoaded(ServiceProvider::class)) {
            $this->app->register(ServiceProvider::class);
        }

        app('router')->getRoutes()->refreshNameLookups();

        $this->clearAppData();
    }

    /**
     * 加载应用迁移文件并执行 up()
     */
    protected function runAppMigrations(): void
    {
        $migrationsPath = __DIR__ . '/../Migrations';

        if (!is_dir($migrationsPath)) {
            return;
        }

        foreach (glob($migrationsPath . '/*.php') as $file) {
            $migration = require $file;
            if (method_exists($migration, 'up')) {
                $migration->up();
            }
        }
    }

    /**
     * 清空应用业务数据与配置
     */
    protected function clearAppData(): void
    {
        Resource::query()->delete();
        Category::query()->delete();
        ConfigItem::query()->delete();
        ConfigGroup::query()->delete();
    }

    /**
     * 创建超级管理员并登录 admin guard
     *
     * @return AdminUser
     */
    protected function loginAsAdmin(): AdminUser
    {
        $role = AdminRole::create([
            'name' => '超级管理员',
            'code' => 'super_admin',
            'status' => 1,
        ]);

        $user = AdminUser::create([
            'username' => 'admin',
            'password' => bcrypt('password'),
            'name' => '管理员',
            'status' => 1,
        ]);

        $user->roles()->attach($role->id);

        $this->actingAs($user, 'admin');

        return $user;
    }

    /**
     * 写入应用配置项
     *
     * @param string $name  配置项 name
     * @param string $value 配置值
     */
    protected function setAppConfig(string $name, string $value): void
    {
        $group = ConfigGroup::firstOrCreate(
            ['code' => 'app_cmspro_blogres_blogres'],
            ['name' => '资源频道设置', 'app_id' => 'cmspro.blogres', 'sort' => 0, 'status' => 1]
        );

        ConfigItem::updateOrCreate(
            ['group_id' => $group->id, 'code' => 'app_cmspro_blogres_' . $name],
            ['name' => $name, 'value' => $value, 'type' => 'text', 'status' => 1]
        );
    }

    /**
     * 创建资源分类
     *
     * @param array<string,mixed> $overrides
     * @return Category
     */
    protected function createCategory(array $overrides = []): Category
    {
        return Category::create(array_merge([
            'name' => '主题模板',
            'slug' => 'themes',
            'icon' => 'fa fa-paint-brush',
            'sort' => 1,
            'status' => 1,
        ], $overrides));
    }

    /**
     * 创建资源
     *
     * @param array<string,mixed> $overrides
     * @return Resource
     */
    protected function createResource(array $overrides = []): Resource
    {
        return Resource::create(array_merge([
            'title' => '示例资源',
            'description' => '示例资源简介',
            'download_url' => 'https://example.com/download',
            'status' => Resource::STATUS_ON,
        ], $overrides));
    }

    /**
     * 前端 URL（默认 path 模式前缀 res）
     *
     * @param string $path
     * @return string
     */
    protected function homeUrl(string $path = ''): string
    {
        return '/res/' . ltrim($path, '/');
    }
}