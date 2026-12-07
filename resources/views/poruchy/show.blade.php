<!DOCTYPE html>
<html lang="cs">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail poruchy #{{ $porucha->IDPorucha }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    @vite(['resources/js/app.js','resources/css/app.css'])

    <style>
        .print-only { display: none; }

        @media print {
            @page { margin: 15mm; }

            .no-print { display: none !important; }
            .print-only { display: block !important; }

            body {
                background: #fff !important;
                padding: 0 !important;
            }

            /* karta s detailem na celou šířku, bez stínu */
            .print-card {
                max-width: none !important;
                box-shadow: none !important;
                border-radius: 0 !important;
                padding: 0 !important;
                margin: 0 !important;
            }

            .print-avoid { break-inside: avoid; }
            img { max-height: 90mm; }
        }
    </style>
</head>
<body class="bg-gray-100 p-4 sm:p-8 mobile-has-nav">
    @php
        $u = auth()->user();
        $isStaff = $u?->isStaff() ?? false;
        $isAdmin = $u?->isAdmin() ?? false;
    @endphp

    <div class="no-print">
        @include('partials.mobile-nav')
        @include('modal')
        @include('toast')
    </div>

    <div class="print-card max-w-4xl mx-auto bg-white p-4 sm:p-6 rounded-xl shadow mb-6">

        {{-- Horní řádek: zpět / tisk / smazat (při tisku skrytý) --}}
        <div class="no-print flex flex-wrap items-center justify-between gap-2 mb-4">
            <a href="{{ route('poruchy.index') }}" class="text-sm text-[#2B4E9D] hover:underline">&larr; Zpět na přehled</a>

            <div class="flex items-center gap-2">
                <button type="button" onclick="window.print()"
                        class="border border-slate-300 bg-white text-slate-700 text-xs sm:text-sm px-3 py-1.5 rounded-lg hover:bg-slate-50 cursor-pointer">
                    Tisk
                </button>

                @if($isAdmin)
                    <form action="{{ route('poruchy.destroy', $porucha->IDPorucha) }}" method="POST"
                          data-confirm="Porucha #{{ $porucha->IDPorucha }} bude trvale smazána. Tuto akci nelze vrátit zpět."
                          data-confirm-title="Smazat poruchu?"
                          data-confirm-button="Smazat">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                                class="bg-red-600 text-white text-xs sm:text-sm px-3 py-1.5 rounded-lg hover:bg-red-700 cursor-pointer">
                            Smazat poruchu
                        </button>
                    </form>
                @endif
            </div>
        </div>

        {{-- Řádek viditelný jen na papíře --}}
        <p class="print-only text-xs text-slate-500 mb-2">Vytištěno {{ now()->format('d.m.Y H:i') }}</p>

        <h1 class="text-xl sm:text-2xl font-bold mb-4 text-slate-800">Detail poruchy #{{ $porucha->IDPorucha }}</h1>

        <div class="print-avoid grid grid-cols-1 sm:grid-cols-2 gap-3 sm:gap-4 mb-6 bg-gray-50 p-4 rounded-xl border text-sm">
            <div><strong>Status:</strong> {{ $porucha->Status_poruchy }}</div>
            <div><strong>Priorita:</strong> {{ $porucha->Priorita }}</div>
            <div><strong>Lokace:</strong> {{ $porucha->Lokace }}</div>
            <div><strong>Kategorie:</strong> {{ $porucha->kategorie->Nazev ?? 'Nespecifikováno' }}</div>
            <div><strong>Datum nahlášení:</strong> {{ $porucha->Datum_nahlaseni ? $porucha->Datum_nahlaseni->format('d.m.Y H:i') : '-' }}</div>
            <div><strong>Oznamovatel:</strong> {{ $porucha->uzivatel ? $porucha->uzivatel->name . ' ' . $porucha->uzivatel->surname : 'Neznámý' }}</div>
            <div class="sm:col-span-2"><strong>Přiřazený technik:</strong> {{ $porucha->technik ? $porucha->technik->name . ' ' . $porucha->technik->surname . ($porucha->technik->specializace ? ' (' . $porucha->technik->specializace . ')' : '') : 'Zatím nepřiřazeno' }}</div>
            @if($porucha->Popis)
                <div class="sm:col-span-2 pt-2 border-t border-gray-200">
                    <strong>Popis závady:</strong>
                    <p class="mt-1 text-gray-800 whitespace-pre-line">{{ $porucha->Popis }}</p>
                </div>
            @endif
            @if($porucha->fotografie->isNotEmpty())
                <div class="sm:col-span-2 pt-2 border-t border-gray-200">
                    <strong>Fotografie ({{ $porucha->fotografie->count() }}):</strong>
                    <div class="mt-2 grid grid-cols-2 sm:grid-cols-3 gap-3">
                        @foreach($porucha->fotografie as $foto)
                            <a href="{{ $foto->url }}" target="_blank" rel="noopener" class="block">
                                <img src="{{ $foto->url }}" alt="Fotografie {{ $loop->iteration }} poruchy #{{ $porucha->IDPorucha }}" class="w-full h-40 object-cover rounded-lg border border-gray-200">
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>

        @if($isStaff)
            <!-- Panel pro technika / správce: úprava stavu, priority a přiřazení technika (netiskne se) -->
            <div class="no-print mb-6 bg-sky-50 border border-sky-200 p-4 rounded-xl">
                <h2 class="text-base sm:text-lg font-bold text-sky-900 mb-3">Správa poruchy (Technik / Správce)</h2>
                <form action="{{ route('poruchy.update', $porucha->IDPorucha) }}" method="POST" class="grid grid-cols-1 sm:grid-cols-3 gap-3 sm:gap-4 items-end">
                    @csrf
                    @method('PUT')
                    <div>
                        <label class="block text-sm font-medium mb-1">Status poruchy</label>
                        <select name="Status_poruchy" class="w-full border p-2.5 sm:p-2 rounded-lg bg-white text-sm">
                            <option value="Nové" @selected($porucha->Status_poruchy === 'Nové')>Nové</option>
                            <option value="V řešení" @selected($porucha->Status_poruchy === 'V řešení')>V řešení</option>
                            <option value="Vyřešeno" @selected($porucha->Status_poruchy === 'Vyřešeno')>Vyřešeno</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-1">Priorita</label>
                        <select name="Priorita" class="w-full border p-2.5 sm:p-2 rounded-lg bg-white text-sm">
                            <option value="Nízká" @selected($porucha->Priorita === 'Nízká')>Nízká</option>
                            <option value="Střední" @selected($porucha->Priorita === 'Střední')>Střední</option>
                            <option value="Vysoká" @selected($porucha->Priorita === 'Vysoká')>Vysoká</option>
                            <option value="Kritická" @selected($porucha->Priorita === 'Kritická')>Kritická</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-1">Přiřazený technik</label>
                        <select name="IDTechnik" class="w-full border p-2.5 sm:p-2 rounded-lg bg-white text-sm">
                            <option value="">-- Nepřiřazeno --</option>
                            @foreach($technici as $tech)
                                <option value="{{ $tech->id }}" @selected($porucha->IDTechnik == $tech->id)>
                                    {{ $tech->name }} {{ $tech->surname }} ({{ $tech->role_label }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="sm:col-span-3 flex justify-end">
                        <button type="submit" class="w-full sm:w-auto bg-sky-600 text-white px-4 py-2.5 sm:py-2 rounded-lg text-sm font-medium hover:bg-sky-700 cursor-pointer">
                            Uložit změny poruchy
                        </button>
                    </div>
                </form>
            </div>
        @endif

        <h2 class="text-lg sm:text-xl font-bold mb-3 text-slate-800">Záznamy řešení</h2>
        @forelse($porucha->reseni as $r)
            <div class="print-avoid border-l-4 border-blue-500 bg-gray-50 p-3 rounded-r-lg mb-3 text-sm">
                <div class="text-xs text-gray-500 mb-1">
                    Zahájeno: {{ $r->Datum_zahajeni ?? 'Nezadáno' }} | Dokončeno: {{ $r->Datum_dokonceni ?? 'V řešení' }}
                </div>
                <p class="text-gray-800">{{ $r->Popis_reseni }}</p>
            </div>
        @empty
            <p class="text-gray-500 italic text-sm mb-4">K této poruše zatím nebylo zapsáno žádné řešení.</p>
        @endforelse

        @if($isStaff)
            <!-- Formulář pro zapsání řešení technika (jen technik a správce, netiskne se) -->
            <div class="no-print">
                <hr class="my-6">
                <h3 class="text-base sm:text-lg font-bold mb-3 text-slate-800">Přidat záznam o řešení</h3>
                <form action="{{ route('reseni.store', $porucha->IDPorucha) }}" method="POST">
                    @csrf
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 sm:gap-4 mb-3">
                        <div>
                            <label class="block text-sm font-medium mb-1">Datum zahájení</label>
                            <input type="datetime-local" name="Datum_zahajeni" class="w-full border p-2.5 sm:p-2 rounded-lg text-sm">
                        </div>
                        <div>
                            <label class="block text-sm font-medium mb-1">Datum dokončení</label>
                            <input type="datetime-local" name="Datum_dokonceni" class="w-full border p-2.5 sm:p-2 rounded-lg text-sm">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="block text-sm font-medium mb-1">Popis řešení</label>
                        <textarea name="Popis_reseni" rows="3" class="w-full border p-2.5 sm:p-2 rounded-lg text-sm" required placeholder="Popište provedené úkony..."></textarea>
                    </div>
                    <button type="submit" class="w-full sm:w-auto bg-green-600 text-white px-4 py-2.5 sm:py-2 rounded-lg text-sm font-medium hover:bg-green-700 cursor-pointer">
                        Uložit řešení
                    </button>
                </form>
            </div>
        @endif
    </div>
</body>
</html>
