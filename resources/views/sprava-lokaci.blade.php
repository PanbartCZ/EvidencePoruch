@extends('layouts.default')

@section('title', 'Správa místností | Hlášení poruch')

@section('header')
@endsection

@section('maincontent')
@php
    $typLabel = ['budova' => 'Budova', 'cast' => 'Část', 'patro' => 'Patro', 'mistnost' => 'Místnost'];
    $typIcon  = ['budova' => 'bi-building', 'cast' => 'bi-diagram-3', 'patro' => 'bi-layers', 'mistnost' => 'bi-door-open'];
    $typBadge = [
        'budova'   => 'bg-[#1f2a44] text-white',
        'cast'     => 'bg-indigo-100 text-indigo-700',
        'patro'    => 'bg-blue-100 text-blue-700',
        'mistnost' => 'bg-slate-100 text-slate-600',
    ];
    $pocty = collect($radky)->countBy(fn ($r) => $r['lokace']->Typ);
@endphp

<div class="mx-auto w-full max-w-5xl px-4 py-10 sm:px-6 lg:px-8">

    {{-- HLAVIČKA --}}
    <div class="mb-8 flex flex-wrap items-end justify-between gap-4">
        <div>
            <h1 class="text-left text-3xl font-semibold tracking-tight text-[#1f2a44] sm:text-4xl">Správa místností</h1>
            <p class="mt-2 text-slate-500">Přidávejte budovy, patra a učebny, přejmenovávejte je nebo je skryjte z hlášení poruch.</p>
        </div>
        <button type="button" data-lokace-action="add" data-rodic="" data-typ="budova"
                class="cursor-pointer rounded-lg bg-[#2B4E9D] px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-[#1f3b7a]">
            <i class="bi bi-plus-lg mr-1"></i> Přidat budovu
        </button>
    </div>

    {{-- STATISTIKY --}}
    <div class="mb-8 grid grid-cols-2 gap-4 lg:grid-cols-4">
        @foreach($typLabel as $key => $label)
            <div class="flex items-center gap-4 rounded-2xl bg-white p-4 shadow-sm ring-1 ring-slate-200">
                <div class="flex size-11 shrink-0 items-center justify-center rounded-xl text-xl {{ $typBadge[$key] }}">
                    <i class="bi {{ $typIcon[$key] }}"></i>
                </div>
                <div class="min-w-0">
                    <p class="text-2xl font-semibold leading-none text-[#1f2a44]">{{ $pocty[$key] ?? 0 }}</p>
                    <p class="mt-1 truncate text-sm text-slate-500">{{ $label }}</p>
                </div>
            </div>
        @endforeach
    </div>

    @if($errors->any())
        <div class="mb-6 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-800">
            <ul class="list-inside list-disc space-y-0.5">
                @foreach($errors->all() as $chyba)
                    <li>{{ $chyba }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- STROM --}}
    <div class="overflow-hidden rounded-2xl bg-white shadow-sm ring-1 ring-slate-200">
        <div class="flex flex-col gap-3 border-b border-slate-200 p-4 sm:flex-row sm:items-center sm:justify-between">
            <div class="relative w-full sm:max-w-sm">
                <i class="bi bi-search pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-slate-400"></i>
                <input id="lokace-search" type="search" placeholder="Hledat budovu, patro nebo místnost…"
                       class="w-full rounded-lg border border-slate-300 bg-white py-2 pl-10 pr-3 text-sm text-slate-900 placeholder:text-slate-400 focus:border-[#4facfe] focus:outline-none focus:ring-2 focus:ring-[#4facfe]/30">
            </div>
            <p class="text-sm text-slate-500">Celkem položek: <span class="font-semibold text-slate-700">{{ count($radky) }}</span></p>
        </div>

        <ul id="lokace-seznam" class="divide-y divide-slate-100">
            @forelse($radky as $r)
                @php($l = $r['lokace'])
                <li data-nazev="{{ mb_strtolower($l->Nazev) }}"
                    class="flex flex-wrap items-center gap-3 py-2.5 pr-4 transition hover:bg-slate-50 {{ $l->Aktivni ? '' : 'bg-slate-50/70' }}"
                    style="padding-left: {{ 1 + $r['uroven'] * 1.75 }}rem">

                    <i class="bi {{ $typIcon[$l->Typ] ?? 'bi-geo-alt' }} text-lg {{ $l->Aktivni ? 'text-[#2B4E9D]' : 'text-slate-300' }}"></i>

                    <div class="min-w-0 flex-1">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="font-medium {{ $l->Aktivni ? 'text-[#1f2a44]' : 'text-slate-400 line-through' }}">{{ $l->Nazev }}</span>
                            <span class="rounded-full px-2 py-0.5 text-xs font-semibold {{ $typBadge[$l->Typ] ?? 'bg-slate-100 text-slate-600' }}">
                                {{ $typLabel[$l->Typ] ?? $l->Typ }}
                            </span>
                            @unless($l->Aktivni)
                                <span class="rounded-full bg-amber-100 px-2 py-0.5 text-xs font-semibold text-amber-800">Skryto</span>
                            @endunless
                        </div>
                        @if($r['poruchy'] > 0)
                            <p class="mt-0.5 text-xs text-slate-500">Poruchy: {{ $r['poruchy'] }}</p>
                        @endif
                    </div>

                    <div class="flex items-center gap-1 text-sm">
                        @if($l->Typ !== 'mistnost')
                            <button type="button" data-lokace-action="add" data-rodic="{{ $l->IDLokace }}" data-typ="{{ $l->Typ }}"
                                    data-parent-name="{{ $l->Nazev }}"
                                    class="cursor-pointer rounded-lg px-2.5 py-1.5 font-medium text-[#2B4E9D] transition hover:bg-blue-50"
                                    title="Přidat podřízenou položku">
                                <i class="bi bi-plus-lg"></i><span class="ml-1 hidden sm:inline">Přidat</span>
                            </button>
                        @endif
                        <button type="button" data-lokace-action="edit"
                                data-url="{{ route('sprava-lokaci.update', $l->IDLokace) }}"
                                data-nazev="{{ $l->Nazev }}" data-typ="{{ $l->Typ }}"
                                data-poradi="{{ $l->Poradi }}" data-aktivni="{{ $l->Aktivni ? '1' : '0' }}"
                                class="cursor-pointer rounded-lg px-2.5 py-1.5 font-medium text-slate-600 transition hover:bg-slate-100">
                            <i class="bi bi-pencil"></i><span class="ml-1 hidden sm:inline">Upravit</span>
                        </button>
                        <form action="{{ route('sprava-lokaci.destroy', $l->IDLokace) }}" method="POST" class="inline"
                              data-confirm="{{ $r['deti'] > 0 || $r['poruchy'] > 0 ? 'Tuto položku nelze smazat, dokud má podřízené místnosti nebo poruchy. Použijte raději „Upravit“ a skryjte ji.' : '„' . $l->Nazev . '“ bude trvale smazána.' }}"
                              data-confirm-title="Smazat položku?"
                              data-confirm-button="Smazat">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="cursor-pointer rounded-lg px-2.5 py-1.5 font-medium text-red-600 transition hover:bg-red-50">
                                <i class="bi bi-trash"></i><span class="ml-1 hidden sm:inline">Smazat</span>
                            </button>
                        </form>
                    </div>
                </li>
            @empty
                <li class="p-8 text-center text-sm text-slate-500">Zatím nejsou zadané žádné místnosti. Začněte přidáním budovy.</li>
            @endforelse
        </ul>
        <p id="lokace-nic" hidden class="p-8 text-center text-sm text-slate-500">Nic nenalezeno.</p>
    </div>

    <p class="mt-4 text-xs text-slate-600">
        Přejmenování se promítne i do již nahlášených poruch. Položky s poruchami nelze smazat, jen skrýt.
    </p>
