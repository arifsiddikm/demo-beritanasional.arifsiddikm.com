@extends('layouts.admin')
@section('title', 'Kelola Kategori')
@section('page-title', 'Kelola Kategori')
@section('page-breadcrumb', 'Manajemen kategori berita')

@section('content')
<div style="display:grid;grid-template-columns:340px 1fr;gap:20px;align-items:start;">

    {{-- Add Form --}}
    <div class="card" style="padding:20px;">
        <h3 style="font-size:14px;font-weight:700;color:#111827;margin:0 0 16px;padding-bottom:12px;border-bottom:1px solid #f1f5f9;">Tambah Kategori Baru</h3>
        <form method="POST" action="{{ route('admin.categories.store') }}">
            @csrf
            <div style="margin-bottom:14px;">
                <label class="form-label">Nama Kategori <span style="color:#dc2626;">*</span></label>
                <input type="text" name="name" value="{{ old('name') }}" class="form-input" required placeholder="cth: Politik, Ekonomi...">
                @error('name')<span class="field-error">{{ $message }}</span>@enderror
            </div>
            <div style="margin-bottom:14px;">
                <label class="form-label">Deskripsi</label>
                <textarea name="description" rows="2" class="form-textarea" placeholder="Deskripsi singkat kategori...">{{ old('description') }}</textarea>
            </div>
            <div style="margin-bottom:14px;">
                <label class="form-label">Warna Label</label>
                <div style="display:flex;align-items:center;gap:12px;">
                    <input type="color" name="color" value="{{ old('color', '#1d4ed8') }}" style="width:56px;height:40px;padding:2px 4px;border:1.5px solid #d1d5db;border-radius:8px;cursor:pointer;">
                    <span style="font-size:12px;color:#6b7280;">Warna untuk badge kategori di website</span>
                </div>
            </div>
            <div style="margin-bottom:18px;">
                <label style="display:flex;align-items:center;gap:10px;cursor:pointer;padding:10px;border-radius:8px;border:1.5px solid #e5e7eb;background:#f8fafc;">
                    <input type="hidden" name="is_active" value="0">
                    <input type="checkbox" name="is_active" value="1" {{ old('is_active', true) ? 'checked' : '' }}>
                    <div>
                        <div style="font-size:13px;font-weight:600;color:#374151;">Aktif</div>
                        <div style="font-size:11px;color:#9ca3af;margin-top:1px;">Tampilkan di menu navigasi website</div>
                    </div>
                </label>
            </div>
            <button type="submit" class="btn-primary" style="width:100%;justify-content:center;">
                <svg style="width:15px;height:15px;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                Tambah Kategori
            </button>
        </form>
    </div>

    {{-- List --}}
    <div class="card">
        <div style="padding:16px 20px;border-bottom:1px solid #f1f5f9;display:flex;align-items:center;justify-content:space-between;">
            <h3 style="font-size:14px;font-weight:700;color:#111827;margin:0;">Daftar Kategori ({{ $categories->count() }})</h3>
        </div>
        <div>
            @forelse($categories as $cat)
            <div>
                <div style="display:flex;align-items:center;gap:12px;padding:14px 20px;border-bottom:1px solid #f8fafc;">
                    <div style="width:12px;height:12px;border-radius:50%;background:{{ $cat->color }};flex-shrink:0;"></div>
                    <div style="flex:1;min-width:0;">
                        <div style="font-size:14px;font-weight:600;color:#111827;">{{ $cat->name }}</div>
                        <div style="font-size:11px;color:#9ca3af;margin-top:2px;">
                            {{ $cat->articles_count }} artikel
                            @if(!$cat->is_active)<span style="color:#dc2626;margin-left:6px;">· Nonaktif</span>@endif
                        </div>
                    </div>
                    <div style="display:flex;gap:6px;flex-shrink:0;">
                        <button onclick="toggleEdit('cat{{ $cat->id }}')" class="btn-secondary btn-sm">Edit</button>
                        <form id="delCat{{ $cat->id }}" method="POST" action="{{ route('admin.categories.destroy', $cat) }}" style="display:none;">@csrf @method('DELETE')</form>
                        <button onclick="confirmDelete('delCat{{ $cat->id }}', '{{ addslashes($cat->name) }}')" class="btn-danger btn-sm">Hapus</button>
                    </div>
                </div>
                {{-- Edit Row --}}
                <div id="cat{{ $cat->id }}" style="display:none;background:#f8fafc;padding:16px 20px;border-bottom:1px solid #f1f5f9;">
                    <form method="POST" action="{{ route('admin.categories.update', $cat) }}">
                        @csrf @method('PUT')
                        <div style="display:grid;grid-template-columns:1fr 1fr 80px;gap:10px;margin-bottom:10px;">
                            <div>
                                <label class="form-label" style="font-size:12px;">Nama</label>
                                <input type="text" name="name" value="{{ $cat->name }}" class="form-input" required>
                            </div>
                            <div>
                                <label class="form-label" style="font-size:12px;">Deskripsi</label>
                                <input type="text" name="description" value="{{ $cat->description }}" class="form-input">
                            </div>
                            <div>
                                <label class="form-label" style="font-size:12px;">Warna</label>
                                <input type="color" name="color" value="{{ $cat->color }}" style="width:100%;height:40px;padding:2px 4px;border:1.5px solid #d1d5db;border-radius:8px;cursor:pointer;">
                            </div>
                        </div>
                        <div style="display:flex;align-items:center;gap:12px;">
                            <label style="display:flex;align-items:center;gap:8px;cursor:pointer;font-size:13px;font-weight:500;color:#374151;">
                                <input type="hidden" name="is_active" value="0">
                                <input type="checkbox" name="is_active" value="1" {{ $cat->is_active ? 'checked' : '' }}>
                                Aktif
                            </label>
                            <button type="submit" class="btn-primary btn-sm">Simpan</button>
                            <button type="button" onclick="toggleEdit('cat{{ $cat->id }}')" class="btn-secondary btn-sm">Batal</button>
                        </div>
                    </form>
                </div>
            </div>
            @empty
            <div style="text-align:center;padding:48px;color:#9ca3af;font-size:13px;">Belum ada kategori.</div>
            @endforelse
        </div>
    </div>
</div>

@push('scripts')
<script>function toggleEdit(id){const el=document.getElementById(id);el.style.display=el.style.display==='none'?'block':'none';}</script>
@endpush
@endsection
