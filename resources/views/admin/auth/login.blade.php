<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - BeritaNasional</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('images/favicon.svg') }}">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>tailwind.config = { theme: { extend: { fontFamily: { sans: ['Inter','sans-serif'] }, colors: { primary: '#1d4ed8' } } } }</script>
</head>
<body class="bg-gradient-to-br from-gray-900 via-blue-950 to-gray-900 min-h-screen flex items-center justify-center p-4" style="font-family:'Inter',sans-serif">

<div class="w-full max-w-md">
    {{-- Logo --}}
    <div class="text-center mb-8">
        <div class="inline-flex items-center justify-center w-16 h-16 bg-primary rounded-2xl shadow-2xl mb-4">
            <span class="text-white font-bold text-2xl">BN</span>
        </div>
        <h1 class="text-2xl font-bold text-white">BeritaNasional</h1>
        <p class="text-blue-300 text-sm mt-1">Portal Admin Redaksi</p>
    </div>

    {{-- Card --}}
    <div class="bg-white rounded-2xl shadow-2xl p-8">
        <h2 class="text-xl font-bold text-gray-800 mb-1">Masuk ke Panel Admin</h2>
        <p class="text-gray-400 text-sm mb-6">Masukkan kredensial akun redaksi Anda</p>

        @if($errors->any())
        <div class="bg-red-50 border border-red-200 text-red-700 text-sm px-4 py-3 rounded-lg mb-5 flex items-center gap-2">
            <svg class="w-4 h-4 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/></svg>
            {{ $errors->first() }}
        </div>
        @endif

        <form method="POST" action="{{ route('admin.login.post') }}" id="loginForm">
            @csrf
            <div class="mb-4">
                <label class="block text-sm font-semibold text-gray-700 mb-1.5">Email</label>
                <input type="email" name="email" id="emailInput" value="{{ old('email') }}"
                    class="w-full border border-gray-300 rounded-lg px-4 py-3 text-sm focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/20 transition"
                    placeholder="admin@beritanasional.id" required>
            </div>

            <div class="mb-5">
                <label class="block text-sm font-semibold text-gray-700 mb-1.5">Password</label>
                <div class="relative">
                    <input type="password" name="password" id="passwordInput"
                        class="w-full border border-gray-300 rounded-lg px-4 py-3 text-sm focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/20 transition pr-11"
                        placeholder="••••••••" required>
                    <button type="button" onclick="togglePassword()" class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" id="eyeIcon">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                        </svg>
                    </button>
                </div>
            </div>

            <div class="flex items-center justify-between mb-6">
                <label class="flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" name="remember" class="w-4 h-4 rounded border-gray-300 text-primary focus:ring-primary">
                    <span class="text-sm text-gray-600">Ingat saya</span>
                </label>
            </div>

            <button type="submit"
                class="w-full bg-primary hover:bg-blue-700 text-white font-bold py-3 rounded-lg transition text-sm shadow-lg hover:shadow-xl">
                Masuk ke Panel Admin
            </button>
        </form>

        {{-- Autofill Testing --}}
        <div class="mt-5 pt-5 border-t border-gray-100">
            <p class="text-xs text-gray-400 text-center mb-3 font-medium uppercase tracking-wider">Testing - Autofill Akun</p>
            <div class="grid grid-cols-2 gap-2">
                <button type="button" onclick="autofill('admin@beritanasional.id','admin123')"
                    class="flex items-center justify-center gap-1.5 bg-blue-50 hover:bg-blue-100 text-blue-700 font-semibold text-xs py-2.5 px-3 rounded-lg transition border border-blue-200">
                    <span class="w-4 h-4 bg-blue-600 text-white rounded text-[9px] flex items-center justify-center font-bold">A</span>
                    Login Admin
                </button>
                <button type="button" onclick="autofill('editor@beritanasional.id','editor123')"
                    class="flex items-center justify-center gap-1.5 bg-green-50 hover:bg-green-100 text-green-700 font-semibold text-xs py-2.5 px-3 rounded-lg transition border border-green-200">
                    <span class="w-4 h-4 bg-green-600 text-white rounded text-[9px] flex items-center justify-center font-bold">E</span>
                    Login Editor
                </button>
            </div>
        </div>
    </div>

    <p class="text-center text-blue-300 text-xs mt-5">
        © {{ date('Y') }} BeritaNasional &mdash;
        <a href="{{ route('home') }}" class="hover:text-white">Kembali ke Website</a>
    </p>
</div>

<script>
function togglePassword() {
    const input = document.getElementById('passwordInput');
    input.type = input.type === 'password' ? 'text' : 'password';
}
function autofill(email, pass) {
    document.getElementById('emailInput').value = email;
    document.getElementById('passwordInput').value = pass;
}
</script>
</body>
</html>