</div>

{{-- MODÁL PRO PŘIDÁNÍ / ÚPRAVU --}}
<div id="lokace-modal" hidden
     class="animate-fade-in fixed inset-0 z-[1500] flex items-center justify-center bg-slate-900/60 p-4 backdrop-blur-sm">
    <form id="lokace-form" method="POST" action="{{ route('sprava-lokaci.store') }}"
          class="animate-modal-pop w-full max-w-md rounded-2xl bg-white p-6 shadow-2xl">
        @csrf
        <input type="hidden" name="_method" id="lokace-method" value="PUT" disabled>
        <input type="hidden" name="IDRodic" id="lokace-rodic" disabled>

        <h3 id="lokace-title" class="text-lg font-semibold text-[#1f2a44]">Přidat položku</h3>
        <p id="lokace-sub" class="mt-1 text-sm text-slate-500"></p>

        <div class="mt-5 space-y-4">
            <div>
                <label for="lokace-nazev" class="mb-1 block text-sm font-medium text-slate-700">Název</label>
                <input id="lokace-nazev" name="Nazev" type="text" required maxlength="255"
                       class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-[#4facfe] focus:outline-none focus:ring-2 focus:ring-[#4facfe]/30">
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label for="lokace-typ" class="mb-1 block text-sm font-medium text-slate-700">Typ</label>
                    <select id="lokace-typ" name="Typ"
                            class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm focus:border-[#4facfe] focus:outline-none focus:ring-2 focus:ring-[#4facfe]/30">
                        @foreach($typLabel as $key => $label)
                            <option value="{{ $key }}">{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="lokace-poradi" class="mb-1 block text-sm font-medium text-slate-700">Pořadí</label>
                    <input id="lokace-poradi" name="Poradi" type="number" min="0" max="65535" placeholder="automaticky"
                           class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-[#4facfe] focus:outline-none focus:ring-2 focus:ring-[#4facfe]/30">
                </div>
            </div>
            <label id="lokace-aktivni-wrap" hidden class="flex cursor-pointer items-center gap-2 text-sm text-slate-700">
                <input id="lokace-aktivni" name="Aktivni" type="checkbox" value="1" class="size-4 rounded border-slate-300">
                Zobrazovat při hlášení poruch
            </label>
        </div>

        <div class="mt-6 flex gap-3">
            <button type="button" data-lokace-close
                    class="flex-1 cursor-pointer rounded-lg bg-gray-100 px-4 py-2.5 font-medium text-gray-700 transition hover:bg-gray-200">Zrušit</button>
            <button type="submit"
                    class="flex-1 cursor-pointer rounded-lg bg-[#2B4E9D] px-4 py-2.5 font-medium text-white transition hover:bg-[#1f3b7a]">Uložit</button>
        </div>
    </form>
</div>

<script>
(function () {
    const modal   = document.getElementById('lokace-modal');
    const form    = document.getElementById('lokace-form');
    const method  = document.getElementById('lokace-method');
    const rodic   = document.getElementById('lokace-rodic');
    const title   = document.getElementById('lokace-title');
    const sub     = document.getElementById('lokace-sub');
    const nazev   = document.getElementById('lokace-nazev');
    const typ     = document.getElementById('lokace-typ');
    const poradi  = document.getElementById('lokace-poradi');
    const aktivni = document.getElementById('lokace-aktivni');
    const wrap    = document.getElementById('lokace-aktivni-wrap');
    const storeUrl = form.getAttribute('action');
    const childTyp = { budova: 'cast', cast: 'patro', patro: 'mistnost' };

    function open(cfg) {
        form.setAttribute('action', cfg.url);
        method.disabled  = !cfg.edit;
        rodic.disabled   = !cfg.rodic;
        rodic.value      = cfg.rodic || '';
        title.textContent = cfg.edit ? 'Upravit položku' : 'Přidat položku';
        sub.textContent   = cfg.sub || '';
        nazev.value  = cfg.nazev || '';
        typ.value    = cfg.typ;
        poradi.value = cfg.poradi ?? '';
        wrap.hidden  = !cfg.edit;
        aktivni.checked = !!cfg.aktivni;
        modal.hidden = false;
        nazev.focus();
        nazev.select();
    }
    const close = () => { modal.hidden = true; };

    document.addEventListener('click', function (e) {
        const btn = e.target.closest('[data-lokace-action]');
        if (btn) {
            const d = btn.dataset;
            if (d.lokaceAction === 'add') {
                open({
                    url: storeUrl, edit: false, rodic: d.rodic,
                    typ: d.rodic ? (childTyp[d.typ] || 'mistnost') : 'budova',
                    sub: d.parentName ? 'Přidáváte do: ' + d.parentName : 'Nová budova na nejvyšší úrovni.',
                });
            } else {
                open({ url: d.url, edit: true, nazev: d.nazev, typ: d.typ, poradi: d.poradi,
                       aktivni: d.aktivni === '1', sub: '' });
            }
            return;
        }
        if (e.target.closest('[data-lokace-close]') || e.target === modal) close();
    });
    document.addEventListener('keydown', e => { if (e.key === 'Escape' && !modal.hidden) close(); });

    // Hledání ve stromu
    const search = document.getElementById('lokace-search');
    const items  = document.querySelectorAll('#lokace-seznam > li[data-nazev]');
    const nic    = document.getElementById('lokace-nic');
    search?.addEventListener('input', function () {
        const q = search.value.trim().toLowerCase();
        let shown = 0;
        items.forEach(li => {
            const ok = !q || li.dataset.nazev.includes(q);
            li.hidden = !ok;
            if (ok) shown++;
        });
        nic.hidden = shown > 0;
    });
})();
</script>
@endsection
