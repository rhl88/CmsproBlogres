<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>资源管理</title>
    <link rel="stylesheet" href="{{ asset('CmsProUi/component/pear/css/pear.css') }}">
    <link rel="stylesheet" href="{{ asset('CmsProUi/font-awesome/4.7.0/css/font-awesome.min.css') }}">
    <link rel="stylesheet" href="{{ asset('Admin/css/admin.css') }}">
    <link rel="stylesheet" href="{{ asset('Admin/css/variables.css') }}">
    <link rel="stylesheet" href="{{ asset('Admin/css/reset.css') }}">
</head>
<body>
<div class="pear-container">
    {{-- 搜索条件卡 --}}
    <div class="layui-card">
        <div class="layui-card-body">
            <form class="layui-form" lay-filter="searchForm">
                <div class="layui-form-item layui-inline">
                    <label class="layui-form-label">关键词</label>
                    <div class="layui-input-inline">
                        <input type="text" name="keyword" placeholder="资源名称或简介" class="layui-input" autocomplete="off">
                    </div>
                </div>
                <div class="layui-form-item layui-inline">
                    <label class="layui-form-label">状态</label>
                    <div class="layui-input-inline">
                        <select name="status">
                            <option value="">全部</option>
                            <option value="1">上架</option>
                            <option value="0">下架</option>
                        </select>
                    </div>
                </div>
                <div class="layui-form-item layui-inline">
                    <button type="button" class="layui-btn layui-btn-normal layui-btn-sm" lay-submit lay-filter="search">
                        <i class="layui-icon layui-icon-search"></i> 搜索
                    </button>
                    <button type="reset" class="layui-btn layui-btn-primary layui-btn-sm">
                        <i class="layui-icon layui-icon-refresh"></i> 重置
                    </button>
                </div>
                <div class="layui-form-item layui-inline" style="float:right;">
                    <button type="button" class="layui-btn layui-btn-sm" onclick="openForm()">
                        <i class="layui-icon layui-icon-add-1"></i> 添加资源
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- 表格卡 --}}
    <div class="layui-card">
        <div class="layui-card-body">
            <table id="resourceTable" lay-filter="resourceTable"></table>
        </div>
    </div>

    {{-- Layui 模板：操作列 --}}
    @verbatim
    <script type="text/html" id="operationTpl">
        <button class="layui-btn layui-btn-normal layui-btn-xs" lay-event="edit">
            <i class="layui-icon layui-icon-edit"></i> 编辑
        </button>
        <button class="layui-btn layui-btn-warm layui-btn-xs" lay-event="toggle">
            <i class="layui-icon layui-icon-edit"></i> 上下架
        </button>
        <button class="layui-btn layui-btn-danger layui-btn-xs" lay-event="del">
            <i class="layui-icon layui-icon-delete"></i> 删除
        </button>
    </script>
    @endverbatim

    {{-- Layui 模板：状态列 --}}
    @verbatim
    <script type="text/html" id="statusTpl">
        {{# if(d.status === 1){ }}
        <span class="layui-badge layui-bg-green">上架</span>
        {{# } else { }}
        <span class="layui-badge layui-bg-gray">下架</span>
        {{# } }}
    </script>
    @endverbatim

    {{-- Layui 模板：推荐列 --}}
    @verbatim
    <script type="text/html" id="recTpl">
        {{# if(d.is_recommend === 1){ }}
        <span class="layui-badge layui-bg-orange">推荐</span>
        {{# } else { }}
        <span style="color:#cbd5e1;">-</span>
        {{# } }}
    </script>
    @endverbatim

    {{-- Layui 模板：分类列 --}}
    @verbatim
    <script type="text/html" id="catTpl">
        {{# if(d.category){ }}
        {{ d.category.name }}
        {{# } else { }}
        <span style="color:#cbd5e1;">未分类</span>
        {{# } }}
    </script>
    @endverbatim
</div>

<script src="{{ asset('CmsProUi/component/layui/layui.js') }}"></script>
<script src="{{ asset('CmsProUi/component/pear/pear.js') }}"></script>
<script>
layui.use(['table', 'form', 'layer', 'jquery'], function () {
    var table = layui.table, form = layui.form, layer = layui.layer, $ = layui.jquery;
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

    var cols = [[
        { field: 'id', title: 'ID', width: 70, sort: true },
        { field: 'title', title: '资源名称', minWidth: 180 },
        { field: 'category_id', title: '分类', width: 120, templet: '#catTpl' },
        { field: 'version', title: '版本', width: 90 },
        { field: 'download_count', title: '下载', width: 80, sort: true },
        { field: 'is_recommend', title: '推荐', width: 80, align: 'center', templet: '#recTpl' },
        { field: 'status', title: '状态', width: 80, align: 'center', templet: '#statusTpl' },
        { field: 'create_time', title: '创建时间', width: 165 },
        { title: '操作', width: 250, align: 'center', toolbar: '#operationTpl', fixed: 'right' }
    ]];

    table.render({
        elem: '#resourceTable',
        url: '/admin/cmspro/blogres/resources/api/list',
        method: 'get',
        page: {
            layout: ['count', 'prev', 'page', 'next', 'limit'],
            groups: 5,
            limit: 15,
            limits: [15, 30, 50, 100]
        },
        cols: cols,
        skin: false,
        parseData: function (res) {
            return {
                code: res.code,
                msg: res.message,
                count: res.data.pagination.total,
                data: res.data.items
            };
        },
        request: { pageName: 'page', limitName: 'per_page' }
    });

    form.on('submit(search)', function (data) {
        table.reload('resourceTable', { where: data.field, page: { curr: 1 } });
        return false;
    });

    table.on('tool(resourceTable)', function (obj) {
        var data = obj.data;
        if (obj.event === 'edit') {
            openForm(data.id);
        } else if (obj.event === 'toggle') {
            var next = data.status === 1 ? 0 : 1;
            var label = next === 1 ? '上架' : '下架';
            layer.confirm('确认将资源「' + data.title + '」' + label + '？', {
                title: '状态确认', shade: [0.5, '#000'], shadeClose: 0, closeBtn: 1
            }, function (index) {
                $.ajax({
                    url: '/admin/cmspro/blogres/resources/api/status/' + data.id,
                    type: 'POST',
                    dataType: 'json',
                    contentType: 'application/json',
                    data: JSON.stringify({ status: next }),
                    success: function (res) {
                        if (res.code === 0) {
                            layer.msg('操作成功', { icon: 1, time: 1000 });
                            table.reload('resourceTable');
                        } else {
                            layer.msg(res.message || '操作失败', { icon: 2, time: 1500 });
                        }
                    },
                    error: function (xhr) {
                        layer.msg((xhr.responseJSON && xhr.responseJSON.message) || '请求失败', { icon: 2, time: 1500 });
                    }
                });
                layer.close(index);
            });
        } else if (obj.event === 'del') {
            layer.confirm('确认删除资源「' + data.title + '」？', {
                title: '删除确认', shade: [0.5, '#000'], shadeClose: 0, closeBtn: 1
            }, function (index) {
                $.ajax({
                    url: '/admin/cmspro/blogres/resources/api/destroy/' + data.id,
                    type: 'DELETE',
                    success: function (res) {
                        if (res.code === 0) {
                            layer.msg('删除成功', { icon: 1, time: 1000 });
                            table.reload('resourceTable');
                        } else {
                            layer.msg(res.message || '删除失败', { icon: 2, time: 1500 });
                        }
                    },
                    error: function (xhr) {
                        layer.msg((xhr.responseJSON && xhr.responseJSON.message) || '请求失败', { icon: 2, time: 1500 });
                    }
                });
                layer.close(index);
            });
        }
    });

    function openForm(id) {
        var title = id ? '编辑资源' : '新增资源';
        var url = '/admin/cmspro/blogres/resources/form' + (id ? '?id=' + id : '');
        layer.open({
            type: 2,
            title: title,
            area: ['820px', '700px'],
            shade: [0.5, '#000'],
            shadeClose: 0,
            closeBtn: 1,
            content: url
        });
    }

    window.blogresResourceTableReload = function () {
        table.reload('resourceTable');
    };
    window.openForm = openForm;
});
</script>
</body>
</html>