@extends('layouts.admin')
@section('title', 'Kelola Pengguna')
@section('page-title', 'Kelola Pengguna')
@section('page-breadcrumb', 'Manajemen akun tim redaksi')

@section('content')
<div style="display:grid;grid-template-columns:340px 1fr;gap:20px;align-items:start;">

    {{-- Add Form --}}
    <div class="card" style="padding:20px;">
        <h3 style="font-size:14px;font-weight:700;color:#111827;margin:0 0 16px;padding-bottom:12px;border-bottom:1px solid #f1f5f9;">Tambah Pengguna Baru</h3>
        <form method="POST" action="{{ route('admin.users.store') }}">
            @csrf
            <div style="margin-bottom:12px;">
                <label class="form-label">Nama Lengkap <span style="color:#dc2626;">*</span></label>
                <input type="text" name="name" value="{{ old('name') }}" class="form-input" required placeholder="John Doe">
                @error('name')<span class="field-error">{{ $message }}</span>@enderror
            </div>
            <div style="margin-bottom:12px;">
                <label class="form-label">Username <span style="color:#dc2626;">*</span></label>
                <input type="text" name="username" value="{{ old('username') }}" class="form-input" required placeholder="johndoe">
                @error('username')<span class="field-error">{{ $message }}</span>@enderror
            </div>
            <div style="margin-bottom:12px;">
                <label class="form-label">Email <span style="color:#dc2626;">*</span></label>
                <input type="email" name="email" value="{{ old('email') }}" class="form-input" required placeholder="john@example.com">
                @error('email')<span class="field-error">{{ $message }}</span>@enderror
            </div>
            <div style="margin-bottom:12px;">
                <label class="form-label">Password <span style="color:#dc2626;">*</span></label>
                <input type="password" name="password" class="form-input" required placeholder="Min. 8 karakter">
                @error('password')<span class="field-error">{{ $message }}</span>@enderror
            </div>
            <div style="margin-bottom:12px;">
                <label class="form-label">Konfirmasi Password <span style="color:#dc2626;">*</span></label>
                <input type="password" name="password_confirmation" class="form-input" required>
            </div>
            <div style="margin-bottom:14px;">
                <label class="form-label">Role <span style="color:#dc2626;">*</span></label>
                <select name="role" class="form-select" required>
                    <option value="editor" {{ old('role')=='editor'?'selected':'' }}>Editor</option>
                    <option value="admin" {{ old('role')=='admin'?'selected':'' }}>Admin</option>
                </select>
            </div>
            <div style="margin-bottom:18px;">
                <label style="display:flex;align-items:center;gap:10px;cursor:pointer;padding:10px;border-radius:8px;border:1.5px solid #e5e7eb;background:#f8fafc;">
                    <input type="hidden" name="is_active" value="0">
                    <input type="checkbox" name="is_active" value="1" {{ old('is_active', true) ? 'checked' : '' }}>
                    <div>
                        <div style="font-size:13px;font-weight:600;color:#374151;">Akun Aktif</div>
                        <div style="font-size:11px;color:#9ca3af;margin-top:1px;">Pengguna dapat login ke panel</div>
                    </div>
                </label>
            </div>
            <button type="submit" class="btn-primary" style="width:100%;justify-content:center;">
                <svg style="width:15px;height:15px;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/></svg>
                Tambah Pengguna
            </button>
        </form>
    </div>

    {{-- User List --}}
    <div class="card">
        <div style="padding:16px 20px;border-bottom:1px solid #f1f5f9;">
            <h3 style="font-size:14px;font-weight:700;color:#111827;margin:0;">Tim Redaksi ({{ $users->count() }} pengguna)</h3>
        </div>
        <div>
            @foreach($users as $user)
            <div style="display:flex;align-items:center;gap:14px;padding:14px 20px;border-bottom:1px solid #f8fafc;" onmouseover="this.style.background='#f8fafc'" onmouseout="this.style.background=''">
                <img src="{{ $user->avatar_url }}" alt="{{ $user->name }}" style="width:42px;height:42px;border-radius:50%;object-fit:cover;border:2px solid #e5e7eb;flex-shrink:0;">
                <div style="flex:1;min-width:0;">
                    <div style="font-size:13.5px;font-weight:600;color:#111827;display:flex;align-items:center;gap:8px;">
                        {{ $user->name }}
                        @if($user->id === auth()->id())
                        <span style="font-size:11px;color:#6b7280;font-weight:400;">(Anda)</span>
                        @endif
                    </div>
                    <div style="font-size:12px;color:#9ca3af;margin-top:2px;">{{ $user->email }} · {{ $user->articles_count }} artikel</div>
                </div>
                <div style="display:flex;align-items:center;gap:6px;flex-shrink:0;">
                    <span class="badge" style="background:{{ $user->role==='admin' ? '#ede9fe' : '#dbeafe' }};color:{{ $user->role==='admin' ? '#6d28d9' : '#1d4ed8' }};">
                        {{ ucfirst($user->role) }}
                    </span>
                    <span class="badge" style="background:{{ $user->is_active ? '#dcfce7' : '#fee2e2' }};color:{{ $user->is_active ? '#166534' : '#991b1b' }};">
                        {{ $user->is_active ? 'Aktif' : 'Nonaktif' }}
                    </span>
                    <button onclick="openEditUser({{ $user->id }})" class="btn-secondary btn-sm">Edit</button>
                    @if($user->id !== auth()->id())
                    <form id="delUser{{ $user->id }}" method="POST" action="{{ route('admin.users.destroy', $user) }}" style="display:none;">@csrf @method('DELETE')</form>
                    <button onclick="confirmDelete('delUser{{ $user->id }}', '{{ addslashes($user->name) }}')" class="btn-danger btn-sm">Hapus</button>
                    @endif
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>

