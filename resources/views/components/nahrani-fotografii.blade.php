@props(['id', 'max' => 5, 'maxMb' => 10])

@php
    $chyby = collect($errors->get('Fotografie'))
        ->merge(collect($errors->get('Fotografie.*'))->flatten())
        ->unique();
@endphp

<div id="{{ $id }}" class="foto-upload" data-max="{{ $max }}" data-max-mb="{{ $maxMb }}">
    <label class="block text-xs font-semibold uppercase text-slate-500 mb-1">Fotografie (volitelné)</label>

    <input type="file" name="Fotografie[]" multiple
           accept="image/jpeg,image/png,image/webp" class="foto-input sr-only" tabindex="-1">

    <button type="button"
            class="foto-pridat w-full border border-dashed border-slate-300 bg-white hover:bg-slate-50 text-slate-600 p-2.5 sm:p-2 rounded-lg text-sm cursor-pointer">
        + Přidat fotografie
    </button>

    <div class="foto-nahledy mt-3 grid grid-cols-3 gap-2 hidden"></div>

    <p class="mt-1 text-xs text-slate-400">
        JPG, PNG nebo WebP, max. {{ $maxMb }} MB na fotografii. Maximální počet fotografií: {{ $max }}.
    </p>
    <p class="foto-chyba mt-1 text-xs text-red-600 hidden"></p>

    @foreach($chyby as $chyba)
        <p class="mt-1 text-xs text-red-600">{{ $chyba }}</p>
    @endforeach
</div>

@once
<script>
function initNahraniFotografii(root) {
    const input = root.querySelector('.foto-input');
    const tlacitko = root.querySelector('.foto-pridat');
    const nahledy = root.querySelector('.foto-nahledy');
    const chyba = root.querySelector('.foto-chyba');
    const max = parseInt(root.dataset.max, 10);
    const maxBajtu = parseFloat(root.dataset.maxMb) * 1024 * 1024;
    const POVOLENE = ['image/jpeg', 'image/png', 'image/webp'];

    // Soubory, které se skutečně odešlou (uživatel je může jednotlivě odebírat)
    let soubory = [];

    function synchronizuj() {
        const dt = new DataTransfer();
        soubory.forEach(s => dt.items.add(s.soubor));
        input.files = dt.files;
    }

    function vykresli() {
        nahledy.innerHTML = '';
        nahledy.classList.toggle('hidden', soubory.length === 0);
        tlacitko.disabled = soubory.length >= max;
        tlacitko.classList.toggle('opacity-50', soubory.length >= max);
        tlacitko.textContent = soubory.length ? '+ Přidat další fotografie' : '+ Přidat fotografie';

        soubory.forEach((s, index) => {
            const box = document.createElement('div');
            box.className = 'relative';

            const img = document.createElement('img');
            img.src = s.url;
            img.alt = s.soubor.name;
            img.className = 'w-full h-20 object-cover rounded-lg border border-slate-200';

            const odebrat = document.createElement('button');
            odebrat.type = 'button';
            odebrat.setAttribute('aria-label', 'Odebrat fotografii ' + s.soubor.name);
            odebrat.className = 'absolute -top-2 -right-2 size-6 rounded-full bg-red-600 text-white text-sm leading-none flex items-center justify-center shadow cursor-pointer hover:bg-red-700';
            odebrat.innerHTML = '&times;';
            odebrat.addEventListener('click', () => {
                URL.revokeObjectURL(s.url);
                soubory.splice(index, 1);
                chyba.classList.add('hidden');
                synchronizuj();
                vykresli();
            });

            box.append(img, odebrat);
            nahledy.append(box);
        });
    }

    tlacitko.addEventListener('click', () => input.click());

    input.addEventListener('change', () => {
        const problemy = [];

        [...input.files].forEach(f => {
            const duplicita = soubory.some(s =>
                s.soubor.name === f.name && s.soubor.size === f.size && s.soubor.lastModified === f.lastModified);

            if (duplicita) return;
            if (!POVOLENE.includes(f.type)) {
                problemy.push(f.name + ': nepodporovaný formát (povoleno JPG, PNG, WebP).');
            } else if (f.size > maxBajtu) {
                problemy.push(f.name + ': soubor je větší než ' + root.dataset.maxMb + ' MB.');
            } else if (soubory.length >= max) {
                problemy.push('Maximální počet fotografií u jednoho hlášení je ' + max + '.');
            } else {
                soubory.push({ soubor: f, url: URL.createObjectURL(f) });
            }
        });

        chyba.textContent = [...new Set(problemy)].join(' ');
        chyba.classList.toggle('hidden', problemy.length === 0);
        synchronizuj();
        vykresli();
    });
}

document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('.foto-upload').forEach(initNahraniFotografii);
});
</script>
@endonce
