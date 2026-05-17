@extends('layouts.admin')
@section('title', 'Edit Berita')
@section('page-title', 'Edit Berita')
@section('page-breadcrumb', 'Perbarui: ' . Str::limit($article->title, 55))

@section('content')
<form method="POST" action="{{ route('admin.articles.update', $article) }}" enctype="multipart/form-data">
    @csrf @method('PUT')
    <div style="display:grid;grid-template-columns:1fr 300px;gap:20px;align-items:start;">

        {{-- LEFT --}}
        <div style="display:flex;flex-direction:column;gap:16px;">

            <div class="card" style="padding:20px;">
                <div style="margin-bottom:16px;">
                    <label class="form-label">Judul Berita <span style="color:#dc2626;">*</span></label>
                    <input type="text" name="title" value="{{ old('title', $article->title) }}" class="form-input"
                        style="font-size:16px;font-weight:600;" required>
                    @error('title')<span class="field-error">{{ $message }}</span>@enderror
                </div>
                <div>
                    <label class="form-label">Kutipan / Excerpt</label>
                    <textarea name="excerpt" rows="2" class="form-textarea">{{ old('excerpt', $article->excerpt) }}</textarea>
                </div>
            </div>

            <div class="card" style="padding:20px;">
                <label class="form-label">Isi Berita <span style="color:#dc2626;">*</span></label>
                <textarea name="content" id="contentEditor" class="form-textarea" rows="18">{{ old('content', $article->content) }}</textarea>
                @error('content')<span class="field-error">{{ $message }}</span>@enderror
            </div>

            <div class="card" style="padding:20px;">
                <h3 style="font-size:13px;font-weight:700;color:#374151;margin:0 0 16px;padding-bottom:10px;border-bottom:1px solid #f1f5f9;">Pengaturan SEO & Sumber</h3>
                <div style="margin-bottom:14px;">
                    <label class="form-label">Meta Title</label>
                    <input type="text" name="meta_title" value="{{ old('meta_title', $article->meta_title) }}" class="form-input">
                </div>
                <div style="margin-bottom:14px;">
                    <label class="form-label">Meta Description</label>
                    <textarea name="meta_description" rows="2" class="form-textarea">{{ old('meta_description', $article->meta_description) }}</textarea>
                </div>
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;">
                    <div>
                        <label class="form-label">Nama Sumber</label>
                        <input type="text" name="source" value="{{ old('source', $article->source) }}" class="form-input">
                    </div>
                    <div>
                        <label class="form-label">URL Sumber</label>
                        <input type="url" name="source_url" value="{{ old('source_url', $article->source_url) }}" class="form-input">
                    </div>
                </div>
            </div>

            {{-- SUBMIT BUTTON - BOTTOM LEFT --}}
            <div class="card" style="padding:16px 20px;">
                <div style="display:flex;gap:10px;align-items:center;">
                    <button type="submit" class="btn-primary" style="padding:11px 28px;font-size:14px;">
                        <svg style="width:16px;height:16px;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"/></svg>
                        Perbarui Berita
                    </button>
                    <a href="{{ route('admin.articles.index') }}" class="btn-secondary" style="padding:11px 20px;">Batal</a>
                    <a href="{{ route('article.show', $article->slug) }}" target="_blank" class="btn-secondary" style="padding:11px 20px;font-size:12px;">
                        Lihat →
                    </a>
                </div>
            </div>
        </div>

        {{-- RIGHT --}}
        <div style="display:flex;flex-direction:column;gap:16px;">

            <div class="card" style="padding:18px;">
                <h3 style="font-size:13px;font-weight:700;color:#374151;margin:0 0 14px;padding-bottom:10px;border-bottom:1px solid #f1f5f9;">Pengaturan Publikasi</h3>
                <div style="margin-bottom:12px;">
                    <label class="form-label">Status <span style="color:#dc2626;">*</span></label>
                    <select name="status" class="form-select" required>
                        <option value="draft" {{ old('status',$article->status)=='draft'?'selected':'' }}>📝 Draft</option>
                        <option value="published" {{ old('status',$article->status)=='published'?'selected':'' }}>✅ Published</option>
                        <option value="archived" {{ old('status',$article->status)=='archived'?'selected':'' }}>📦 Archived</option>
                    </select>
                </div>
                <div style="margin-bottom:14px;">
                    <label class="form-label">Tanggal Publikasi</label>
                    <input type="text" name="published_at" id="publishedAt"
                        value="{{ old('published_at', $article->published_at?->format('Y-m-d H:i')) }}"
                        class="form-input" placeholder="Pilih tanggal & waktu...">
                </div>
                <div style="display:flex;flex-direction:column;gap:8px;">
                    <label style="display:flex;align-items:flex-start;gap:10px;cursor:pointer;padding:10px;border-radius:8px;border:1.5px solid #e5e7eb;background:#f8fafc;">
                        <input type="hidden" name="is_featured" value="0">
                        <input type="checkbox" name="is_featured" value="1"
                            {{ old('is_featured', $article->is_featured) ? 'checked' : '' }}
                            style="margin-top:1px;">
                        <div>
                            <div style="font-size:13px;font-weight:600;color:#374151;">⭐ Featured / Unggulan</div>
                            <div style="font-size:11px;color:#9ca3af;margin-top:2px;">Tampilkan di bagian utama homepage</div>
                        </div>
                    </label>
                    <label style="display:flex;align-items:flex-start;gap:10px;cursor:pointer;padding:10px;border-radius:8px;border:1.5px solid #e5e7eb;background:#f8fafc;">
                        <input type="hidden" name="is_breaking" value="0">
                        <input type="checkbox" name="is_breaking" value="1"
                            {{ old('is_breaking', $article->is_breaking) ? 'checked' : '' }}
                            style="margin-top:1px;accent-color:#dc2626;">
                        <div>
                            <div style="font-size:13px;font-weight:600;color:#374151;">🔴 Breaking News</div>
                            <div style="font-size:11px;color:#9ca3af;margin-top:2px;">Tampilkan di ticker breaking news</div>
                        </div>
                    </label>
                </div>
            </div>

            {{-- Category --}}
            <div class="card" style="padding:18px;">
                <h3 style="font-size:13px;font-weight:700;color:#374151;margin:0 0 12px;padding-bottom:10px;border-bottom:1px solid #f1f5f9;">Kategori <span style="color:#dc2626;">*</span></h3>
                <div style="display:flex;flex-direction:column;gap:2px;max-height:220px;overflow-y:auto;">
                    @foreach($categories as $cat)
                    <label style="display:flex;align-items:center;gap:10px;padding:8px 10px;border-radius:8px;cursor:pointer;" onmouseover="this.style.background='#f8fafc'" onmouseout="this.style.background=''">
                        <input type="radio" name="category_id" value="{{ $cat->id }}"
                            {{ old('category_id', $article->category_id) == $cat->id ? 'checked' : '' }}>
                        <span style="width:10px;height:10px;border-radius:50%;background:{{ $cat->color }};flex-shrink:0;"></span>
                        <span style="font-size:13px;font-weight:500;color:#374151;">{{ $cat->name }}</span>
                    </label>
                    @endforeach
                </div>
                @error('category_id')<span class="field-error">{{ $message }}</span>@enderror
            </div>

            {{-- Tags - FIX: pre-select berdasarkan article tags --}}
            <div class="card" style="padding:18px;">
                <h3 style="font-size:13px;font-weight:700;color:#374151;margin:0 0 12px;padding-bottom:10px;border-bottom:1px solid #f1f5f9;">Tag / Label</h3>
                @php
                    $selectedTagIds = old('tags', $article->tags->pluck('id')->toArray());
                @endphp
                <div style="display:flex;flex-wrap:wrap;gap:6px;">
                    @foreach($tags as $tag)
                    @php $isSelected = in_array($tag->id, $selectedTagIds); @endphp
                    <label style="cursor:pointer;">
                        <input type="checkbox" name="tags[]" value="{{ $tag->id }}"
                            {{ $isSelected ? 'checked' : '' }}
                            style="display:none;" id="tagcb_{{ $tag->id }}">
                        <span onclick="toggleTag({{ $tag->id }})" id="taglabel_{{ $tag->id }}"
                            style="display:inline-block;font-size:12px;padding:4px 12px;border-radius:999px;cursor:pointer;transition:all .15s;user-select:none;
                            {{ $isSelected ? 'background:#1d4ed8;color:#fff;border:1.5px solid #1d4ed8;' : 'background:transparent;color:#6b7280;border:1.5px solid #d1d5db;' }}"
                        >#{{ $tag->name }}</span>
                    </label>
                    @endforeach
                </div>
            </div>

            {{-- Thumbnail --}}
            <div class="card" style="padding:18px;">
                <h3 style="font-size:13px;font-weight:700;color:#374151;margin:0 0 12px;padding-bottom:10px;border-bottom:1px solid #f1f5f9;">Thumbnail</h3>
                @if($article->thumbnail)
                <div style="margin-bottom:10px;">
                    <img src="{{ $article->thumbnail_url }}" alt="" style="width:100%;border-radius:8px;max-height:130px;object-fit:cover;">
                    <p style="font-size:11px;color:#9ca3af;margin:5px 0 0;">Thumbnail saat ini. Upload baru untuk mengganti.</p>
                </div>
                @endif
                <label style="display:block;border:2px dashed #d1d5db;border-radius:10px;padding:16px;text-align:center;cursor:pointer;transition:border-color .15s;" onmouseover="this.style.borderColor='#1d4ed8'" onmouseout="this.style.borderColor='#d1d5db'">
                    <input type="file" name="thumbnail" id="thumbnailInput" style="display:none;" accept="image/jpeg,image/png,image/webp">
                    <div id="thumbPlaceholder">
                        <p style="font-size:12px;color:#9ca3af;margin:0;">Klik untuk upload gambar baru</p>
                        <p style="font-size:11px;color:#d1d5db;margin:4px 0 0;">JPG, PNG, WEBP · Maks 3MB</p>
                    </div>
                    <img id="thumbPreview" src="" alt="" style="display:none;width:100%;border-radius:8px;max-height:130px;object-fit:cover;">
                </label>
                <div style="margin-top:10px;">
                    <label class="form-label" style="font-size:12px;">Caption Gambar</label>
                    <input type="text" name="thumbnail_caption"
                        value="{{ old('thumbnail_caption', $article->thumbnail_caption) }}"
                        class="form-input" style="font-size:12px;" placeholder="Keterangan foto (opsional)">
                </div>
            </div>
        </div>
    </div>
