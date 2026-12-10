<!DOCTYPE html>
<html lang="cs">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Hlášení poruch')</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    @vite(['resources/css/app.css', 'resources/css/main.css', 'resources/js/app.js'])
</head>

<body class="app bg-slate-50 text-slate-800">
@php
        $u = auth()->user();
        $isStaff = $u?->isStaff() ?? false;
        $isAdmin = $u?->isAdmin() ?? false;
        $initials = $u ? mb_strtoupper(mb_substr($u->name, 0, 1) . mb_substr($u->surname, 0, 1)) : 'DM';
        $roleBadgeClass = match($u?->role) {
            'spravce' => 'bg-slate-900 text-white',
            'technik' => 'bg-amber-300 text-slate-900',
            default   => 'bg-sky-100 text-sky-900',
        };
    @endphp

@php
    $navBase     = 'flex items-center gap-3 px-3 py-2 rounded-lg text-sm transition';
    $navActive   = 'bg-white text-[#2B4E9D] font-semibold';
    $navInactive = 'text-white/85 hover:bg-white/15 hover:text-white';
    $nav = fn (bool $active) => $navBase . ' ' . ($active ? $navActive : $navInactive);
@endphp

@include('modal')
@include('toast')
@include('partials.mobile-nav')

<div class="flex min-h-dvh md:h-screen md:overflow-hidden">

    {{-- 1. LEVÝ PANEL (SEM PATŘÍ TVŮJ ASIDE / @include('partials.sidebar')) --}}
    <aside class="hidden md:flex w-64 bg-[#2B4E9D] flex-col justify-between p-4 shrink-0">
    <div>
        <div class="flex items-center gap-2 mb-8 text-white font-bold text-lg">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
            <span>HLÁŠENÍ PORUCH</span>
        </div>

        <nav class="space-y-1">
            <a href="{{ route('home') }}" class="{{ $nav(request()->routeIs('home')) }}">
                <span>Přehled</span>
            </a>
           @if(request()->routeIs('home') || request()->routeIs('poruchy.index'))
    <button type="button" onclick="openCreateModal()" class="{{ $nav(false) }} w-full text-left cursor-pointer">
        <span>Nahlásit Poruchu</span>
    </button>
@else
    <a href="{{ route('home', ['nahlasit' => 1]) }}" class="{{ $nav(false) }}">
        <span>Nahlásit Poruchu</span>
    </a>
@endif
            <a href="{{ route('poruchy.index') }}" class="{{ $nav(request()->routeIs('poruchy.*')) }}">
                <span>Detailní Poruchy</span>
            </a>
            <hr class="my-2 border-white/20">
            <a href="{{ route('profile') }}" class="{{ $nav(request()->routeIs('profile*')) }}">
                <span>Můj profil</span>
            </a>
            <a href="{{ route('contact') }}" class="{{ $nav(request()->routeIs('contact*')) }}">
                <span>Kontakty</span>
            </a>
            @if($isAdmin)
                <a href="{{ route('sprava-uzivatelu') }}" class="{{ $nav(request()->routeIs('sprava-uzivatelu*')) }}">
                    <span>Správa uživatelů</span>
                </a>
                <a href="{{ route('sprava-lokaci') }}" class="{{ $nav(request()->routeIs('sprava-lokaci*')) }}">
                    <span>Správa místností</span>
                </a>
            @endif
        </nav>
    </div>

    <div class="space-y-3 border-t border-white/20 pt-3">
        @if($u)
            <div class="text-xs text-white/80">
                Přihlášen jako:
                <span class="ml-1 inline-block px-2 py-0.5 rounded-full font-semibold bg-white text-[#2B4E9D]">
                    {{ $u->role_label }}
                </span>
            </div>
        @endif
        <form method="POST" action="{{ route('odhlaseni') }}">
            @csrf
            <button type="submit"
                    class="w-full flex items-center justify-center gap-2 px-3 py-2 rounded-lg bg-[#DA1B21] text-white text-sm font-semibold transition hover:bg-[#b81519] cursor-pointer">
                <i class="bi bi-box-arrow-right text-base"></i>
                <span>Odhlásit</span>
            </button>
        </form>
    </div>
</aside>
    <div class="flex-1 flex flex-col min-w-0 md:overflow-hidden">

    <header class="shrink-0">
        @include('topbar')
        @yield('header')
    </header>

    {{-- Scrollovací oblast: jen obsah + patička --}}
    <div class="flex-1 flex flex-col md:overflow-y-auto">
        <main class="flex-1">
            @yield('maincontent')
        </main>

        <footer>
            @yield('footer')
            @include('footer')
        </footer>
    </div>

</div>

</body>
</html>