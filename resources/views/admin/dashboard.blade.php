@extends('layouts.admin')
@section('title', 'Dashboard')
@section('page-title', 'Dashboard')
@section('page-breadcrumb', 'Ringkasan statistik & aktivitas terbaru')

@section('content')

{{-- Stat Cards --}}
<div style="display:grid;grid-template-columns:repeat(4,1fr);gap:16px;margin-bottom:24px;">

    <div class="card" style="padding:20px;">
        <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:12px;">
            <div style="width:40px;height:40px;background:#dbeafe;border-radius:10px;display:flex;align-items:center;justify-content:center;">
                <svg style="width:20px;height:20px;color:#1d4ed8;" fill="none" stroke="#1d4ed8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
            </div>
        </div>
        <div style="font-size:28px;font-weight:700;color:#111827;line-height:1;">{{ number_format($stats['total_articles']) }}</div>
        <div style="font-size:12px;color:#6b7280;margin-top:4px;">Total Berita</div>
    </div>

    <div class="card" style="padding:20px;">
        <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:12px;">
            <div style="width:40px;height:40px;background:#dcfce7;border-radius:10px;display:flex;align-items:center;justify-content:center;">
                <svg style="width:20px;height:20px;" fill="none" stroke="#16a34a" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
            <span style="background:#dcfce7;color:#166534;font-size:11px;font-weight:600;padding:3px 8px;border-radius:999px;">Aktif</span>
        </div>
        <div style="font-size:28px;font-weight:700;color:#111827;line-height:1;">{{ number_format($stats['published']) }}</div>
        <div style="font-size:12px;color:#6b7280;margin-top:4px;">Berita Terbit</div>
    </div>

    <div class="card" style="padding:20px;">
        <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:12px;">
            <div style="width:40px;height:40px;background:#fef3c7;border-radius:10px;display:flex;align-items:center;justify-content:center;">
                <svg style="width:20px;height:20px;" fill="none" stroke="#d97706" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
            </div>
        </div>
        <div style="font-size:28px;font-weight:700;color:#111827;line-height:1;">{{ number_format($stats['total_views']) }}</div>
        <div style="font-size:12px;color:#6b7280;margin-top:4px;">Total Pembaca</div>
    </div>

    <div class="card" style="padding:20px;">
        <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:12px;">
            <div style="width:40px;height:40px;background:#ede9fe;border-radius:10px;display:flex;align-items:center;justify-content:center;">
                <svg style="width:20px;height:20px;" fill="none" stroke="#7c3aed" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
            </div>
        </div>
        <div style="font-size:28px;font-weight:700;color:#111827;line-height:1;">{{ number_format($stats['total_users']) }}</div>
        <div style="font-size:12px;color:#6b7280;margin-top:4px;">Tim Redaksi</div>
    </div>
</div>

{{-- Secondary Stats --}}
<div style="display:grid;grid-template-columns:repeat(3,1fr);gap:16px;margin-bottom:24px;">
    <div class="card" style="padding:16px;display:flex;align-items:center;gap:12px;">
        <div style="width:36px;height:36px;background:#fef3c7;border-radius:8px;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
            <svg style="width:16px;height:16px;" fill="none" stroke="#d97706" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        </div>
        <div><div style="font-size:20px;font-weight:700;color:#111827;">{{ number_format($stats['draft']) }}</div><div style="font-size:11px;color:#6b7280;">Draft / Belum Terbit</div></div>
    </div>
    <div class="card" style="padding:16px;display:flex;align-items:center;gap:12px;">
        <div style="width:36px;height:36px;background:#dbeafe;border-radius:8px;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
            <svg style="width:16px;height:16px;" fill="none" stroke="#1d4ed8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/></svg>
        </div>
        <div><div style="font-size:20px;font-weight:700;color:#111827;">{{ number_format($stats['total_categories']) }}</div><div style="font-size:11px;color:#6b7280;">Kategori Aktif</div></div>
    </div>
    <div class="card" style="padding:16px;display:flex;align-items:center;gap:12px;">
        <div style="width:36px;height:36px;background:#f3e8ff;border-radius:8px;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
            <svg style="width:16px;height:16px;" fill="none" stroke="#9333ea" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 20l4-16m2 16l4-16M6 9h14M4 15h14"/></svg>
        </div>
        <div><div style="font-size:20px;font-weight:700;color:#111827;">{{ number_format($stats['total_tags']) }}</div><div style="font-size:11px;color:#6b7280;">Tag / Label</div></div>
    </div>
