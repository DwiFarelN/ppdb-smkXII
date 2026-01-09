<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'PPDB SMK') }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;800&display=swap" rel="stylesheet">
    <style>body { font-family: 'Plus Jakarta Sans', sans-serif; }</style>
</head>
<body class="bg-[#050505] text-zinc-300 antialiased">
    <div class="flex min-h-screen">
        
        <aside class="w-72 bg-[#0a0a0a] border-r border-zinc-800 flex flex-col fixed h-full z-50">
    <div class="p-8">
        <div class="text-2xl font-extrabold italic text-white tracking-tighter">
            PPDB<span class="text-yellow-400">SMK</span>
        </div>
    </div>

    <nav class="flex-1 px-4 space-y-2">
    {{-- Kita coba cek kolom 'role' dan 'usertype' sekaligus agar pasti kena --}}
    @php
        $userRole = Auth::user()->role ?? Auth::user()->usertype ?? 'user';
        $unreadCount = 0;
        if (Auth::check() && ($userRole ?? '') !== 'admin') {
            $unreadCount = \App\Models\Announcement::where('published', true)
                ->whereDoesntHave('users', function($q) {
                    $q->where('user_id', Auth::id())->whereNotNull('announcement_user.read_at');
                })->count();
        }
    @endphp

    @if($userRole == 'admin')
        {{-- MENU KHUSUS ADMIN --}}
        <p class="text-[10px] font-black text-zinc-600 uppercase tracking-[0.2em] px-4 mb-2 mt-4">Administrator</p>
        
        <a href="{{ route('dashboard') }}" class="flex items-center gap-4 px-4 py-3 {{ request()->routeIs('dashboard') ? 'bg-yellow-400 text-black shadow-[0_0_15px_rgba(250,204,21,0.2)]' : 'text-zinc-500 hover:text-white hover:bg-zinc-900' }} rounded-2xl font-bold transition-all">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path></svg>
            Statistik PPDB
        </a>

        <a href="{{ route('admin.index') }}" class="flex items-center gap-4 px-4 py-3 {{ request()->routeIs('admin.index') ? 'bg-zinc-900 text-white' : 'text-zinc-500 hover:text-white hover:bg-zinc-900' }} rounded-2xl font-bold transition-all">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
            Data Calon Siswa
        </a>

        <a href="{{ route('admin.jurusan') }}" class="flex items-center gap-4 px-4 py-3 {{ request()->routeIs('admin.jurusan') ? 'bg-zinc-900 text-white' : 'text-zinc-500 hover:text-white hover:bg-zinc-900' }} rounded-2xl font-bold transition-all">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
            Data Jurusan
        </a>

        <a href="{{ route('admin.gelombang') }}" class="flex items-center gap-4 px-4 py-3 {{ request()->routeIs('admin.gelombang*') ? 'bg-zinc-900 text-white' : 'text-zinc-500 hover:text-white hover:bg-zinc-900' }} rounded-2xl font-bold transition-all">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
            Manajemen Gelombang
        </a>

        <a href="{{ route('admin.promo') }}" class="flex items-center gap-4 px-4 py-3 {{ request()->routeIs('admin.promo*') ? 'bg-zinc-900 text-white' : 'text-zinc-500 hover:text-white hover:bg-zinc-900' }} rounded-2xl font-bold transition-all">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
            Manajemen Promo
        </a>

        <a href="{{ route('admin.pembayaran') }}" class="flex items-center gap-4 px-4 py-3 {{ request()->routeIs('admin.pembayaran*') ? 'bg-zinc-900 text-white' : 'text-zinc-500 hover:text-white hover:bg-zinc-900' }} rounded-2xl font-bold transition-all">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2"></path></svg>
            Manajemen Pembayaran
        </a>

        <a href="{{ route('admin.pengumuman.index') }}" class="flex items-center gap-4 px-4 py-3 {{ request()->routeIs('admin.pengumuman*') ? 'bg-zinc-900 text-white' : 'text-zinc-500 hover:text-white hover:bg-zinc-900' }} rounded-2xl font-bold transition-all">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V7a2 2 0 012-2h4l2 2h6a2 2 0 012 2v9a2 2 0 01-2 2z"></path></svg>
            Manajemen Pengumuman
        </a>

    @else
        {{-- MENU KHUSUS SISWA --}}
        <p class="text-[10px] font-black text-zinc-600 uppercase tracking-[0.2em] px-4 mb-2 mt-4">Pendaftaran</p>
        
        <a href="{{ route('dashboard') }}" class="flex items-center gap-4 px-4 py-3 {{ request()->routeIs('dashboard') ? 'bg-yellow-400 text-black shadow-[0_0_15px_rgba(250,204,21,0.2)]' : 'text-zinc-500 hover:text-white hover:bg-zinc-900' }} rounded-2xl font-bold transition-all">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
            Dashboard
        </a>
        <a href="{{ route('pembayaran') }}" class="flex items-center gap-4 px-4 py-3 {{ request()->routeIs('pembayaran') ? 'bg-zinc-900 text-white' : 'text-zinc-500 hover:text-white hover:bg-zinc-900' }} rounded-2xl font-bold transition-all">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2"></path></svg>
            Pembayaran
        </a>
        <a href="{{ route('siswa.dashboard') }}#status" class="flex items-center gap-4 px-4 py-3 text-zinc-500 hover:text-white hover:bg-zinc-900 rounded-2xl font-bold transition-all">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
            Status Seleksi
        </a>

        <p class="text-[10px] font-black text-zinc-600 uppercase tracking-[0.2em] px-4 mb-2 mt-6">Informasi</p>

        <a href="{{ route('profile.edit') }}" class="flex items-center gap-4 px-4 py-3 {{ request()->routeIs('profile.edit') ? 'bg-yellow-400 text-black' : 'text-zinc-500 hover:text-white hover:bg-zinc-900' }} rounded-2xl font-bold transition-all">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
            Profil Saya
        </a>

        <a href="{{ route('pengumuman') }}" class="flex items-center gap-4 px-4 py-3 {{ request()->routeIs('pengumuman') ? 'bg-zinc-900 text-white' : 'text-zinc-500 hover:text-white hover:bg-zinc-900' }} rounded-2xl font-bold transition-all">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path></svg>
            Pengumuman
            @if(!empty($unreadCount) && $unreadCount > 0)
                <span class="ml-auto inline-flex items-center justify-center w-6 h-6 bg-red-500 text-white text-xs font-bold rounded-full">{{ $unreadCount }}</span>
            @endif
        </a>
    @endif
</nav>

    <div class="p-6 border-t border-zinc-800">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="flex items-center gap-4 px-4 py-3 text-zinc-500 hover:text-red-500 font-bold transition-all w-full text-left group">
                <svg class="w-5 h-5 text-zinc-600 group-hover:text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                Logout
            </button>
        </form>
    </div>
</aside>

        <main class="flex-1 ml-72">
            <header class="h-20 border-b border-zinc-900 flex items-center justify-between px-10 sticky top-0 bg-[#050505]/80 backdrop-blur-md z-40">
                <h2 class="text-xs font-black uppercase tracking-widest text-zinc-500">
                    {{ Auth::user()->usertype == 'admin' ? 'Administrator Area' : 'Student Area' }}
                </h2>
                <div class="flex items-center gap-4">
                    <span class="text-sm font-bold text-white">{{ Auth::user()->name }}</span>
                    <div class="w-10 h-10 rounded-xl bg-zinc-800 border border-zinc-700 flex items-center justify-center font-black text-yellow-400 text-sm">
                        {{ substr(Auth::user()->name, 0, 1) }}
                    </div>
                </div>
            </header>

            <div class="p-10">
                {{ $slot }}
            </div>
        </main>
    </div>
    @stack('scripts')
</body>
</html>