<?php

namespace App\Apps\CmsproBlogres\Controllers\Admin;

use App\Apps\CmsproBlogres\Models\Resource;
use App\Http\Responses\ApiResponse;
use App\Services\HookManager;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\View\View;

/**
 * 建站资源后台控制器
 *
 * 提供资源的列表页、表单页与增删改查 API。
 * 路由前缀：/admin/cmspro/blogres/resources
 */
class ResourceController extends Controller
{
    /**
     * 资源列表页
     *
     * @return View
     */
    public function index(): View
    {
        return view('cmspro.blogres::Admin.resources.index');
    }

    /**
     * 资源表单页（新增/编辑共用，iframe 弹窗）
     *
     * @param Request $request
     * @return View
     */
    public function form(Request $request): View
    {
        $id = $request->input('id');
        $resource = null;

        if (!empty($id)) {
            $resource = Resource::find($id);
        }

        $categories = \App\Apps\CmsproBlogres\Models\Category::enabled()->ordered()->get();

        return view('cmspro.blogres::Admin.resources.form', [
            'resource' => $resource,
            'categories' => $categories,
        ]);
    }

    /**
     * 资源列表数据 API（分页）
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function list(Request $request): JsonResponse
    {
        $keyword = $request->input('keyword');
        $categoryId = $request->input('category_id');
        $status = $request->input('status');
        $recommend = $request->input('is_recommend');

        $query = Resource::query()->with('category');

        if (!empty($keyword)) {
            $query->where(function ($q) use ($keyword) {
                $q->where('title', 'like', '%' . $keyword . '%')
                    ->orWhere('description', 'like', '%' . $keyword . '%');
            });
        }
        if ($categoryId !== null && $categoryId !== '') {
            $query->where('category_id', (int) $categoryId);
        }
        if ($status !== null && $status !== '') {
            $query->where('status', (int) $status);
        }
        if ($recommend !== null && $recommend !== '') {
            $query->where('is_recommend', (int) $recommend);
        }

        $perPage = (int) ($request->input('per_page', 15));
        $paginator = $query->orderByDesc('id')->paginate($perPage);

        return response()->json(ApiResponse::paginate($paginator));
    }

    /**
     * 资源详情 API
     *
     * @param mixed $id 资源ID（路由参数为字符串）
     * @return JsonResponse
     */
    public function show($id): JsonResponse
    {
        $resource = Resource::with('category')->find($id);
        if ($resource === null) {
            return response()->json(ApiResponse::error(404, '资源不存在'));
        }

        return response()->json(ApiResponse::success($resource->toArray()));
    }

    /**
     * 新增资源
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function store(Request $request): JsonResponse
    {
        $data = $this->validateData($request);

        $resource = Resource::create($data);

        return response()->json(ApiResponse::success($resource->toArray(), '创建成功'));
    }

    /**
     * 更新资源
     *
     * @param Request $request
     * @param mixed   $id 资源ID（路由参数为字符串）
     * @return JsonResponse
     */
    public function update(Request $request, $id): JsonResponse
    {
        $resource = Resource::find($id);
        if ($resource === null) {
            return response()->json(ApiResponse::error(404, '资源不存在'));
        }

        $data = $this->validateData($request);
        $resource->update($data);

        return response()->json(ApiResponse::success($resource->toArray(), '更新成功'));
    }

    /**
     * 删除资源
     *
     * @param mixed $id 资源ID（路由参数为字符串）
     * @return JsonResponse
     */
    public function destroy($id): JsonResponse
    {
        $resource = Resource::find($id);
        if ($resource === null) {
            return response()->json(ApiResponse::error(404, '资源不存在'));
        }

        $resource->delete();

        return response()->json(ApiResponse::success(null, '删除成功'));
    }

    /**
     * 变更资源上下架状态
     *
     * @param Request $request
     * @param mixed   $id 资源ID（路由参数为字符串）
     * @return JsonResponse
     */
    public function changeStatus(Request $request, $id): JsonResponse
    {
        $resource = Resource::find($id);
        if ($resource === null) {
            return response()->json(ApiResponse::error(404, '资源不存在'));
        }

        $validated = $request->validate([
            'status' => 'required|integer|in:0,1',
        ]);

        $resource->update(['status' => (int) $validated['status']]);

        try {
            $hooks = app(HookManager::class);
            $hooks->doAction('blogres.after_resource_status_change', [
                'resource_id' => $resource->id,
                'status' => (int) $validated['status'],
            ]);
        } catch (\Throwable $e) {
            // 钩子异常不影响主流程
        }

        return response()->json(ApiResponse::success($resource->toArray(), '状态更新成功'));
    }

    /**
     * 验证请求数据
     *
     * @param Request $request
     * @return array<string,mixed>
     */
    private function validateData(Request $request): array
    {
        // 下载地址允许外链或本站相对路径，禁用 javascript: 等危险协议
        $urlRule = 'nullable|string|max:1000|not_regex:/^\s*javascript:/i';

        $validated = $request->validate([
            'category_id' => 'nullable|integer',
            'title' => 'required|string|max:150',
            'description' => 'nullable|string|max:5000',
            'cover' => $urlRule,
            'demo_url' => $urlRule,
            'download_url' => $urlRule,
            'file_path' => $urlRule,
            'version' => 'nullable|string|max:50',
            'license' => 'nullable|string|max:100',
            'author_name' => 'nullable|string|max:100',
            'author_url' => $urlRule,
            'tags' => 'nullable|string|max:255',
            'is_recommend' => 'nullable|integer|in:0,1',
            'sort' => 'nullable|integer|min:0',
            'status' => 'nullable|integer|in:0,1',
        ]);

        $validated['is_recommend'] = $validated['is_recommend'] ?? 0;
        $validated['sort'] = $validated['sort'] ?? 0;
        $validated['status'] = $validated['status'] ?? Resource::STATUS_ON;

        return $validated;
    }
}