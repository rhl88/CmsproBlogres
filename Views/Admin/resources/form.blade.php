<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>资源表单</title>
    <link rel="stylesheet" href="{{ asset('CmsProUi/component/pear/css/pear.css') }}">
    <link rel="stylesheet" href="{{ asset('CmsProUi/font-awesome/4.7.0/css/font-awesome.min.css') }}">
    <link rel="stylesheet" href="{{ asset('Admin/css/admin.css') }}">
    <link rel="stylesheet" href="{{ asset('Admin/css/variables.css') }}">
    <link rel="stylesheet" href="{{ asset('Admin/css/reset.css') }}">
    <style>
        html, body { height: 100%; margin: 0; padding: 0; overflow: hidden; background: #fff; }
        *, *::before, *::after { box-sizing: border-box; }
        .layui-form { height: 100%; background: #fff; }
        .layui-form > .layui-row { height: calc(100vh - 52px); overflow-y: auto; padding: 15px; margin: 0; background: #fff; }
        .bottom { height: 52px; background: #fff; border-top: 1px solid #e6e6e6; text-align: right; }
        .bottom .button-container { display: inline-block; line-height: 52px; padding-right: 15px; }
        .bottom .button-container button { margin-left: 10px; }
        .layui-form-label { white-space: nowrap; }
        .field-tips { font-size: 14px; color: #5f5f5f; cursor: help; margin-left: 4px; vertical-align: middle; }
        .field-tips:hover { color: #1e9fff; }
        .required-mark { color: #ff5722; margin-right: 2px; }
        .section-head { font-size: 14px; font-weight: 600; color: #1e293b; padding: 8px 0 12px; margin-top: 8px; border-bottom: 1px solid #f1f5f9; margin-bottom: 14px; }
        /* 同行两个字段：窄屏自动回落为单列 */
        .form-grid { display: flex; flex-wrap: wrap; }
        .form-grid > .layui-form-item { width: 50%; }
        @media (max-width: 900px) {
            .form-grid > .layui-form-item { width: 100%; }
        }
    </style>
</head>
<body>
    <form class="layui-form" lay-filter="resourceForm">
        <input type="hidden" id="id" name="id" value="{{ $resource->id ?? '' }}">

        <div class="layui-row">
            <div class="section-head">基本信息</div>

            <div class="layui-form-item">
                <label class="layui-form-label" for="title"><span class="required-mark">*</span>资源名称<i class="layui-icon layui-icon-tips field-tips" data-tips="资源标题，展示在后台列表与前台详情页，如「Argon 主题」"></i></label>
                <div class="layui-input-block">
                    <input type="text" name="title" id="title" lay-verify="required" placeholder="如：Argon 主题" class="layui-input" autocomplete="off" value="{{ $resource->title ?? '' }}" style="width:100%;max-width:480px;">
                </div>
            </div>
            <div class="layui-form-item">
                <label class="layui-form-label" for="category_id">所属分类<i class="layui-icon layui-icon-tips field-tips" data-tips="资源归属分类，用于前台分类筛选；选择「未分类」则不参与分类筛选"></i></label>
                <div class="layui-input-block">
                    <select name="category_id" id="category_id" style="width:260px;">
                        <option value="">未分类</option>
                        @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ (string)($resource->category_id ?? '') === (string)$category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="layui-form-item">
                <label class="layui-form-label" for="description">资源简介<i class="layui-icon layui-icon-tips field-tips" data-tips="介绍资源用途、特点与适用场景，展示在前台详情页简介区"></i></label>
                <div class="layui-input-block">
                    <textarea name="description" id="description" class="layui-textarea" rows="4" style="width:100%;max-width:640px;min-height:110px;" placeholder="介绍资源用途、特点与适用场景">{{ $resource->description ?? '' }}</textarea>
                </div>
            </div>
            <div class="layui-form-item">
                <label class="layui-form-label" for="tags">标签<i class="layui-icon layui-icon-tips field-tips" data-tips="多个标签用英文逗号分隔，如 响应式,博客,免费；用于前台标签筛选"></i></label>
                <div class="layui-input-block">
                    <input type="text" name="tags" id="tags" placeholder="多个标签用英文逗号分隔，如：响应式,博客,免费" class="layui-input" autocomplete="off" value="{{ $resource->tags ?? '' }}" style="width:100%;max-width:480px;">
                </div>
            </div>

            <div class="section-head">链接与文件</div>

            <div class="layui-form-item">
                <label class="layui-form-label" for="cover">封面图<i class="layui-icon layui-icon-tips field-tips" data-tips="封面图地址，建议先上传到附件库再粘贴地址；留空则显示默认封面"></i></label>
                <div class="layui-input-block">
                    <input type="text" name="cover" id="cover" placeholder="图片地址，可留空" class="layui-input" autocomplete="off" value="{{ $resource->cover ?? '' }}" style="width:100%;max-width:520px;">
                </div>
            </div>
            <div class="layui-form-item">
                <label class="layui-form-label" for="demo_url">演示地址<i class="layui-icon layui-icon-tips field-tips" data-tips="资源在线演示地址，如 https://demo.example.com；无演示站可留空"></i></label>
                <div class="layui-input-block">
                    <input type="text" name="demo_url" id="demo_url" placeholder="https://demo.example.com" class="layui-input" autocomplete="off" value="{{ $resource->demo_url ?? '' }}" style="width:100%;max-width:520px;">
                </div>
            </div>
            <div class="layui-form-item">
                <label class="layui-form-label" for="download_url">下载地址<i class="layui-icon layui-icon-tips field-tips" data-tips="资源来源站点的官方下载地址（外链），建议填写作者或发布方地址，避免版权与授权纠纷"></i></label>
                <div class="layui-input-block">
                    <input type="text" name="download_url" id="download_url" placeholder="资源来源站点的下载地址（外链）" class="layui-input" autocomplete="off" value="{{ $resource->download_url ?? '' }}" style="width:100%;max-width:560px;">
                </div>
            </div>
            <div class="layui-form-item">
                <label class="layui-form-label" for="file_path">本站文件<i class="layui-icon layui-icon-tips field-tips" data-tips="自有资源可填本站路径，如 /uploads/cmspro.blogres/2026/09/21/xxx.zip；填写后优先使用本站文件，留空则用下载地址"></i></label>
                <div class="layui-input-block">
                    <input type="text" name="file_path" id="file_path" placeholder="自有资源可填本站路径，如 /uploads/cmspro.blogres/2026/09/21/xxx.zip" class="layui-input" autocomplete="off" value="{{ $resource->file_path ?? '' }}" style="width:100%;max-width:560px;">
                </div>
            </div>

            <div class="section-head">版本与授权</div>

            <div class="form-grid">
                <div class="layui-form-item">
                    <label class="layui-form-label" for="version">版本号<i class="layui-icon layui-icon-tips field-tips" data-tips="资源版本号，如 1.2.0，展示在详情页版本信息处"></i></label>
                    <div class="layui-input-block">
                        <input type="text" name="version" id="version" placeholder="如 1.2.0" class="layui-input" autocomplete="off" value="{{ $resource->version ?? '' }}" style="width:100%;max-width:220px;">
                    </div>
                </div>
                <div class="layui-form-item">
                    <label class="layui-form-label" for="license">授权方式<i class="layui-icon layui-icon-tips field-tips" data-tips="授权协议或收费方式，如 MIT / 免费 / 商业授权"></i></label>
                    <div class="layui-input-block">
                        <input type="text" name="license" id="license" placeholder="如 MIT / 免费 / 商业授权" class="layui-input" autocomplete="off" value="{{ $resource->license ?? '' }}" style="width:100%;max-width:220px;">
                    </div>
                </div>
            </div>
            <div class="layui-form-item">
                <label class="layui-form-label" for="author_name">作者<i class="layui-icon layui-icon-tips field-tips" data-tips="作者或提供方名称；右侧可填其主页地址（可选），用于前台标注来源"></i></label>
                <div class="layui-input-inline" style="width:220px;">
                    <input type="text" name="author_name" id="author_name" placeholder="名称" class="layui-input" autocomplete="off" value="{{ $resource->author_name ?? '' }}">
                </div>
                <div class="layui-input-inline" style="width:300px;">
                    <input type="text" name="author_url" placeholder="主页地址（可选）" class="layui-input" autocomplete="off" value="{{ $resource->author_url ?? '' }}">
                </div>
            </div>

            <div class="section-head">展示设置</div>

            <div class="form-grid">
                <div class="layui-form-item">
                    <label class="layui-form-label" for="sort">排序<i class="layui-icon layui-icon-tips field-tips" data-tips="数值越小越靠前，影响资源列表的展示顺序"></i></label>
                    <div class="layui-input-block">
                        <input type="number" name="sort" id="sort" placeholder="0" class="layui-input" autocomplete="off" value="{{ $resource->sort ?? 0 }}" style="width:150px;">
                    </div>
                </div>
                <div class="layui-form-item">
                    <label class="layui-form-label" for="is_recommend">推荐<i class="layui-icon layui-icon-tips field-tips" data-tips="开启后该资源进入前台推荐位优先展示"></i></label>
                    <div class="layui-input-block">
                        <input type="checkbox" id="is_recommend" name="is_recommend" lay-skin="switch" lay-text="是|否" {{ (int)($resource->is_recommend ?? 0) === 1 ? 'checked' : '' }}>
                    </div>
                </div>
                <div class="layui-form-item">
                    <label class="layui-form-label" for="status">状态<i class="layui-icon layui-icon-tips field-tips" data-tips="上架：前台可见并可下载；下架：前台不展示该资源"></i></label>
                    <div class="layui-input-block">
                        <input type="checkbox" id="status" name="status" lay-skin="switch" lay-text="上架|下架" {{ (!isset($resource) || (int)($resource->status ?? 1) === 1) ? 'checked' : '' }}>
                    </div>
                </div>
            </div>
        </div>

        <div class="bottom">
            <div class="button-container">
                <button type="submit" class="layui-btn layui-btn-normal layui-btn-sm" lay-submit lay-filter="save">
                    <i class="layui-icon layui-icon-ok"></i> 提交
                </button>
                <button type="reset" class="layui-btn layui-btn-primary layui-btn-sm">
                    <i class="layui-icon layui-icon-refresh"></i> 清空
                </button>
            </div>
        </div>
    </form>

    <script src="{{ asset('CmsProUi/component/layui/layui.js') }}"></script>
    <script src="{{ asset('CmsProUi/component/pear/pear.js') }}"></script>
    <script>
    layui.use(['form', 'jquery', 'layer'], function () {
        var form = layui.form, $ = layui.jquery, layer = layui.layer;
        $.ajaxSetup({
            headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
            statusCode: {
                401: function () {
                    layer.msg('登录已过期，请重新登录', { icon: 2, time: 1500 }, function () {
                        top.location.href = '/admin/login';
                    });
                }
            }
        });

        // 字段说明：鼠标悬停在名称右侧问号图标时展示 tips
        $(document).on('mouseenter', '.field-tips', function () {
            var $icon = $(this);
            if (!$icon.attr('data-tips')) { return; }
            layer.tips($icon.attr('data-tips'), $icon, { tips: [1, '#5f5f5f'], time: 8000, maxWidth: 320 });
        }).on('mouseleave', '.field-tips', function () {
            layer.closeAll('tips');
        });

        var editId = $('#id').val();
        var isEdit = !!editId;

        form.on('submit(save)', function (data) {
            data.field.status = data.field.status ? 1 : 0;
            data.field.is_recommend = data.field.is_recommend ? 1 : 0;
            // 空字符串的分类转为 null，避免写入 0
            if (data.field.category_id === '') {
                delete data.field.category_id;
            }

            var url = isEdit
                ? '/admin/cmspro/blogres/resources/api/update/' + editId
                : '/admin/cmspro/blogres/resources/api/store';
            var method = isEdit ? 'PUT' : 'POST';

            $.ajax({
                url: url,
                type: method,
                dataType: 'json',
                contentType: 'application/json',
                data: JSON.stringify(data.field),
                success: function (res) {
                    if (res.code === 0) {
                        layer.msg(isEdit ? '编辑成功' : '新增成功', { icon: 1, time: 1000 }, function () {
                            var index = parent.layer.getFrameIndex(window.name);
                            parent.layer.close(index);
                            if (parent.blogresResourceTableReload) {
                                parent.blogresResourceTableReload();
                            }
                        });
                    } else {
                        layer.msg(res.message || '操作失败', { icon: 2, time: 1500 });
                    }
                },
                error: function (xhr) {
                    layer.msg((xhr.responseJSON && xhr.responseJSON.message) || '请求失败', { icon: 2, time: 1500 });
                }
            });
            return false;
        });
    });
    </script>
</body>
</html>
