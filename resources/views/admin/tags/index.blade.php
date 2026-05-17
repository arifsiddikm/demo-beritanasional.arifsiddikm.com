@extends('layouts.admin')
@section('title', 'Kelola Tag')
@section('page-title', 'Kelola Tag / Label')
@section('page-breadcrumb', 'Manajemen tag berita')

@section('content')
<div style="display:grid;grid-template-columns:300px 1fr;gap:20px;align-items:start;">

    <div class="card" style="padding:20px;">
        <h3 style="font-size:14px;font-weight:700;color:#111827;margin:0 0 16px;padding-bottom:12px;border-bottom:1px solid #f1f5f9;">Tambah Tag Baru</h3>
        <form method="POST" action="{{ route('admin.tags.store') }}">
            @csrf
            <div style="margin-bottom:14px;">
                <label class="form-label">Nama Tag <span style="color:#dc2626;">*</span></label>
                <input type="text" name="name" value="{{ old('name') }}" class="form-input" required placeholder="cth: Pilkada, APBN, ...">
                @error('name')<span class="field-error">{{ $message }}</span>@enderror
            </div>
            <button type="submit" class="btn-primary" style="width:100%;justify-content:center;">
                <svg style="width:15px;height:15px;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                Tambah Tag
            </button>
        </form>
    </div>

    <div class="card">
        <div style="padding:16px 20px;border-bottom:1px solid #f1f5f9;">
            <h3 style="font-size:14px;font-weight:700;color:#111827;margin:0;">Daftar Tag ({{ $tags->count() }})</h3>
        </div>
        <div style="padding:20px;display:flex;flex-wrap:wrap;gap:10px;">
            @forelse($tags as $tag)
            <div style="display:inline-flex;align-items:center;gap:6px;background:#f8fafc;border:1.5px solid #e5e7eb;border-radius:999px;padding:6px 12px;">
                <span style="font-size:13px;font-weight:500;color:#374151;">#{{ $tag->name }}</span>
                <span style="font-size:11px;color:#9ca3af;background:#e5e7eb;border-radius:999px;padding:1px 7px;">{{ $tag->articles_count }}</span>
                <button onclick="openEditTag({{ $tag->id }}, '{{ addslashes($tag->name) }}')"
                    style="display:flex;align-items:center;padding:2px;color:#9ca3af;background:none;border:none;cursor:pointer;border-radius:4px;transition:color .15s;" title="Edit"
                    onmouseover="this.style.color='#1d4ed8'" onmouseout="this.style.color='#9ca3af'">
                    <svg style="width:13px;height:13px;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                </button>
                <form id="delTag{{ $tag->id }}" method="POST" action="{{ route('admin.tags.destroy', $tag) }}" style="display:none;">@csrf @method('DELETE')</form>
                <button onclick="confirmDelete('delTag{{ $tag->id }}', '#{{ addslashes($tag->name) }}')"
                    style="display:flex;align-items:center;padding:2px;color:#9ca3af;background:none;border:none;cursor:pointer;border-radius:4px;transition:color .15s;" title="Hapus"
                    onmouseover="this.style.color='#dc2626'" onmouseout="this.style.color='#9ca3af'">
                    <svg style="width:13px;height:13px;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
            @empty
            <p style="color:#9ca3af;font-size:13px;width:100%;text-align:center;padding:24px 0;">Belum ada tag.</p>
            @endforelse
        </div>
    </div>
</div>

{{-- Edit Modal --}}
<div id="editTagModal" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,.5);z-index:100;display:none;align-items:center;justify-content:center;padding:16px;">
    <div style="background:#fff;border-radius:14px;box-shadow:0 20px 60px rgba(0,0,0,.2);width:100%;max-width:380px;padding:24px;">
        <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:16px;">
            <h3 style="font-size:15px;font-weight:700;color:#111827;margin:0;">Edit Tag</h3>
            <button onclick="closeEditTag()" style="background:none;border:none;cursor:pointer;color:#9ca3af;padding:4px;" onmouseover="this.style.color='#111'" onmouseout="this.style.color='#9ca3af'">
                <svg style="width:18px;height:18px;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>
        <form id="editTagForm" method="POST">
            @csrf @method('PUT')
            <div style="margin-bottom:16px;">
                <label class="form-label">Nama Tag</label>
                <input type="text" name="name" id="editTagName" class="form-input" required>
            </div>
            <div style="display:flex;gap:8px;">
                <button type="submit" class="btn-primary" style="flex:1;justify-content:center;">Simpan</button>
                <button type="button" onclick="closeEditTag()" class="btn-secondary">Batal</button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
function openEditTag(id, name) {
    document.getElementById('editTagName').value = name;
    document.getElementById('editTagForm').action = '/webmin/tags/' + id;
    const modal = document.getElementById('editTagModal');
    modal.style.display = 'flex';
}
function closeEditTag() {
    document.getElementById('editTagModal').style.display = 'none';
}
document.getElementById('editTagModal').addEventListener('click', function(e) {
    if (e.target === this) closeEditTag();
});
</script>
@endpush
@endsection