{{-- Edit Modal --}}
<div id="editUserModal" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,.5);z-index:100;align-items:center;justify-content:center;padding:16px;">
    <div style="background:#fff;border-radius:14px;box-shadow:0 20px 60px rgba(0,0,0,.2);width:100%;max-width:460px;max-height:90vh;overflow-y:auto;padding:24px;">
        <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:18px;">
            <h3 style="font-size:15px;font-weight:700;color:#111827;margin:0;">Edit Pengguna</h3>
            <button onclick="closeEditUser()" style="background:none;border:none;cursor:pointer;color:#9ca3af;padding:4px;" onmouseover="this.style.color='#111'" onmouseout="this.style.color='#9ca3af'">
                <svg style="width:18px;height:18px;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>
        <form id="editUserForm" method="POST">
            @csrf @method('PUT')
            <div style="margin-bottom:12px;">
                <label class="form-label">Nama Lengkap</label>
                <input type="text" name="name" id="editUserName" class="form-input" required>
            </div>
            <div style="margin-bottom:12px;">
                <label class="form-label">Username</label>
                <input type="text" name="username" id="editUserUsername" class="form-input" required>
            </div>
            <div style="margin-bottom:12px;">
                <label class="form-label">Email</label>
                <input type="email" name="email" id="editUserEmail" class="form-input" required>
            </div>
            <div style="margin-bottom:12px;">
                <label class="form-label">Password Baru <span style="color:#9ca3af;font-weight:400;">(kosongkan jika tidak diubah)</span></label>
                <input type="password" name="password" class="form-input" placeholder="Min. 8 karakter">
            </div>
            <div style="margin-bottom:12px;">
                <label class="form-label">Konfirmasi Password</label>
                <input type="password" name="password_confirmation" class="form-input">
            </div>
            <div style="margin-bottom:14px;">
                <label class="form-label">Role</label>
                <select name="role" id="editUserRole" class="form-select">
                    <option value="editor">Editor</option>
                    <option value="admin">Admin</option>
                </select>
            </div>
            <div style="margin-bottom:18px;">
                <label style="display:flex;align-items:center;gap:10px;cursor:pointer;padding:10px;border-radius:8px;border:1.5px solid #e5e7eb;background:#f8fafc;">
                    <input type="hidden" name="is_active" value="0">
                    <input type="checkbox" name="is_active" id="editUserActive" value="1">
                    <div>
                        <div style="font-size:13px;font-weight:600;color:#374151;">Akun Aktif</div>
                        <div style="font-size:11px;color:#9ca3af;margin-top:1px;">Pengguna dapat login ke panel</div>
                    </div>
                </label>
            </div>
            <div style="display:flex;gap:8px;">
                <button type="submit" class="btn-primary" style="flex:1;justify-content:center;">Simpan Perubahan</button>
                <button type="button" onclick="closeEditUser()" class="btn-secondary">Batal</button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
const usersData = {!! $users->map(fn($u) => ['id'=>$u->id,'name'=>$u->name,'username'=>$u->username,'email'=>$u->email,'role'=>$u->role,'is_active'=>(bool)$u->is_active])->toJson() !!};

function openEditUser(id) {
    const u = usersData.find(x => x.id === id);
    if (!u) return;
    document.getElementById('editUserName').value = u.name;
    document.getElementById('editUserUsername').value = u.username;
    document.getElementById('editUserEmail').value = u.email;
    document.getElementById('editUserRole').value = u.role;
    document.getElementById('editUserActive').checked = u.is_active;
    document.getElementById('editUserForm').action = '/webmin/users/' + id;
    const modal = document.getElementById('editUserModal');
    modal.style.display = 'flex';
}
function closeEditUser() {
    document.getElementById('editUserModal').style.display = 'none';
}
document.getElementById('editUserModal').addEventListener('click', function(e) {
    if (e.target === this) closeEditUser();
});
</script>
@endpush
@endsection
