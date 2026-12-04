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
{{-- ===== TOAST ===== --}}
@php
    $toast = null;
    if (session('success'))            $toast = ['success', session('success')];
    elseif (session('success_heslo'))  $toast = ['success', session('success_heslo')];
    elseif (session('error'))          $toast = ['error', session('error')];

    $toastStyles = [
        'success' => ['border' => 'border-emerald-500', 'text' => 'text-emerald-500', 'bar' => 'bg-emerald-500', 'icon' => 'bi-check-circle-fill'],
        'error'   => ['border' => 'border-red-500',     'text' => 'text-red-500',     'bar' => 'bg-red-500',     'icon' => 'bi-exclamation-triangle-fill'],
    ];
@endphp

@if($toast)
    @php $t = $toastStyles[$toast[0]]; @endphp
    <div id="toast" role="alert" data-closing="false"
         class="animate-toast-in fixed inset-x-4 top-5 z-[1000] flex items-center gap-3 overflow-hidden rounded-xl border-l-4 bg-white py-3.5 pl-4 pr-3 text-[#1f2a44] shadow-xl transition duration-300 data-[closing=true]:translate-x-8 data-[closing=true]:opacity-0 sm:inset-x-auto sm:right-5 sm:min-w-[300px] sm:max-w-[420px] {{ $t['border'] }}">
        <i class="bi {{ $t['icon'] }} text-xl {{ $t['text'] }}"></i>
        <span class="flex-1 text-sm font-medium">{{ $toast[1] }}</span>
        <button type="button" data-toast-close aria-label="Zavřít"
                class="cursor-pointer px-1 text-xl leading-none text-gray-400 transition hover:text-gray-800">&times;</button>
        <div class="animate-toast-progress absolute bottom-0 left-0 h-[3px] w-full origin-left opacity-30 {{ $t['bar'] }}"></div>
    </div>
@endif
@php
    $navBase     = 'flex items-center gap-3 px-3 py-2 rounded-lg text-sm transition';
    $navActive   = 'bg-white text-[#2B4E9D] font-semibold';
    $navInactive = 'text-white/85 hover:bg-white/15 hover:text-white';
    $nav = fn (bool $active) => $navBase . ' ' . ($active ? $navActive : $navInactive);
@endphp

{{-- ===== POTVRZOVACÍ OKNO ===== --}}
<div id="confirm-modal" hidden
     class="animate-fade-in fixed inset-0 z-[2000] flex items-center justify-center bg-slate-900/60 p-4 backdrop-blur-sm">
    <div role="dialog" aria-modal="true" aria-labelledby="confirm-title"
         class="animate-modal-pop w-full max-w-md rounded-2xl bg-white p-7 text-center shadow-2xl">
        <div class="mx-auto mb-4 flex size-14 items-center justify-center rounded-full bg-red-100 text-2xl text-red-600">
            <i class="bi bi-exclamation-triangle-fill"></i>
        </div>
        <h3 id="confirm-title" class="text-lg font-semibold text-[#1f2a44]">Opravdu to chcete udělat?</h3>
        <p id="confirm-text" class="mb-6 mt-2 text-sm text-gray-500"></p>
        <div class="flex gap-3">
            <button type="button" data-confirm-cancel
                    class="flex-1 cursor-pointer rounded-lg bg-gray-100 px-4 py-2.5 font-medium text-gray-700 transition hover:bg-gray-200">
                Zrušit
            </button>
            <button type="button" data-confirm-ok
                    class="flex-1 cursor-pointer rounded-lg bg-red-600 px-4 py-2.5 font-medium text-white transition hover:bg-red-700">
                Potvrdit
            </button>
        </div>
    </div>
</div>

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
           @if(request()->routeIs('home'))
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