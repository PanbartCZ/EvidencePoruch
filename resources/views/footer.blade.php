@php
    $spravce = \App\Models\User::where('role', 'spravce')
        ->orderBy('surname')
        ->orderBy('name')
        ->first();

    $initials = $spravce
        ? mb_strtoupper(mb_substr($spravce->name, 0, 1) . mb_substr($spravce->surname, 0, 1))
        : '';

    $vyvojari = [
        ['name' => 'Dominik Málek',   'instagram' => 'doda_malek'],
        ['name' => 'Martin Výchopeň', 'instagram' => 'mvychopen'],
    ];
@endphp

<div class="mt-12 w-full bg-white text-sm text-[#5b6784]">

        {{-- BAREVNÝ PROUŽEK (barvy stavů z přehledu) --}}
        <div class="flex h-1 w-full">
            <div class="flex-1 bg-[#2ba5e8]"></div>
            <div class="flex-1 bg-[#ef4444]"></div>
            <div class="flex-1 bg-[#f59e0b]"></div>
            <div class="flex-1 bg-[#22b573]"></div>
        </div>

        <div class="mx-auto max-w-7xl px-6 pb-5 pt-6">
            <div class="grid gap-8 sm:grid-cols-2 sm:gap-10 lg:grid-cols-[1.6fr_1fr_1.4fr]">

                {{-- ZNAČKA --}}
                <div>
                    <div class="mb-3 flex h-10 items-center gap-2.5">
                        <div class="flex size-10 items-center justify-center rounded-xl bg-[#e8f8f1] text-xl text-[#1a7364]">
                            <i class="bi bi-tools"></i>
                        </div>
                        <span class="text-base font-semibold uppercase tracking-wide text-[#1f7fc4]">Hlášení poruch</span>
                    </div>

                    <p class="max-w-xs leading-relaxed text-[#5b6784]">
                        Nahlaste závadu během minuty. Správce ji přidělí technikovi a vy uvidíte, jak se řeší.
                    </p>
                </div>

                {{-- VÝVOJÁŘI --}}
                <div class="border-t border-[#e6ebf3] pt-6 sm:border-0 sm:pt-0">
                    <p class="mb-3 flex items-center text-xs font-medium uppercase tracking-wider text-[#8791a8] lg:h-10">Vývojáři</p>
                    <ul class="flex flex-row flex-wrap gap-x-6 gap-y-3 sm:flex-col sm:gap-2.5">
                        @foreach($vyvojari as $vyvojar)
                            <li class="flex items-center gap-2 text-[#1e2a4a]">
                                <span>{{ $vyvojar['name'] }}</span>

                                @if($vyvojar['instagram'])
                                    <a href="https://www.instagram.com/{{ $vyvojar['instagram'] }}"
                                       target="_blank" rel="noopener noreferrer"
                                       aria-label="Instagram: {{ $vyvojar['name'] }}"
                                       class="group inline-block">
                                        <i class="bi bi-instagram inline-block text-[#8791a8] transition duration-200 group-hover:scale-110 group-hover:bg-[linear-gradient(45deg,#feda75,#fa7e1e,#d62976,#962fbf,#4f5bd5)] group-hover:bg-clip-text group-hover:text-transparent"></i>
                                    </a>
                                @endif
                            </li>
                        @endforeach
                    </ul>
                </div>

                {{-- KONTAKT NA SPRÁVCE --}}
                <div class="self-start rounded-xl border border-[#d5f0e5] bg-[#eefaf6] p-4">
                    @if($spravce)
                        <div class="mb-3 flex items-center gap-3">
                            <div class="flex size-10 shrink-0 items-center justify-center rounded-full bg-[#2ba5e8] text-sm font-semibold text-white">
                                {{ $initials }}
                            </div>
                            <div class="min-w-0">
                                <p class="font-medium text-[#1e2a4a]">{{ $spravce->name }} {{ $spravce->surname }}</p>
                                <span class="mt-0.5 inline-block rounded-full bg-[#0f172a] px-2 py-px text-[11px] text-white">Správce</span>
                            </div>
                        </div>

                        <ul class="flex flex-col gap-2 text-[13px] text-[#1e2a4a]">
                            <li>
                                <a href="tel:{{ preg_replace('/\s+/', '', $spravce->phone) }}"
                                   class="inline-flex items-center gap-2 transition hover:text-[#1a7364]">
                                    <i class="bi bi-telephone-fill text-[#1a7364]"></i> {{ $spravce->phone }}
                                </a>
                            </li>
                            <li>
                                <a href="mailto:{{ $spravce->email }}"
                                   class="inline-flex items-start gap-2 break-all transition hover:text-[#1a7364]">
                                    <i class="bi bi-envelope-fill mt-0.5 text-[#1a7364]"></i> {{ $spravce->email }}
                                </a>
                            </li>
                            <li class="inline-flex items-center gap-2 text-[#5b6784]">
                                <i class="bi bi-clock text-[#1a7364]"></i> Po–Pá 8:00–16:00
                            </li>
                        </ul>
                    @else
                        <p class="text-[#5b6784]">
                            <i class="bi bi-exclamation-circle"></i> Kontakt je momentálně nedostupný.
                        </p>
                    @endif
                </div>
            </div>

            {{-- SPODNÍ LIŠTA --}}
            <div class="mt-6 flex flex-col items-center gap-3 border-t border-[#e6ebf3] pt-4 text-xs text-[#5b6784] sm:flex-row sm:justify-between">
                <p class="flex flex-wrap items-center justify-center gap-x-3 gap-y-1 text-center sm:justify-start sm:text-left">
                    <span>&copy; {{ date('Y') }} Hlášení poruch</span>
                    <span class="hidden text-[#c3cbda] sm:inline" aria-hidden="true">|</span>
                    <span class="inline-flex items-center gap-1.5">
                        <i class="bi bi-mortarboard"></i> Školní projekt - OA a VOŠ Valašské Meziříčí
                    </span>
                </p>

                <div class="flex flex-wrap items-center justify-center gap-x-5 gap-y-2">
                    <a href="#" class="inline-flex items-center gap-1.5 transition hover:text-[#1f7fc4]">
                        <i class="bi bi-file-earmark-text"></i> Podmínky služby
                    </a>
                    <a href="#" class="inline-flex items-center gap-1.5 transition hover:text-[#1f7fc4]">
                        <i class="bi bi-shield-lock"></i> Ochrana soukromí
                    </a>
                    <span>v1.0</span>
                    <button type="button" aria-label="Nahoru" data-scroll-top
        class="inline-flex size-8 cursor-pointer items-center justify-center rounded-full border border-[#d6dde9] transition hover:border-[#1f7fc4] hover:text-[#1f7fc4]">
    <i class="bi bi-arrow-up"></i>
</button>

<script>
    document.querySelector('[data-scroll-top]').addEventListener('click', function () {
        let el = this.parentElement;
        while (el) {
            const overflowY = getComputedStyle(el).overflowY;
            if ((overflowY === 'auto' || overflowY === 'scroll') && el.scrollHeight > el.clientHeight) {
                el.scrollTo({ top: 0, behavior: 'smooth' });
                return;
            }
            el = el.parentElement;
        }
        window.scrollTo({ top: 0, behavior: 'smooth' });
    });
</script>
                </div>
            </div>
        </div>
</div>
