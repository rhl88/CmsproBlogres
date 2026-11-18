<?php

namespace App\Apps\CmsproBlogres\Tests\Feature;

use App\Apps\CmsproBlogres\Models\Category;
use App\Apps\CmsproBlogres\Models\Resource;
use App\Apps\CmsproBlogres\Tests\TestCase;
use Illuminate\Support\Facades\Schema;

/**
 * 建站资源功能测试
 *
 * 覆盖：迁移建表、前台首页/分类/详情、下载跳转统计、下架不可见、后台 CRUD。
 */
class ResourceTest extends TestCase
{
    public function test_迁移创建分类与资源表(): void
    {
        $this->assertTrue(Schema::hasTable('app_cmspro_blogres_categories'));
        $this->assertTrue(Schema::hasTable('app_cmspro_blogres_resources'));
        $this->assertTrue(Schema::hasColumns('app_cmspro_blogres_resources', [
            'id', 'category_id', 'title', 'description', 'cover', 'demo_url',
            'download_url', 'file_path', 'version', 'license', 'author_name',
            'author_url', 'tags', 'download_count', 'view_count',
            'is_recommend', 'sort', 'status', 'create_time', 'update_time',
        ]));
    }

    public function test_前台首页展示上架资源(): void
    {
        $category = $this->createCategory(['name' => '主题模板']);
        $this->createResource(['title' => 'Argon 主题', 'category_id' => $category->id]);

        $response = $this->get($this->homeUrl(''));

        $response->assertOk();
        $response->assertSee('Argon 主题');
        $response->assertSee('主题模板');
    }

    public function test_前台首页隐藏下架资源(): void
    {
        $this->createResource(['title' => '已上架资源']);
        $this->createResource(['title' => '已下架资源', 'status' => Resource::STATUS_OFF]);

        $response = $this->get($this->homeUrl(''));

        $response->assertOk();
        $response->assertSee('已上架资源');
        $response->assertDontSee('已下架资源');
    }

    public function test_首页展示推荐资源(): void
    {
        $this->createResource(['title' => '普通资源']);
        $this->createResource(['title' => '推荐资源', 'is_recommend' => 1]);

        $response = $this->get($this->homeUrl(''));

        $response->assertOk();
        $response->assertSee('推荐资源');
    }

    public function test_分类页仅展示该分类资源(): void
    {
        $themes = $this->createCategory(['name' => '主题模板', 'slug' => 'themes']);
        $plugins = $this->createCategory(['name' => '插件扩展', 'slug' => 'plugins']);
        $this->createResource(['title' => '属于主题的资源', 'category_id' => $themes->id]);
        $this->createResource(['title' => '属于插件的资源', 'category_id' => $plugins->id]);

        $response = $this->get($this->homeUrl('category/themes'));

        $response->assertOk();
        $response->assertSee('属于主题的资源');
        $response->assertDontSee('属于插件的资源');
    }

    public function test_不存在的分类不可访问(): void
    {
        $response = $this->get($this->homeUrl('category/not-exist'));

        $response->assertOk();
        $response->assertDontSee('获取资源');
    }

    public function test_详情页展示资源信息并累加浏览量(): void
    {
        $category = $this->createCategory(['name' => '主题模板']);
        $resource = $this->createResource([
            'title' => '详情资源',
            'category_id' => $category->id,
            'version' => '2.0',
            'license' => 'MIT',
            'author_name' => '某作者',
            'tags' => '响应式,免费',
        ]);

        $response = $this->get($this->homeUrl('resources/' . $resource->id));

        $response->assertOk();
        $response->assertSee('详情资源');
        $response->assertSee('2.0');
        $response->assertSee('MIT');
        $response->assertSee('某作者');
        $response->assertSee('响应式');
        $this->assertSame(1, $resource->fresh()->view_count);
    }

    public function test_下架资源的详情页不可见(): void
    {
        $resource = $this->createResource([
            'title' => '下架资源标题',
            'status' => Resource::STATUS_OFF,
        ]);

        $response = $this->get($this->homeUrl('resources/' . $resource->id));
        $response->assertOk();
        $response->assertDontSee('下架资源标题');
    }

    public function test_下载路由跳转到外链并累加下载次数(): void
    {
        $resource = $this->createResource(['download_url' => 'https://example.com/file.zip']);

        $response = $this->get($this->homeUrl('resources/' . $resource->id . '/download'));

        $response->assertStatus(302);
        $response->assertRedirect('https://example.com/file.zip');
        $this->assertSame(1, $resource->fresh()->download_count);
    }

    public function test_下载优先使用本站文件(): void
    {
        $resource = $this->createResource([
            'file_path' => '/uploads/cmspro.blogres/2026/09/21/local.zip',
            'download_url' => 'https://example.com/file.zip',
        ]);

        $response = $this->get($this->homeUrl('resources/' . $resource->id . '/download'));

        $response->assertStatus(302);
        $this->assertStringContainsString('local.zip', $response->headers->get('Location'));
    }

    public function test_无下载地址的资源下载不可访问(): void
    {
        $resource = $this->createResource([
            'download_url' => null,
            'file_path' => null,
            'demo_url' => null,
        ]);

        $this->getJson($this->homeUrl('resources/' . $resource->id . '/download'))->assertStatus(404);
    }

    public function test_后台资源列表接口返回分页数据(): void
    {
        $this->loginAsAdmin();
        $this->createResource(['title' => '后台资源一']);
        $this->createResource(['title' => '后台资源二']);

        $response = $this->getJson('/admin/cmspro/blogres/resources/api/list');

        $response->assertOk();
        $response->assertJsonPath('code', 0);
        $this->assertSame(2, $response->json('data.pagination.total'));
    }

