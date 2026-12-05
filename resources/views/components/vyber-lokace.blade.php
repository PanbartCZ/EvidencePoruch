@props(['id', 'povinne' => false])

<div id="{{ $id }}" class="lokace-picker"
     data-url="{{ route('lokace.deti') }}" data-povinne="{{ $povinne ? '1' : '0' }}">
    <label class="block text-xs font-semibold uppercase text-slate-500 mb-1">Místo závady</label>
    <div class="lokace-selects grid grid-cols-1 sm:grid-cols-2 gap-3"></div>
    <input type="hidden" name="IDLokace" class="lokace-value">

    <div class="lokace-jine-wrap mt-3 hidden">
        <label class="block text-xs font-semibold uppercase text-slate-500 mb-1">Upřesnění místa</label>
        <input type="text" name="Lokace_text" maxlength="255"
               placeholder="Např. chodba před učebnou 204"
               class="lokace-jine w-full border border-slate-300 p-2.5 sm:p-2 rounded-lg text-sm">
    </div>

    <p class="lokace-cesta mt-2 text-xs text-slate-500"></p>
</div>

@once
<script>
const LOKACE_TYPY = { budova: 'Budova', cast: 'Část', patro: 'Patro', mistnost: 'Místnost' };
const LOKACE_CSS = 'w-full border border-slate-300 p-2.5 sm:p-2 rounded-lg text-sm';

function initLokacePicker(root) {
    const box = root.querySelector('.lokace-selects');
    const hidden = root.querySelector('.lokace-value');
    const info = root.querySelector('.lokace-cesta');
    const jineWrap = root.querySelector('.lokace-jine-wrap');
    const jineInput = root.querySelector('.lokace-jine');
    const JINE = '__jine__';

    async function nactiDeti(idRodic) {
        const r = await fetch(root.dataset.url + (idRodic ? '/' + idRodic : ''), {
            headers: { 'Accept': 'application/json' }
        });
        if (!r.ok) throw new Error('Načtení míst selhalo');
        return r.json();
    }

    function aktualizuj() {
        const vsechny = [...box.querySelectorAll('select')];
        const vybrane = vsechny.filter(s => s.value && s.value !== JINE);
        const posledni = vybrane[vybrane.length - 1];
        hidden.value = posledni ? posledni.value : '';

        info.classList.remove('text-red-600');
        info.textContent = vybrane.map(s => s.options[s.selectedIndex].text).join(' › ');

        const jine = vsechny.some(s => s.value === JINE);
        jineWrap.classList.toggle('hidden', !jine);
        if (!jine) jineInput.value = '';
    }

    async function pridejSelect(idRodic, predvybrano = null) {
        const polozky = await nactiDeti(idRodic);
        if (!polozky.length) return null;

        const wrap = document.createElement('div');
        const label = document.createElement('label');
        label.className = 'block text-xs font-semibold uppercase text-slate-500 mb-1';
        label.textContent = LOKACE_TYPY[polozky[0].Typ] ?? 'Místo';

        const sel = document.createElement('select');
        sel.className = LOKACE_CSS;
        sel.add(new Option('-- Vyberte --', ''));
        polozky.forEach(p => sel.add(new Option(p.Nazev, p.IDLokace)));
        // "Jiné" jen u výběru místnosti
        if (polozky[0].Typ === 'mistnost') {
            sel.add(new Option('Jiné (napsat vlastní)…', JINE));
        }
        if (predvybrano) sel.value = String(predvybrano);

        sel.addEventListener('change', async () => {
            while (wrap.nextElementSibling) wrap.nextElementSibling.remove();
            if (sel.value && sel.value !== JINE) await pridejSelect(sel.value);
            aktualizuj();
        });

        wrap.append(label, sel);
        box.append(wrap);
        return sel;
    }

    root.nastav = async function (cesta = [], text = '') {
        box.innerHTML = '';
        jineInput.value = '';
        let rodic = null;
        for (const id of cesta) {
            await pridejSelect(rodic, id);
            rodic = id;
        }
        let posledni = await pridejSelect(rodic);
        if (text) {
            if (!posledni) {
                // cesta končí vybranou místností, text ji nahradí
                const vsechny = box.querySelectorAll('select');
                posledni = vsechny[vsechny.length - 1] ?? null;
            }
            if (posledni && [...posledni.options].some(o => o.value === JINE)) {
                posledni.value = JINE;
            } else {
                posledni = null;
            }
        }
        aktualizuj();
        if (text && posledni) jineInput.value = text;
    };
jineInput.addEventListener('input', () => {
    const t = jineInput.value.trim();
    const zaklad = info.textContent.split(' › Jiné:')[0];
    info.textContent = t ? zaklad + ' › Jiné: ' + t : zaklad;
});
    const form = root.closest('form');
    if (form && root.dataset.povinne === '1') {
        form.addEventListener('submit', e => {
            const jine = !jineWrap.classList.contains('hidden');
            if (jine && !jineInput.value.trim()) {
                e.preventDefault();
                info.textContent = 'Napište upřesnění místa.';
                info.classList.add('text-red-600');
                return;
            }
            if (!hidden.value) {
                e.preventDefault();
                info.textContent = 'Vyberte alespoň budovu.';
                info.classList.add('text-red-600');
            }
        });
    }

    root.nastav([]);
}

document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('.lokace-picker').forEach(initLokacePicker);
});
</script>
@endonce