</form>

@push('styles')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
<style>
.ck-editor__editable_inline{min-height:360px!important;font-size:14px!important;}
.ck.ck-toolbar{border-radius:8px 8px 0 0!important;border-color:#d1d5db!important;}
.ck.ck-editor__main>.ck-editor__editable{border-color:#d1d5db!important;border-radius:0 0 8px 8px!important;}
.ck.ck-editor__main>.ck-editor__editable.ck-focused{border-color:#1d4ed8!important;box-shadow:0 0 0 3px rgba(29,78,216,.1)!important;}
</style>
@endpush

@push('scripts')
<script src="https://cdn.ckeditor.com/ckeditor5/41.4.2/classic/ckeditor.js"></script>
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script src="https://cdn.jsdelivr.net/npm/flatpickr/dist/l10n/id.js"></script>
<script>
ClassicEditor.create(document.querySelector('#contentEditor'), {
    toolbar: ['heading','|','bold','italic','underline','strikethrough','|','bulletedList','numberedList','blockQuote','|','link','insertTable','|','undo','redo'],
}).catch(console.error);

flatpickr('#publishedAt', {
    locale: 'id', enableTime: true, dateFormat: 'Y-m-d H:i', time_24hr: true
});

document.getElementById('thumbnailInput').addEventListener('change', function(e) {
    const file = e.target.files[0]; if (!file) return;
    const reader = new FileReader();
    reader.onload = e => {
        document.getElementById('thumbPlaceholder').style.display = 'none';
        const p = document.getElementById('thumbPreview'); p.src = e.target.result; p.style.display = 'block';
    };
    reader.readAsDataURL(file);
});

function toggleTag(id) {
    const cb  = document.getElementById('tagcb_' + id);
    const lbl = document.getElementById('taglabel_' + id);
    if (!cb || !lbl) return;
    cb.checked = !cb.checked;
    if (cb.checked) {
        lbl.style.background = '#1d4ed8'; lbl.style.color = '#fff'; lbl.style.border = '1.5px solid #1d4ed8';
    } else {
        lbl.style.background = 'transparent'; lbl.style.color = '#6b7280'; lbl.style.border = '1.5px solid #d1d5db';
    }
}
</script>
@endpush
@endsection
