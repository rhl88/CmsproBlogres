<div class="res-card">
    <div class="res-cover" @if($resource->cover) style="background-image:url('{{ $resource->cover }}')" @endif>
        @if(!$resource->cover)
        <i class="fa fa-cube"></i>
        @endif
    </div>
    <div class="res-body">
        <div class="res-title">
            <a href="{{ blogres_url('resources/' . $resource->id) }}">{{ $resource->title }}</a>
        </div>
        <div class="res-desc">{{ $resource->description }}</div>
        <div class="res-meta">
            @if($resource->category)
            <span class="tag">{{ $resource->category->name }}</span>
            @endif
            @if($resource->version)
            <span>v{{ $resource->version }}</span>
            @endif
            <span><i class="fa fa-download"></i> {{ $resource->download_count }}</span>
            @if($resource->is_recommend)
            <span class="res-badge-rec">推荐</span>
            @endif
        </div>
    </div>
</div>