</div>

<div style="display:grid;grid-template-columns:2fr 1fr;gap:20px;">

    {{-- Recent Articles --}}
    <div class="card">
        <div style="padding:16px 20px;border-bottom:1px solid #f1f5f9;display:flex;align-items:center;justify-content:space-between;">
            <h3 style="font-size:14px;font-weight:700;color:#111827;margin:0;">Berita Terbaru</h3>
            <a href="{{ route('admin.articles.index') }}" style="font-size:12px;color:#1d4ed8;font-weight:600;text-decoration:none;">Lihat Semua →</a>
        </div>
        <div>
            @foreach($recentArticles as $article)
            <div style="display:flex;align-items:center;gap:12px;padding:12px 20px;border-bottom:1px solid #f8fafc;transition:background .1s;" onmouseover="this.style.background='#f8fafc'" onmouseout="this.style.background=''">
                <div style="width:44px;height:36px;border-radius:8px;overflow:hidden;flex-shrink:0;background:#f1f5f9;">
                    <img src="{{ $article->thumbnail_url }}" alt="" style="width:100%;height:100%;object-fit:cover;">
                </div>
                <div style="flex:1;min-width:0;">
                    <a href="{{ route('admin.articles.edit', $article) }}" style="font-size:13px;font-weight:600;color:#111827;text-decoration:none;display:block;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;" onmouseover="this.style.color='#1d4ed8'" onmouseout="this.style.color='#111827'">{{ $article->title }}</a>
                    <div style="font-size:11px;color:#9ca3af;margin-top:2px;">{{ $article->category->name }} · {{ $article->created_at->diffForHumans() }}</div>
                </div>
                <span class="badge" style="background:{{ $article->status==='published' ? '#dcfce7' : ($article->status==='draft' ? '#fef3c7' : '#f3f4f6') }};color:{{ $article->status==='published' ? '#166534' : ($article->status==='draft' ? '#92400e' : '#374151') }};flex-shrink:0;">
                    {{ ucfirst($article->status) }}
                </span>
            </div>
            @endforeach
        </div>
    </div>

    {{-- Right --}}
    <div style="display:flex;flex-direction:column;gap:16px;">

        {{-- Popular --}}
        <div class="card">
            <div style="padding:16px 20px;border-bottom:1px solid #f1f5f9;">
                <h3 style="font-size:14px;font-weight:700;color:#111827;margin:0;">Terpopuler</h3>
            </div>
            <div style="padding:16px 20px;">
                @foreach($popularArticles as $i => $art)
                <div style="display:flex;align-items:flex-start;gap:12px;{{ !$loop->last ? 'margin-bottom:14px;' : '' }}">
                    <span style="font-size:22px;font-weight:800;color:#e5e7eb;line-height:1;width:22px;flex-shrink:0;">{{ $i+1 }}</span>
                    <div>
                        <a href="{{ route('admin.articles.edit', $art) }}" style="font-size:12px;font-weight:600;color:#374151;text-decoration:none;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden;line-height:1.4;" onmouseover="this.style.color='#1d4ed8'" onmouseout="this.style.color='#374151'">{{ $art->title }}</a>
                        <div style="font-size:11px;color:#9ca3af;margin-top:2px;">{{ number_format($art->views) }} views</div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        {{-- Quick Actions --}}
        <div class="card" style="padding:16px 20px;">
            <h3 style="font-size:13px;font-weight:700;color:#111827;margin:0 0 12px;">Aksi Cepat</h3>
            <div style="display:flex;flex-direction:column;gap:8px;">
                <a href="{{ route('admin.articles.create') }}" class="btn-primary" style="justify-content:center;">
                    <svg style="width:15px;height:15px;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    Tulis Berita Baru
                </a>
                <a href="{{ route('admin.categories.index') }}" class="btn-secondary" style="justify-content:center;">Kelola Kategori</a>
                <a href="{{ route('home') }}" target="_blank" class="btn-secondary" style="justify-content:center;">Lihat Website</a>
            </div>
        </div>
    </div>
</div>
@endsection
