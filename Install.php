<?php

namespace App\Apps\CmsproBlogres;

use App\Models\ConfigGroup;
use App\Models\ConfigItem;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;

/**
 * CmsproBlogres 应用安装器
 *
 * 职责：
 * - install()：首次安装时执行迁移兜底 + 同步默认配置 + 写入默认资源分类
 * - upgrade()：升级时以 manifest.json 为基准做三向同步
 * - uninstall()：回滚迁移 + 清理配置数据与缓存
 */
class Install
{
    /**
     * 应用 ID（与 manifest.json 的 id 字段一致）
     */
    private const APP_ID = 'cmspro.blogres';

    /**
     * 安装时执行
     */
    public function install(): void
    {
        $this->runMigrations();
        $this->seedDefaultConfigs();
        $this->seedDefaultCategories();
    }

    /**
     * 卸载时执行
     */
    public function uninstall(): void
    {
        $this->rollbackMigrations();
        $this->removeConfigs();
        Cache::flush();
    }

    /**
     * 升级时执行
     *
     * @param string $fromVersion 升级前版本号
     * @param string $toVersion   升级后版本号
     */
    public function upgrade(string $fromVersion, string $toVersion): void
    {
        $this->runMigrations();
        $this->seedDefaultConfigs();
    }

    /**
     * 迁移兜底：直接 require 迁移文件并调用 up()
     */
    protected function runMigrations(): void
    {
        $migrationsPath = __DIR__ . '/Migrations';
        $migrationFiles = glob($migrationsPath . '/*.php');

        foreach ($migrationFiles as $file) {
            $migrationName = pathinfo($file, PATHINFO_FILENAME);

            if (DB::table('migrations')->where('migration', $migrationName)->exists()) {
                continue;
            }

            $migration = require $file;
            if (method_exists($migration, 'up')) {
                try {
                    $migration->up();

                    DB::table('migrations')->insert([
                        'migration' => $migrationName,
                        'batch' => DB::table('migrations')->max('batch') + 1,
                    ]);
                } catch (\Throwable $e) {
                    Log::error('CmsproBlogres 迁移执行失败', [
                        'file' => basename($file),
                        'error' => $e->getMessage(),
                    ]);
                }
            }
        }
    }

    /**
     * 迁移回滚兜底：逆序 require 迁移文件并调用 down()
     */
    protected function rollbackMigrations(): void
    {
        $migrationsPath = __DIR__ . '/Migrations';
        $migrationFiles = glob($migrationsPath . '/*.php');

        foreach (array_reverse($migrationFiles) as $file) {
            $migrationName = pathinfo($file, PATHINFO_FILENAME);

            if (!DB::table('migrations')->where('migration', $migrationName)->exists()) {
                continue;
            }

            $migration = require $file;
            if (method_exists($migration, 'down')) {
                try {
                    $migration->down();
                    DB::table('migrations')->where('migration', $migrationName)->delete();
                } catch (\Throwable $e) {
                    Log::error('CmsproBlogres 迁移回滚失败', [
                        'file' => basename($file),
                        'error' => $e->getMessage(),
                    ]);
                }
            }
        }
    }

    /**
     * 写入默认资源分类种子数据
     *
     * 仅当分类表为空时写入。
     */
    protected function seedDefaultCategories(): void
    {
        $table = 'app_cmspro_blogres_categories';
        if (!Schema::hasTable($table)) {
            return;
        }

        if (DB::table($table)->count() > 0) {
            return;
        }

        $categories = [
            ['name' => '主题模板', 'slug' => 'themes', 'icon' => 'fa fa-paint-brush', 'description' => '博客主题与模板', 'sort' => 1],
            ['name' => '插件扩展', 'slug' => 'plugins', 'icon' => 'fa fa-plug', 'description' => '功能插件与扩展', 'sort' => 2],
            ['name' => '建站服务商', 'slug' => 'providers', 'icon' => 'fa fa-server', 'description' => '云服务器、域名与托管服务', 'sort' => 3],
            ['name' => '设计素材', 'slug' => 'assets', 'icon' => 'fa fa-picture-o', 'description' => '图标、字体与图片素材', 'sort' => 4],
            ['name' => '建站工具', 'slug' => 'tools', 'icon' => 'fa fa-wrench', 'description' => '部署、备份与运维工具', 'sort' => 5],
        ];

        foreach ($categories as $category) {
            DB::table($table)->insert([
                'name' => $category['name'],
                'slug' => $category['slug'],
                'icon' => $category['icon'],
                'description' => $category['description'],
                'sort' => $category['sort'],
                'status' => 1,
                'create_time' => now(),
                'update_time' => now(),
            ]);
        }
    }

