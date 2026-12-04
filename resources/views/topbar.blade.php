<div class="flex-1 flex flex-col min-w-0 md:overflow-hidden">

    <header class="hidden md:flex bg-[#4669CA] text-white px-6 py-3 justify-end items-center shadow-sm">

        <form action="{{ route('home') }}" method="GET" class="flex items-center gap-4">
    <div class="group relative">
        <i class="bi bi-search pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-sm text-white/70 transition group-focus-within:text-slate-400"></i>
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Hledat poruchu..."
               class="w-64 rounded-lg border-0 py-2 pl-9 pr-4 text-sm shadow-none outline-none ring-1 ring-white/25 transition
                      !bg-white/15 !text-white placeholder:!text-white/70
                      focus:!bg-white focus:!text-slate-800 focus:placeholder:!text-slate-400 focus:ring-2 focus:ring-white">
    </div>
    <a href="{{ route('profile') }}" class="flex items-center gap-2.5 text-sm font-medium hover:opacity-90">
        <div class="flex h-8 w-8 items-center justify-center rounded-full bg-white font-bold text-[#2B4E9D]">{{ $initials }}</div>
        <span>{{ $u ? $u->name . ' ' . $u->surname : 'Uživatel' }}</span>
        @if($u)
            <span class="rounded-full bg-[#191A2E] px-2 py-0.5 text-xs font-semibold text-white">
                {{ $u->role_label }}
            </span>
        @endif
    </a>
</form>
    </header>