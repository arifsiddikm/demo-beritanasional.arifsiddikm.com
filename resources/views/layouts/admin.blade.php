<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin') - BeritaNasional</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('images/favicon.svg') }}">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['Inter', 'sans-serif'] },
                    colors: {
                        primary: { DEFAULT: '#1d4ed8', light: '#3b82f6', dark: '#1e3a8a', 50: '#eff6ff', 100: '#dbeafe' }
                    }
                }
            }
        }
    </script>
    <style>
        *{font-family:'Inter',sans-serif;}
        /* SIDEBAR */
        .sidebar-link{display:flex;align-items:center;gap:10px;padding:9px 14px;border-radius:8px;color:#d1d5db;font-size:13.5px;font-weight:500;text-decoration:none;transition:background .15s,color .15s;cursor:pointer;border:none;background:transparent;width:100%;text-align:left;}
        .sidebar-link:hover{background:rgba(255,255,255,.1);color:#fff;}
        .sidebar-link.active{background:#1d4ed8;color:#fff;box-shadow:0 2px 8px rgba(29,78,216,.4);}
        .sidebar-link.logout-link{color:#f87171;}
        .sidebar-link.logout-link:hover{background:rgba(239,68,68,.15);color:#fca5a5;}
        /* FORM */
        .form-label{display:block;font-size:13px;font-weight:600;color:#374151;margin-bottom:6px;}
        .form-input{display:block;width:100%;padding:9px 12px;font-size:13.5px;color:#111827;background:#fff;border:1.5px solid #d1d5db;border-radius:8px;outline:none;transition:border-color .15s,box-shadow .15s;box-sizing:border-box;}
        .form-input:focus{border-color:#1d4ed8;box-shadow:0 0 0 3px rgba(29,78,216,.12);}
        .form-input::placeholder{color:#9ca3af;}
        .form-select{display:block;width:100%;padding:9px 12px;font-size:13.5px;color:#111827;background:#fff;border:1.5px solid #d1d5db;border-radius:8px;outline:none;transition:border-color .15s,box-shadow .15s;box-sizing:border-box;cursor:pointer;}
        .form-select:focus{border-color:#1d4ed8;box-shadow:0 0 0 3px rgba(29,78,216,.12);}
        .form-textarea{display:block;width:100%;padding:9px 12px;font-size:13.5px;color:#111827;background:#fff;border:1.5px solid #d1d5db;border-radius:8px;outline:none;transition:border-color .15s,box-shadow .15s;resize:vertical;box-sizing:border-box;}
        .form-textarea:focus{border-color:#1d4ed8;box-shadow:0 0 0 3px rgba(29,78,216,.12);}
        input[type="checkbox"],input[type="radio"]{width:16px;height:16px;accent-color:#1d4ed8;cursor:pointer;flex-shrink:0;}
        input[type="color"]{padding:2px 4px;border:1.5px solid #d1d5db;border-radius:6px;cursor:pointer;height:40px;}
        /* BUTTONS */
        .btn-primary{display:inline-flex;align-items:center;gap:6px;background:#1d4ed8;color:#fff;font-size:13.5px;font-weight:600;padding:9px 16px;border-radius:8px;border:none;cursor:pointer;text-decoration:none;transition:background .15s,box-shadow .15s;box-shadow:0 1px 4px rgba(29,78,216,.3);white-space:nowrap;}
        .btn-primary:hover{background:#1e3a8a;box-shadow:0 2px 8px rgba(29,78,216,.4);}
        .btn-secondary{display:inline-flex;align-items:center;gap:6px;background:#f3f4f6;color:#374151;font-size:13.5px;font-weight:600;padding:9px 16px;border-radius:8px;border:1.5px solid #e5e7eb;cursor:pointer;text-decoration:none;transition:background .15s,border-color .15s;white-space:nowrap;}
        .btn-secondary:hover{background:#e5e7eb;border-color:#d1d5db;}
        .btn-danger{display:inline-flex;align-items:center;gap:6px;background:#dc2626;color:#fff;font-size:13.5px;font-weight:600;padding:9px 16px;border-radius:8px;border:none;cursor:pointer;text-decoration:none;transition:background .15s;white-space:nowrap;}
        .btn-danger:hover{background:#b91c1c;}
        .btn-sm{padding:5px 12px!important;font-size:12px!important;}
        /* BADGE */
        .badge{display:inline-flex;align-items:center;padding:2px 9px;border-radius:999px;font-size:11.5px;font-weight:600;line-height:1.5;}
        /* CARD */
        .card{background:#fff;border-radius:12px;box-shadow:0 1px 4px rgba(0,0,0,.06);border:1px solid #f1f5f9;}
        /* TABLE */
        .admin-table{width:100%;border-collapse:collapse;font-size:13.5px;}
        .admin-table thead th{background:#f8fafc;padding:10px 16px;text-align:left;font-size:11px;font-weight:700;color:#6b7280;text-transform:uppercase;letter-spacing:.06em;border-bottom:1px solid #f1f5f9;}
        .admin-table tbody tr{border-bottom:1px solid #f8fafc;transition:background .1s;}
        .admin-table tbody tr:hover{background:#f8fafc;}
        .admin-table tbody td{padding:12px 16px;color:#374151;vertical-align:middle;}
        /* PAGINATION */
        nav[role="navigation"]{display:flex;justify-content:center;margin-top:12px;}
        nav[role="navigation"] span,nav[role="navigation"] a{display:inline-flex;align-items:center;justify-content:center;min-width:32px;height:32px;padding:0 8px;margin:0 2px;border-radius:6px;font-size:13px;text-decoration:none;transition:all .15s;}
        nav[role="navigation"] a{background:#fff;border:1.5px solid #e5e7eb;color:#374151;}
        nav[role="navigation"] a:hover{background:#eff6ff;border-color:#1d4ed8;color:#1d4ed8;}
        nav[role="navigation"] span[aria-current="page"]{background:#1d4ed8;color:#fff;border:1.5px solid #1d4ed8;}
        nav[role="navigation"] span.cursor-default{background:#f9fafb;color:#d1d5db;border:1.5px solid #e5e7eb;cursor:default;}
        /* ERROR MSG */
        .field-error{color:#dc2626;font-size:12px;margin-top:4px;display:block;}
    </style>
    @stack('styles')
</head>
<body style="background:#f1f5f9;min-height:100vh;margin:0;">

<div style="display:flex;min-height:100vh;">

    {{-- SIDEBAR --}}
    <aside style="width:256px;background:#111827;display:flex;flex-direction:column;flex-shrink:0;position:sticky;top:0;height:100vh;overflow:hidden;">

        {{-- Logo --}}
        <div style="padding:18px 16px 14px;border-bottom:1px solid rgba(255,255,255,.08);">
            <a href="{{ route('admin.dashboard') }}" style="display:flex;align-items:center;gap:10px;text-decoration:none;">
                <div style="width:38px;height:38px;background:#1d4ed8;border-radius:10px;display:flex;align-items:center;justify-content:center;box-shadow:0 2px 8px rgba(29,78,216,.5);flex-shrink:0;">
                    <span style="color:#fff;font-weight:800;font-size:14px;letter-spacing:-.5px;">BN</span>
                </div>
                <div>
                    <div style="color:#fff;font-weight:700;font-size:14px;line-height:1.2;">BeritaNasional</div>
                    <div style="color:#6b7280;font-size:11px;margin-top:1px;">Portal Admin</div>
                </div>
            </a>
        </div>

        {{-- User Info --}}
        <div style="padding:12px 16px;border-bottom:1px solid rgba(255,255,255,.06);background:rgba(255,255,255,.03);">
            <div style="display:flex;align-items:center;gap:10px;">
                <img src="{{ auth()->user()->avatar_url }}" alt="" style="width:34px;height:34px;border-radius:50%;object-fit:cover;border:2px solid rgba(255,255,255,.15);flex-shrink:0;">
                <div style="min-width:0;flex:1;">
                    <div style="color:#f9fafb;font-size:13px;font-weight:600;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">{{ auth()->user()->name }}</div>
                    <div style="margin-top:3px;">
                        @if(auth()->user()->isAdmin())
                        <span style="background:rgba(29,78,216,.4);color:#bfdbfe;padding:1px 8px;border-radius:4px;font-size:10px;font-weight:700;letter-spacing:.03em;">ADMIN</span>
                        @else
                        <span style="background:rgba(5,150,105,.35);color:#6ee7b7;padding:1px 8px;border-radius:4px;font-size:10px;font-weight:700;letter-spacing:.03em;">EDITOR</span>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        {{-- Nav --}}
        <nav style="flex:1;padding:10px 8px;overflow-y:auto;">
            <div style="color:#4b5563;font-size:10px;font-weight:700;text-transform:uppercase;letter-spacing:.1em;padding:8px 10px 6px;">Menu Utama</div>

            <a href="{{ route('admin.dashboard') }}" class="sidebar-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <svg style="width:16px;height:16px;flex-shrink:0;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/></svg>
                Dashboard
            </a>

            <a href="{{ route('admin.articles.index') }}" class="sidebar-link {{ (request()->routeIs('admin.articles.index') || request()->routeIs('admin.articles.edit')) ? 'active' : '' }}">
                <svg style="width:16px;height:16px;flex-shrink:0;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                Kelola Berita
            </a>

            <a href="{{ route('admin.articles.create') }}" class="sidebar-link {{ request()->routeIs('admin.articles.create') ? 'active' : '' }}">
                <svg style="width:16px;height:16px;flex-shrink:0;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                Tulis Berita
            </a>

            <div style="color:#4b5563;font-size:10px;font-weight:700;text-transform:uppercase;letter-spacing:.1em;padding:14px 10px 6px;">Manajemen</div>

            <a href="{{ route('admin.categories.index') }}" class="sidebar-link {{ request()->routeIs('admin.categories*') ? 'active' : '' }}">
                <svg style="width:16px;height:16px;flex-shrink:0;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/></svg>
                Kategori
            </a>

            <a href="{{ route('admin.tags.index') }}" class="sidebar-link {{ request()->routeIs('admin.tags*') ? 'active' : '' }}">
                <svg style="width:16px;height:16px;flex-shrink:0;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 20l4-16m2 16l4-16M6 9h14M4 15h14"/></svg>
                Tag / Label
            </a>

            @if(auth()->user()->isAdmin())
            <a href="{{ route('admin.users.index') }}" class="sidebar-link {{ request()->routeIs('admin.users*') ? 'active' : '' }}">
                <svg style="width:16px;height:16px;flex-shrink:0;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                Pengguna
            </a>
            @endif
        </nav>

        {{-- Sidebar Footer --}}
        <div style="padding:10px 8px;border-top:1px solid rgba(255,255,255,.08);">
            <a href="{{ route('home') }}" target="_blank" class="sidebar-link" style="margin-bottom:4px;">
                <svg style="width:16px;height:16px;flex-shrink:0;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                Lihat Website
            </a>
            <button onclick="confirmLogout()" class="sidebar-link logout-link" style="width:100%;">
                <svg style="width:16px;height:16px;flex-shrink:0;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                Keluar
            </button>
            <form id="logoutForm" method="POST" action="{{ route('admin.logout') }}" style="display:none;">@csrf</form>
        </div>
    </aside>

    {{-- MAIN --}}
    <div style="flex:1;display:flex;flex-direction:column;overflow:hidden;">

        {{-- Topbar --}}
        <header style="background:#fff;border-bottom:1px solid #e5e7eb;padding:14px 24px;display:flex;align-items:center;justify-content:space-between;box-shadow:0 1px 3px rgba(0,0,0,.04);flex-shrink:0;">
            <div>
                <h1 style="font-size:17px;font-weight:700;color:#111827;margin:0;line-height:1.3;">@yield('page-title', 'Dashboard')</h1>
                <div style="font-size:12px;color:#9ca3af;margin-top:2px;">@yield('page-breadcrumb', 'Selamat datang di panel admin BeritaNasional')</div>
            </div>
            <div style="display:flex;align-items:center;gap:12px;">
                <span style="font-size:12px;color:#6b7280;">{{ \Carbon\Carbon::now()->locale('id')->isoFormat('dddd, D MMMM YYYY') }}</span>
                <div style="display:flex;align-items:center;gap:8px;padding:5px 10px;background:#f8fafc;border-radius:24px;border:1px solid #e5e7eb;">
                    <img src="{{ auth()->user()->avatar_url }}" alt="" style="width:26px;height:26px;border-radius:50%;object-fit:cover;">
                    <span style="font-size:12px;font-weight:600;color:#374151;">{{ auth()->user()->name }}</span>
                </div>
            </div>
        </header>

        {{-- Content --}}
        <main style="flex:1;overflow-y:auto;padding:24px;">
            @if(session('success'))
            <div style="display:flex;align-items:center;gap:10px;background:#f0fdf4;border:1.5px solid #bbf7d0;color:#166534;padding:12px 16px;border-radius:10px;margin-bottom:16px;font-size:13.5px;font-weight:500;">
                <svg style="width:16px;height:16px;flex-shrink:0;" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                {{ session('success') }}
            </div>
            @endif
            @if(session('error'))
            <div style="display:flex;align-items:center;gap:10px;background:#fef2f2;border:1.5px solid #fecaca;color:#991b1b;padding:12px 16px;border-radius:10px;margin-bottom:16px;font-size:13.5px;font-weight:500;">
                <svg style="width:16px;height:16px;flex-shrink:0;" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/></svg>
                {{ session('error') }}
            </div>
            @endif
            @yield('content')
        </main>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
function confirmLogout(){Swal.fire({title:'Konfirmasi Keluar',text:'Yakin ingin keluar dari panel admin?',icon:'question',showCancelButton:true,confirmButtonColor:'#dc2626',cancelButtonColor:'#6b7280',confirmButtonText:'Ya, Keluar',cancelButtonText:'Batal',focusCancel:true}).then(r=>{if(r.isConfirmed)document.getElementById('logoutForm').submit();});}
function confirmDelete(formId,name){Swal.fire({title:'Hapus Data?',html:'<span style="color:#6b7280;font-size:14px;">Yakin hapus <strong style="color:#111;">'+name+'</strong>?<br>Data tidak dapat dikembalikan.</span>',icon:'warning',showCancelButton:true,confirmButtonColor:'#dc2626',cancelButtonColor:'#6b7280',confirmButtonText:'Ya, Hapus',cancelButtonText:'Batal',focusCancel:true}).then(r=>{if(r.isConfirmed)document.getElementById(formId).submit();});}
</script>
@stack('scripts')
</body>
</html>
