<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', ($settings['channel_title'] ?? '建站资源'))</title>
    <meta name="description" content="@yield('description', $settings['channel_subtitle'] ?? '')">
    <link rel="stylesheet" href="{{ asset('Home/css/home.css') }}">
    <link rel="stylesheet" href="{{ asset('CmsProUi/font-awesome/4.7.0/css/font-awesome.min.css') }}">
    <style>
        /* 建站资源频道专属样式 */
        :root { --res-primary: #0ea5e9; }
        .res-header {
            background: #fff;
            border-bottom: 1px solid var(--border);
            position: sticky;
            top: 0;
            z-index: 100;
        }
        .res-header .section-inner {
            display: flex;
            align-items: center;
            justify-content: space-between;
            height: 64px;
        }
        .res-logo {
            font-size: 20px;
            font-weight: 700;
            color: var(--res-primary);
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .res-nav { display: flex; gap: 22px; align-items: center; flex-wrap: wrap; }
        .res-nav a { color: var(--text); text-decoration: none; font-size: 15px; transition: color .2s; }
        .res-nav a:hover, .res-nav a.active { color: var(--res-primary); }
        .res-hero { padding: 32px 0 8px; }
        .res-hero h1 { font-size: 28px; margin-bottom: 8px; color: #1e293b; }
        .res-hero p { color: #64748b; font-size: 15px; }
        .res-toolbar { display: flex; gap: 12px; flex-wrap: wrap; align-items: center; margin: 20px 0; }
        .res-toolbar .cat-pill {
            background: #fff;
            border: 1px solid var(--border);
            border-radius: 20px;
            padding: 7px 18px;
            color: var(--text);
            text-decoration: none;
            font-size: 14px;
            transition: all .2s;
        }
        .res-toolbar .cat-pill:hover, .res-toolbar .cat-pill.active {
            border-color: var(--res-primary);
            color: var(--res-primary);
        }
        .res-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 18px; }
        .res-card {
            background: #fff;
            border: 1px solid var(--border);
            border-radius: 10px;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            transition: box-shadow .2s, transform .2s;
        }
        .res-card:hover { box-shadow: 0 8px 24px rgba(0,0,0,.08); transform: translateY(-2px); }
        .res-card .res-cover {
            height: 140px;
            background: #f1f5f9 center/cover no-repeat;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #cbd5e1;
            font-size: 34px;
        }
        .res-card .res-body { padding: 16px; flex: 1; display: flex; flex-direction: column; }
        .res-card .res-title { font-size: 16px; font-weight: 600; color: #1e293b; margin-bottom: 8px; }
        .res-card .res-title a { color: inherit; text-decoration: none; }
        .res-card .res-title a:hover { color: var(--res-primary); }
        .res-card .res-desc {
            color: #64748b;
            font-size: 13px;
            line-height: 1.6;
            margin-bottom: 12px;
            flex: 1;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
        .res-card .res-meta {
            font-size: 12px;
            color: #94a3b8;
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            align-items: center;
            border-top: 1px dashed var(--border);
            padding-top: 10px;
        }
        .res-card .res-meta .tag { background: #f1f5f9; padding: 2px 8px; border-radius: 4px; }
        .res-badge-rec {
            background: #fef3c7;
            color: #b45309;
            padding: 2px 8px;
            border-radius: 4px;
            font-size: 12px;
        }
        .section-title { font-size: 18px; font-weight: 600; margin: 28px 0 16px; color: #1e293b; }
        .pagination { display: flex; gap: 8px; justify-content: center; margin-top: 28px; flex-wrap: wrap; }
        .pagination a, .pagination span {
            padding: 8px 14px;
            border: 1px solid var(--border);
            border-radius: 6px;
            color: var(--text);
            text-decoration: none;
            font-size: 14px;
            background: #fff;
        }
        .pagination .active { background: var(--res-primary); color: #fff; border-color: var(--res-primary); }
        .empty-state { text-align: center; padding: 60px 0; color: #94a3b8; }
        .res-detail { max-width: 820px; margin: 0 auto; background: #fff; border: 1px solid var(--border); border-radius: 12px; padding: 32px; }
        .res-detail h1 { font-size: 24px; margin-bottom: 14px; color: #1e293b; }
        .res-detail .detail-meta { display: flex; gap: 16px; flex-wrap: wrap; font-size: 13px; color: #94a3b8; padding-bottom: 16px; border-bottom: 1px dashed var(--border); margin-bottom: 20px; }
        .res-detail .detail-desc { color: #475569; line-height: 1.9; font-size: 15px; margin-bottom: 24px; white-space: pre-line; }
        .res-detail .info-table { width: 100%; border-collapse: collapse; font-size: 14px; margin-bottom: 24px; }
        .res-detail .info-table th, .res-detail .info-table td { padding: 10px 12px; border-bottom: 1px solid #f1f5f9; text-align: left; }
        .res-detail .info-table th { width: 120px; color: #64748b; font-weight: 500; background: #fafafa; }
        .res-detail .detail-actions { display: flex; gap: 12px; flex-wrap: wrap; }
        .res-detail .btn-primary, .res-detail .btn-outline {
            display: inline-block;
            padding: 12px 26px;
            border-radius: 6px;
            text-decoration: none;
            font-size: 15px;
        }
        .res-detail .btn-primary { background: var(--res-primary); color: #fff; }
        .res-detail .btn-primary:hover { opacity: .9; }
        .res-detail .btn-outline { border: 1px solid var(--border); color: #475569; }
        .res-detail .btn-outline:hover { border-color: var(--res-primary); color: var(--res-primary); }
        .res-footer { background: #1e293b; color: #94a3b8; padding: 26px 0; margin-top: 40px; font-size: 13px; }
        .res-footer a { color: #cbd5e1; text-decoration: none; }
        .res-footer a:hover { color: #fff; }
        @media (max-width: 768px) {
            .res-nav { display: none; }
            .res-hero h1 { font-size: 22px; }
            .res-detail { padding: 20px; }
        }
    </style>
</head>
<body>
<header class="res-header">
    <div class="section-inner">
        <a href="{{ blogres_url('') }}" class="res-logo">
            <i class="fa fa-cube"></i> {{ $settings['channel_title'] ?? '建站资源' }}
        </a>
        <nav class="res-nav">
            <a href="{{ blogres_url('') }}">全部资源</a>
        </nav>
    </div>
</header>

<main>
    @yield('content')
</main>

<footer class="res-footer">
    <div class="section-inner" style="display:flex;justify-content:space-between;gap:16px;flex-wrap:wrap;">
        <div>
            <div>{{ $settings['channel_title'] ?? '建站资源' }}</div>
            <div style="margin-top:6px;">资源版权归原作者或发布方所有，本站仅作收录与推荐，下载请前往来源站点。</div>
        </div>
        <div>
            @if(!empty($settings['icp_number']))
            <span>{{ $settings['icp_number'] }}</span>
            @endif
        </div>
    </div>
</footer>

@php $siteAnalytics = \App\Models\ConfigItem::where('code', 'site_analytics')->value('value'); @endphp
@if($siteAnalytics)
{!! $siteAnalytics !!}
@endif
@yield('script')
</body>
</html>