<?php

namespace App\Apps\CmsproBlogres\Controllers\Home;

use App\Apps\CmsproBlogres\Models\Category;
use App\Apps\CmsproBlogres\Models\Resource;
use App\Models\ConfigItem;
use App\Services\HookManager;
use Illuminate\Http\RedirectResponse;
use Illuminate\Routing\Controller;
use Illuminate\View\View;

/**
 * 建站资源前端控制器
 *
 * 提供资源首页、分类列表、资源详情与下载跳转。
 * 路由：GET /、GET /category/{slug}、GET /resources/{id}、GET /resources/{id}/download
 */
class ResourceController extends Controller
{
    /**
     * 资源频道首页
     *
     * 包含分类导航、推荐资源与最新资源。
     *
     * @return View
     */
    public function index(): View
    {
        $categories = Category::enabled()->ordered()->get();

        $recommendCount = (int) $this->configValue('recommend_count', 6);
        $recommendResources = $recommendCount > 0
            ? Resource::active()->with('category')->where('is_recommend', 1)
                ->ordered()->limit($recommendCount)->get()
            : collect();

        $pageSize = $this->pageSize();
        $resources = Resource::active()->with('category')->ordered()->paginate($pageSize)->withQueryString();

        return view('cmspro.blogres::Home.index', [
            'categories' => $categories,
            'recommendResources' => $recommendResources,
            'resources' => $resources,
            'currentCategory' => null,
        ]);
    }

    /**
     * 分类资源列表
     *
     * @param string $slug 分类别名
     * @return View
     */
    public function category(string $slug): View
    {
        $category = Category::enabled()->where('slug', $slug)->first();

        if ($category === null) {
            abort(404);
        }

        $categories = Category::enabled()->ordered()->get();
        $pageSize = $this->pageSize();

        $resources = Resource::active()
            ->with('category')
            ->where('category_id', $category->id)
            ->ordered()
            ->paginate($pageSize)
            ->withQueryString();

        return view('cmspro.blogres::Home.index', [
            'categories' => $categories,
            'recommendResources' => collect(),
            'resources' => $resources,
            'currentCategory' => $category,
        ]);
    }

    /**
     * 资源详情
     *
     * @param mixed $id 资源ID（路由参数为字符串）
     * @return View
     */
    public function show($id): View
    {
        $resource = Resource::active()->with('category')->find($id);

        if ($resource === null) {
            abort(404);
        }

        // 累加浏览次数
        $resource->increment('view_count');

        // 同分类推荐
        $related = Resource::active()
            ->where('category_id', $resource->category_id)
            ->where('id', '!=', $resource->id)
            ->ordered()
            ->limit(6)
            ->get();

        return view('cmspro.blogres::Home.detail', [
            'resource' => $resource,
            'related' => $related,
        ]);
    }

    /**
     * 下载跳转
     *
     * 累加下载次数后跳转到资源地址：优先本站文件，其次外链下载地址，最后演示地址。
     * 使用 302 临时跳转，保持资源归属方为外部站点。
     *
     * @param mixed $id 资源ID（路由参数为字符串）
     * @return RedirectResponse
     */
    public function download($id): RedirectResponse
    {
        $resource = Resource::active()->find($id);

        if ($resource === null) {
            abort(404);
        }

        $target = $resource->file_path ?: ($resource->download_url ?: $resource->demo_url);

        if (empty($target)) {
            abort(404);
        }

        $resource->increment('download_count');

        // 触发钩子（统计或限流扩展点）
        try {
            $hooks = app(HookManager::class);
            $hooks->doAction('blogres.after_download', ['resource_id' => $resource->id]);
        } catch (\Throwable $e) {
            // 钩子异常不影响跳转
        }

        // 本站文件为相对路径，需转为绝对 URL；外部地址直接跳转
        if (!preg_match('#^https?://#i', $target)) {
            return redirect()->away(url($target), 302);
        }

        return redirect()->away($target, 302);
    }

    /**
     * 读取每页数量配置
     *
     * @return int
     */
    protected function pageSize(): int
    {
        $pageSize = (int) $this->configValue('page_size', 12);

        return $pageSize > 0 ? $pageSize : 12;
    }

    /**
     * 读取应用配置项
     *
     * @param string $name    配置项 name
     * @param mixed  $default 默认值
     * @return string 配置值
     */
    protected function configValue(string $name, mixed $default = ''): string
    {
        try {
            $value = ConfigItem::where('code', 'app_cmspro_blogres_' . $name)->value('value');
            return (string) ($value ?? $default);
        } catch (\Throwable $e) {
            return (string) $default;
        }
    }
}