@extends('cmspro.blogres::layouts.home')

@section('title', $resource->title . ' - ' . ($settings['channel_title'] ?? '建站资源'))
@section('description', $resource->description ?? '')

@section('content')
<div class="section-inner" style="padding:32px 0 40px;">
    <div class="res-detail">
        <h1>{{ $resource->title }}</h1>

        <div class="detail-meta">
            @if($resource->category)
            <span><i class="fa fa-folder-o"></i> {{ $resource->category->name }}</span>
            @endif
            @if($resource->author_name)
            <span><i class="fa fa-user-o"></i> {{ $resource->author_name }}</span>
            @endif
            <span><i class="fa fa-eye"></i> {{ $resource->view_count }} 次浏览</span>
            <span><i class="fa fa-download"></i> {{ $resource->download_count }} 次下载</span>
            @if($resource->is_recommend)
            <span class="res-badge-rec">推荐</span>
            @endif
        </div>

        @if($resource->cover)
        <div style="margin-bottom:20px;">
            <img src="{{ $resource->cover }}" alt="{{ $resource->title }}" style="max-width:100%;border-radius:8px;">
        </div>
        @endif

        @if($resource->description)
        <div class="detail-desc">{{ $resource->description }}</div>
        @endif

        <table class="info-table">
            @if($resource->version)
            <tr><th>版本</th><td>{{ $resource->version }}</td></tr>
            @endif
            @if($resource->license)
            <tr><th>授权方式</th><td>{{ $resource->license }}</td></tr>
            @endif
            @if($resource->author_name)
            <tr>
                <th>作者/提供方</th>
                <td>
                    @if($resource->author_url)
                    <a href="{{ $resource->author_url }}" target="_blank" rel="noopener noreferrer" style="color:#0ea5e9;">{{ $resource->author_name }}</a>
                    @else
                    {{ $resource->author_name }}
                    @endif
                </td>
            </tr>
            @endif
            @if(!empty($resource->tag_list))
            <tr>
                <th>标签</th>
                <td>
                    @foreach($resource->tag_list as $tag)
                    <span style="display:inline-block;background:#f1f5f9;padding:2px 8px;border-radius:4px;margin-right:6px;font-size:13px;">{{ $tag }}</span>
                    @endforeach
                </td>
            </tr>
            @endif
        </table>

        <div class="detail-actions">
            @if($resource->file_path || $resource->download_url || $resource->demo_url)
            <a href="{{ blogres_url('resources/' . $resource->id . '/download') }}" class="btn-primary" rel="noopener noreferrer">
                <i class="fa fa-download"></i> 获取资源
            </a>
            @endif
            @if($resource->demo_url)
            <a href="{{ $resource->demo_url }}" target="_blank" rel="noopener noreferrer" class="btn-outline">
                <i class="fa fa-external-link"></i> 查看演示
            </a>
            @endif
            <a href="{{ blogres_url('') }}" class="btn-outline">
                <i class="fa fa-angle-left"></i> 返回列表
            </a>
        </div>
    </div>

    {{-- 同类推荐 --}}
    @if($related->isNotEmpty())
    <div style="max-width:820px;margin:32px auto 0;">
        <h2 class="section-title">同类资源</h2>
        <div class="res-grid">
            @foreach($related as $item)
            @include('cmspro.blogres::Home.partials.card', ['resource' => $item])
            @endforeach
        </div>
    </div>
    @endif
</div>
@endsection