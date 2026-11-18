@extends('cmspro.blogres::layouts.home')

@section('title', ($currentCategory ? $currentCategory->name . ' - ' : '') . ($settings['channel_title'] ?? '建站资源'))

@section('content')
<div class="section-inner">
    <div class="res-hero">
        <h1>{{ $currentCategory ? $currentCategory->name : ($settings['channel_title'] ?? '建站资源') }}</h1>
        <p>{{ $currentCategory && $currentCategory->description ? $currentCategory->description : ($settings['channel_subtitle'] ?? '') }}</p>
    </div>

    {{-- 分类导航 --}}
    <div class="res-toolbar">
        <a href="{{ blogres_url('') }}" class="cat-pill {{ $currentCategory === null ? 'active' : '' }}">全部</a>
        @foreach($categories as $category)
        <a href="{{ blogres_url('category/' . $category->slug) }}"
           class="cat-pill {{ $currentCategory && $currentCategory->id === $category->id ? 'active' : '' }}">
            @if($category->icon)<i class="{{ $category->icon }}"></i>@endif {{ $category->name }}
        </a>
        @endforeach
    </div>

    {{-- 推荐资源 --}}
    @if($recommendResources->isNotEmpty())
    <h2 class="section-title"><i class="fa fa-star" style="color:#f59e0b"></i> 推荐资源</h2>
    <div class="res-grid">
        @foreach($recommendResources as $resource)
        @include('cmspro.blogres::Home.partials.card', ['resource' => $resource])
        @endforeach
    </div>
    @endif

    {{-- 资源列表 --}}
    @if($recommendResources->isNotEmpty())
    <h2 class="section-title">全部资源</h2>
    @endif

    @if($resources->isEmpty())
    <div class="empty-state">
        <i class="fa fa-cube" style="font-size:32px;display:block;margin-bottom:12px;"></i>
        该分类下暂无资源。
    </div>
    @else
    <div class="res-grid">
        @foreach($resources as $resource)
        @include('cmspro.blogres::Home.partials.card', ['resource' => $resource])
        @endforeach
    </div>

    @if($resources->hasPages())
    <div class="pagination">
        @if($resources->onFirstPage())
        <span>上一页</span>
        @else
        <a href="{{ $resources->previousPageUrl() }}">上一页</a>
        @endif

        <span class="active">{{ $resources->currentPage() }} / {{ $resources->lastPage() }}</span>

        @if($resources->hasMorePages())
        <a href="{{ $resources->nextPageUrl() }}">下一页</a>
        @else
        <span>下一页</span>
        @endif
    </div>
    @endif
    @endif
</div>
@endsection