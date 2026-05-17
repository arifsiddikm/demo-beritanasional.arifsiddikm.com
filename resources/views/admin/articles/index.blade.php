@extends('layouts.admin')
@section('title', 'Kelola Berita')
@section('page-title', 'Kelola Berita')
@section('page-breadcrumb', 'Daftar semua artikel berita')

@section('content')
<div class="card">
    {{-- Filter Bar --}}
    <div style="padding:16px 20px;border-bottom:1px solid #f1f5f9;">
        <div style="display:flex;flex-wrap:wrap;gap:10px;align-items:center;justify-content:space-between;">
            <form method="GET" style="display:flex;flex-wrap:wrap;gap:8px;flex:1;">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari judul berita..."
                    class="form-input" style="flex:1;min-width:200px;max-width:280px;">
                <select name="status" class="form-select" style="width:auto;min-width:140px;">
                    <option value="">Semua Status</option>
                    <option value="published" {{ request('status')=='published'?'selected':'' }}>Published</option>
                    <option value="draft" {{ request('status')=='draft'?'selected':'' }}>Draft</option>
                    <option value="archived" {{ request('status')=='archived'?'selected':'' }}>Archived</option>
                </select>
                <select name="category_id" class="form-select" style="width:auto;min-width:150px;">
                    <option value="">Semua Kategori</option>
                    @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" {{ request('category_id')==$cat->id?'selected':'' }}>{{ $cat->name }}</option>
                    @endforeach
                </select>
                <button type="submit" class="btn-primary">Filter</button>
                @if(request()->hasAny(['search','status','category_id']))
                <a href="{{ route('admin.articles.index') }}" class="btn-secondary">Reset</a>
                @endif
            </form>
            <a href="{{ route('admin.articles.create') }}" class="btn-primary" style="flex-shrink:0;">
                <svg style="width:15px;height:15px;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                Tulis Berita
            </a>
        </div>
    </div>

    {{-- Table --}}
    <div style="overflow-x:auto;">
        <table style="width:100%;border-collapse:collapse;font-size:13.5px;">
            <thead>
                <tr style="background:#f8fafc;border-bottom:1px solid #f1f5f9;">
                    <th style="padding:10px 20px;text-align:left;font-size:11px;font-weight:700;color:#6b7280;text-transform:uppercase;letter-spacing:.05em;">Berita</th>
                    <th style="padding:10px 16px;text-align:left;font-size:11px;font-weight:700;color:#6b7280;text-transform:uppercase;letter-spacing:.05em;">Kategori</th>
                    <th style="padding:10px 16px;text-align:left;font-size:11px;font-weight:700;color:#6b7280;text-transform:uppercase;letter-spacing:.05em;">Status</th>
                    <th style="padding:10px 16px;text-align:left;font-size:11px;font-weight:700;color:#6b7280;text-transform:uppercase;letter-spacing:.05em;">Views</th>
                    <th style="padding:10px 16px;text-align:left;font-size:11px;font-weight:700;color:#6b7280;text-transform:uppercase;letter-spacing:.05em;">Tanggal</th>
                    <th style="padding:10px 16px;text-align:center;font-size:11px;font-weight:700;color:#6b7280;text-transform:uppercase;letter-spacing:.05em;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($articles as $article)
                <tr style="border-bottom:1px solid #f8fafc;" onmouseover="this.style.background='#f8fafc'" onmouseout="this.style.background=''">
                    <td style="padding:12px 20px;">
                        <div style="display:flex;align-items:center;gap:12px;">
                            <div style="width:52px;height:38px;border-radius:8px;overflow:hidden;flex-shrink:0;background:#f1f5f9;">
                                <img src="{{ $article->thumbnail_url }}" alt="" style="width:100%;height:100%;object-fit:cover;">
                            </div>
                            <div style="min-width:0;">
                                <div style="font-size:13px;font-weight:600;color:#111827;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;max-width:260px;">{{ $article->title }}</div>
                                <div style="font-size:11px;color:#9ca3af;margin-top:2px;">by {{ $article->user->name }}</div>
                            </div>
                        </div>
                    </td>
                    <td style="padding:12px 16px;">
                        <span class="badge" style="background:{{ $article->category->color }}20;color:{{ $article->category->color }};border:1px solid {{ $article->category->color }}40;">
                            {{ $article->category->name }}
                        </span>
                    </td>
                    <td style="padding:12px 16px;">
                        <span class="badge" style="background:{{ $article->status==='published' ? '#dcfce7' : ($article->status==='draft' ? '#fef3c7' : '#f3f4f6') }};color:{{ $article->status==='published' ? '#166534' : ($article->status==='draft' ? '#92400e' : '#4b5563') }};">
                            {{ ucfirst($article->status) }}
                        </span>
                        @if($article->is_featured)
                        <span class="badge" style="background:#dbeafe;color:#1d4ed8;margin-left:4px;">Featured</span>
                        @endif
                        @if($article->is_breaking)
                        <span class="badge" style="background:#fee2e2;color:#dc2626;margin-left:4px;">Breaking</span>
                        @endif
                    </td>
                    <td style="padding:12px 16px;font-size:12px;color:#6b7280;">{{ number_format($article->views) }}</td>
                    <td style="padding:12px 16px;font-size:12px;color:#9ca3af;">{{ $article->created_at->format('d M Y') }}</td>
                    <td style="padding:12px 16px;">
                        <div style="display:flex;align-items:center;justify-content:center;gap:6px;">
                            <a href="{{ route('article.show', $article->slug) }}" target="_blank"
                               style="display:inline-flex;align-items:center;padding:6px;color:#9ca3af;border-radius:6px;transition:all .15s;text-decoration:none;" title="Lihat"
                               onmouseover="this.style.color='#1d4ed8';this.style.background='#eff6ff'" onmouseout="this.style.color='#9ca3af';this.style.background=''">
                                <svg style="width:15px;height:15px;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                            </a>
                            <a href="{{ route('admin.articles.edit', $article) }}"
                               style="display:inline-flex;align-items:center;padding:6px;color:#9ca3af;border-radius:6px;transition:all .15s;text-decoration:none;" title="Edit"
                               onmouseover="this.style.color='#1d4ed8';this.style.background='#eff6ff'" onmouseout="this.style.color='#9ca3af';this.style.background=''">
                                <svg style="width:15px;height:15px;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                            </a>
                            <button onclick="confirmDelete('delArticle{{ $article->id }}', '{{ addslashes($article->title) }}')"
                               style="display:inline-flex;align-items:center;padding:6px;color:#9ca3af;border-radius:6px;transition:all .15s;background:transparent;border:none;cursor:pointer;" title="Hapus"
                               onmouseover="this.style.color='#dc2626';this.style.background='#fef2f2'" onmouseout="this.style.color='#9ca3af';this.style.background=''">
                                <svg style="width:15px;height:15px;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                            </button>
                            <form id="delArticle{{ $article->id }}" method="POST" action="{{ route('admin.articles.destroy', $article) }}" style="display:none;">
                                @csrf @method('DELETE')
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" style="text-align:center;padding:48px;color:#9ca3af;">
                        <svg style="width:40px;height:40px;margin:0 auto 12px;color:#e5e7eb;display:block;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                        Belum ada berita
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($articles->hasPages())
    <div style="padding:16px 20px;border-top:1px solid #f1f5f9;">
        {{ $articles->links() }}
    </div>
    @endif
</div>
@endsection