    public function test_后台新增资源(): void
    {
        $this->loginAsAdmin();
        $category = $this->createCategory();

        $response = $this->postJson('/admin/cmspro/blogres/resources/api/store', [
            'title' => '新增资源',
            'description' => '新增资源简介',
            'category_id' => $category->id,
            'download_url' => 'https://example.com/dl',
            'is_recommend' => 1,
            'status' => 1,
        ]);

        $response->assertOk();
        $response->assertJsonPath('code', 0);
        $this->assertDatabaseHas('app_cmspro_blogres_resources', [
            'title' => '新增资源',
            'category_id' => $category->id,
            'is_recommend' => 1,
        ]);
    }

    public function test_后台新增资源校验标题必填(): void
    {
        $this->loginAsAdmin();

        $this->postJson('/admin/cmspro/blogres/resources/api/store', ['title' => ''])->assertStatus(422);
    }

    public function test_后台拒绝_javascript_协议的下载地址(): void
    {
        $this->loginAsAdmin();

        $response = $this->postJson('/admin/cmspro/blogres/resources/api/store', [
            'title' => '危险资源',
            'download_url' => 'javascript:alert(1)',
        ]);

        $response->assertStatus(422);
    }

    public function test_后台更新与删除资源(): void
    {
        $this->loginAsAdmin();
        $resource = $this->createResource(['title' => '旧标题']);

        $update = $this->putJson('/admin/cmspro/blogres/resources/api/update/' . $resource->id, [
            'title' => '新标题',
            'status' => 0,
        ]);
        $update->assertOk();
        $this->assertDatabaseHas('app_cmspro_blogres_resources', [
            'id' => $resource->id, 'title' => '新标题', 'status' => 0,
        ]);

        $delete = $this->deleteJson('/admin/cmspro/blogres/resources/api/destroy/' . $resource->id);
        $delete->assertOk();
        $this->assertDatabaseMissing('app_cmspro_blogres_resources', ['id' => $resource->id]);
    }

    public function test_后台切换资源上下架(): void
    {
        $this->loginAsAdmin();
        $resource = $this->createResource(['status' => Resource::STATUS_ON]);

        $response = $this->postJson('/admin/cmspro/blogres/resources/api/status/' . $resource->id, ['status' => 0]);

        $response->assertOk();
        $this->assertDatabaseHas('app_cmspro_blogres_resources', [
            'id' => $resource->id, 'status' => Resource::STATUS_OFF,
        ]);
    }

    public function test_后台分类增删改查(): void
    {
        $this->loginAsAdmin();

        // 新增
        $store = $this->postJson('/admin/cmspro/blogres/categories/api/store', [
            'name' => '新分类', 'slug' => 'newcat', 'sort' => 3, 'status' => 1,
        ]);
        $store->assertOk();
        $this->assertDatabaseHas('app_cmspro_blogres_categories', ['slug' => 'newcat']);

        // 别名重复被拒
        $dup = $this->postJson('/admin/cmspro/blogres/categories/api/store', [
            'name' => '重复分类', 'slug' => 'newcat',
        ]);
        $dup->assertOk();
        $dup->assertJsonPath('code', 400);

        // 更新
        $category = Category::where('slug', 'newcat')->first();
        $this->putJson('/admin/cmspro/blogres/categories/api/update/' . $category->id, [
            'name' => '改名分类', 'slug' => 'newcat',
        ])->assertOk();
        $this->assertDatabaseHas('app_cmspro_blogres_categories', ['id' => $category->id, 'name' => '改名分类']);
    }

    public function test_分类下有资源时拒绝删除(): void
    {
        $this->loginAsAdmin();
        $category = $this->createCategory();
        $this->createResource(['category_id' => $category->id]);

        $response = $this->deleteJson('/admin/cmspro/blogres/categories/api/destroy/' . $category->id);

        $response->assertOk();
        $response->assertJsonPath('code', 400);
        $this->assertDatabaseHas('app_cmspro_blogres_categories', ['id' => $category->id]);
    }

    public function test_后台页面可访问(): void
    {
        $this->loginAsAdmin();

        $this->get('/admin/cmspro/blogres/resources')->assertOk();
        $this->get('/admin/cmspro/blogres/resources/form')->assertOk();
        $this->get('/admin/cmspro/blogres/categories')->assertOk();
        $this->get('/admin/cmspro/blogres/categories/form')->assertOk();
        $this->get('/admin/cmspro/blogres/settings')->assertOk();
    }

    public function test_后台接口未登录时拒绝访问(): void
    {
        $this->getJson('/admin/cmspro/blogres/resources/api/list')->assertStatus(401);
    }

    public function test_模型作用域与标签解析(): void
    {
        $rec = $this->createResource(['title' => '推荐', 'is_recommend' => 1, 'sort' => 5]);
        $off = $this->createResource(['title' => '下架', 'status' => Resource::STATUS_OFF]);
        $plain = $this->createResource(['title' => '普通', 'sort' => 1]);

        $titles = Resource::active()->ordered()->pluck('title')->all();

        // 下架的排除；推荐优先于普通（即便 sort 更大）
        $this->assertSame(['推荐', '普通'], $titles);

        $tagged = $this->createResource(['tags' => 'a, b ,,c']);
        $this->assertSame(['a', 'b', 'c'], $tagged->tag_list);
    }
}