    /**
     * 从 manifest.json 同步配置到数据库
     */
    protected function seedDefaultConfigs(): void
    {
        $manifest = $this->readManifest();
        if ($manifest === null) {
            return;
        }

        $configGroups = $manifest['config_groups'] ?? [];
        $manifestCodes = [];

        foreach ($configGroups as $groupDef) {
            $group = $this->upsertConfigGroup($groupDef);
            foreach ($groupDef['items'] as $index => $item) {
                $fullCode = $this->buildItemCode($item['name']);
                $manifestCodes[] = $fullCode;
                $this->upsertConfigItem($group->id, $item, $fullCode, $index);
            }
        }

        $this->cleanupOrphanItems($manifestCodes);
        $this->cleanupOrphanGroups();
    }

    /**
     * 读取并解析 manifest.json
     *
     * @return array<string,mixed>|null
     */
    protected function readManifest(): ?array
    {
        $manifestPath = __DIR__ . '/manifest.json';
        if (!file_exists($manifestPath)) {
            Log::warning('CmsproBlogres 安装失败：manifest.json 不存在', ['path' => $manifestPath]);
            return null;
        }

        $decoded = json_decode(file_get_contents($manifestPath), true);
        if (!is_array($decoded)) {
            Log::error('CmsproBlogres 安装失败：manifest.json 解析失败', ['path' => $manifestPath]);
            return null;
        }

        return $decoded;
    }

    /**
     * 创建或更新配置组
     *
     * @param array<string,mixed> $groupDef
     * @return ConfigGroup
     */
    protected function upsertConfigGroup(array $groupDef): ConfigGroup
    {
        return ConfigGroup::updateOrCreate(
            ['code' => $this->buildGroupCode($groupDef['name'])],
            [
                'name' => $groupDef['title'],
                'app_id' => self::APP_ID,
                'sort' => 0,
                'status' => 1,
            ]
        );
    }

    /**
     * 创建或更新单个配置项（不覆盖用户已设置的值）
     *
     * @param int                 $groupId
     * @param array<string,mixed> $item
     * @param string              $code
     * @param int                 $sort
     */
    protected function upsertConfigItem(int $groupId, array $item, string $code, int $sort): void
    {
        $existing = ConfigItem::where('code', $code)->first();

        if ($existing) {
            $existing->update([
                'group_id' => $groupId,
                'name' => $item['title'],
                'type' => $item['type'] ?? 'text',
                'tips' => $item['tips'] ?? '',
                'sort' => $sort,
                'status' => 1,
            ]);
            return;
        }

        ConfigItem::create([
            'code' => $code,
            'group_id' => $groupId,
            'name' => $item['title'],
            'type' => $item['type'] ?? 'text',
            'value' => $item['value'] ?? '',
            'tips' => $item['tips'] ?? '',
            'sort' => $sort,
            'status' => 1,
        ]);
    }

    /**
     * 清理 manifest 中已删除的配置项
     *
     * @param array<int,string> $manifestCodes
     */
    protected function cleanupOrphanItems(array $manifestCodes): void
    {
        $appId = str_replace('.', '_', self::APP_ID);
        ConfigItem::where('code', 'like', 'app_' . $appId . '_%')
            ->whereNotIn('code', $manifestCodes)
            ->delete();
    }

    /**
     * 清理 manifest 中已删除的配置组
     */
    protected function cleanupOrphanGroups(): void
    {
        ConfigGroup::where('app_id', self::APP_ID)
            ->whereDoesntHave('items')
            ->delete();
    }

    /**
     * 卸载时全量清理本应用的配置组和配置项
     */
    protected function removeConfigs(): void
    {
        $groupIds = ConfigGroup::where('app_id', self::APP_ID)->pluck('id')->all();

        if (!empty($groupIds)) {
            ConfigItem::whereIn('group_id', $groupIds)->delete();
        }

        ConfigGroup::where('app_id', self::APP_ID)->delete();
    }

    /**
     * 构建配置组 code
     *
     * @param string $groupName
     * @return string
     */
    protected function buildGroupCode(string $groupName): string
    {
        $appId = str_replace('.', '_', self::APP_ID);
        return 'app_' . $appId . '_' . $groupName;
    }

    /**
     * 构建配置项 code
     *
     * @param string $itemName
     * @return string
     */
    protected function buildItemCode(string $itemName): string
    {
        $appId = str_replace('.', '_', self::APP_ID);
        return 'app_' . $appId . '_' . $itemName;
    }
}