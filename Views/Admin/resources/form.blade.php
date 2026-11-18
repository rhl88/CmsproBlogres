<!DOCTYPE html>
<html>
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
        html, body { height: 100%; margin: 0; padding: 0; overflow: hidden; }
        *, *::before, *::after { box-sizing: border-box; }
        .layui-form { height: 100%; }
        .layui-form > .layui-row { height: calc(100vh - 52px); overflow-y: auto; padding: 15px; margin: 0; }
        .bottom { height: 52px; background: #fff; border-top: 1px solid #e6e6e6; text-align: right; }
        .bottom .button-container { display: inline-block; }
        .bottom .button-container button { margin-left: 10px; }
        .layui-form-label { white-space: nowrap; }
        .section-head { font-size: 14px; font-weight: 600; color: #1e293b; padding: 8px 0 12px; margin-top: 8px; border-bottom: 1px solid #f1f5f9; margin-bottom: 14px; }
    </style>
</head>
<body>
    <form class="layui-form" lay-filter="resourceForm">
        <input type="hidden" id="id" name="id" value="{{ $resource->id ?? '' }}">

        <div class="layui-row">
            <div class="layui-col-md12">
                <div class="layui-card-body layui-row">
                    <div class="layui-col-md12">
                        <div class="section-head">基本信息</div>

                        <div class="layui-form-item">
                            <label class="layui-form-label">资源名称</label>
                            <div class="layui-input-block">
                                <input type="text" name="title" lay-verify="required" placeholder="如：Argon 主题" class="layui-input" autocomplete="off" value="{{ $resource->title ?? '' }}">
                            </div>
                        </div>
                        <div class="layui-form-item">
                            <label class="layui-form-label">所属分类</label>
                            <div class="layui-input-block">
                                <select name="category_id">
                                    <option value="">未分类</option>
                                    @foreach($categories as $category)
                                    <option value="{{ $category->id }}" {{ (string)($resource->category_id ?? '') === (string)$category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="layui-form-item">
                            <label class="layui-form-label">资源简介</label>
                            <div class="layui-input-block">
                                <textarea name="description" class="layui-textarea" style="min-height:110px;" placeholder="介绍资源用途、特点与适用场景">{{ $resource->description ?? '' }}</textarea>
                            </div>
                        </div>
                        <div class="layui-form-item">
                            <label class="layui-form-label">标签</label>
                            <div class="layui-input-block">
                                <input type="text" name="tags" placeholder="多个标签用英文逗号分隔，如：响应式,博客,免费" class="layui-input" autocomplete="off" value="{{ $resource->tags ?? '' }}">
                            </div>
                        </div>

                        <div class="section-head">链接与文件</div>

                        <div class="layui-form-item">
                            <label class="layui-form-label">封面图</label>
                            <div class="layui-input-block">
                                <input type="text" name="cover" id="cover" placeholder="图片地址，可留空" class="layui-input" autocomplete="off" value="{{ $resource->cover ?? '' }}">
                                <div class="layui-form-mid layui-word-aux">建议上传到附件库后粘贴地址</div>
                            </div>
                        </div>
                        <div class="layui-form-item">
                            <label class="layui-form-label">演示地址</label>
                            <div class="layui-input-block">
                                <input type="text" name="demo_url" placeholder="https://demo.example.com" class="layui-input" autocomplete="off" value="{{ $resource->demo_url ?? '' }}">
                            </div>
                        </div>
                        <div class="layui-form-item">
                            <label class="layui-form-label">下载地址</label>
                            <div class="layui-input-block">
                                <input type="text" name="download_url" placeholder="资源来源站点的下载地址（外链）" class="layui-input" autocomplete="off" value="{{ $resource->download_url ?? '' }}">
                                <div class="layui-form-mid layui-word-aux">建议填写作者或发布方的官方地址，避免版权与授权纠纷</div>
                            </div>
                        </div>
                        <div class="layui-form-item">
                            <label class="layui-form-label">本站文件</label>
                            <div class="layui-input-block">
                                <input type="text" name="file_path" placeholder="自有资源可填本站路径，如 /uploads/cmspro.blogres/2026/09/21/xxx.zip" class="layui-input" autocomplete="off" value="{{ $resource->file_path ?? '' }}">
                                <div class="layui-form-mid layui-word-aux">填写后优先使用本站文件；留空则使用下载地址</div>
                            </div>
                        </div>

                        <div class="section-head">版本与授权</div>

                        <div class="layui-form-item">
                            <label class="layui-form-label">版本号</label>
                            <div class="layui-input-inline" style="width:220px;">
                                <input type="text" name="version" placeholder="如 1.2.0" class="layui-input" autocomplete="off" value="{{ $resource->version ?? '' }}">
                            </div>
                            <label class="layui-form-label">授权方式</label>
                            <div class="layui-input-inline" style="width:220px;">
                                <input type="text" name="license" placeholder="如 MIT / 免费 / 商业授权" class="layui-input" autocomplete="off" value="{{ $resource->license ?? '' }}">
                            </div>
                        </div>
                        <div class="layui-form-item">
                            <label class="layui-form-label">作者/提供方</label>
                            <div class="layui-input-inline" style="width:220px;">
                                <input type="text" name="author_name" placeholder="名称" class="layui-input" autocomplete="off" value="{{ $resource->author_name ?? '' }}">
                            </div>
                            <div class="layui-input-inline" style="width:300px;">
                                <input type="text" name="author_url" placeholder="主页地址（可选）" class="layui-input" autocomplete="off" value="{{ $resource->author_url ?? '' }}">
                            </div>
                        </div>

                        <div class="section-head">展示设置</div>

                        <div class="layui-form-item">
                            <label class="layui-form-label">排序</label>
                            <div class="layui-input-inline" style="width:120px;">
                                <input type="number" name="sort" placeholder="0" class="layui-input" autocomplete="off" value="{{ $resource->sort ?? 0 }}">
                            </div>
                            <div class="layui-form-mid layui-word-aux">越小越靠前</div>
                        </div>
                        <div class="layui-form-item">
                            <label class="layui-form-label">推荐</label>
                            <div class="layui-input-inline">
                                <input type="checkbox" name="is_recommend" lay-skin="switch" lay-text="是|否" {{ (int)($resource->is_recommend ?? 0) === 1 ? 'checked' : '' }}>
                            </div>
                            <label class="layui-form-label">状态</label>
                            <div class="layui-input-inline">
                                <input type="checkbox" name="status" lay-skin="switch" lay-text="上架|下架" {{ (!isset($resource) || (int)($resource->status ?? 1) === 1) ? 'checked' : '' }}>
                            </div>
                        </div>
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
    layui.use(['form', 'jquery'], function () {
        var form = layui.form, $ = layui.jquery;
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