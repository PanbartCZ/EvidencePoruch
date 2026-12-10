{{--
    Vyskakovací okno pro nahlášení poruchy. Potřebuje proměnné $kategorie, $technici a $isStaff.
    Volitelně $redirectTo ('home' = po uložení zpět na dashboard, jinak Detailní poruchy).
--}}
<style>
    .modal-scroll { scrollbar-width: thin; scrollbar-color: #cbd5e1 transparent; }
    .modal-scroll::-webkit-scrollbar { width: 8px; }
    .modal-scroll::-webkit-scrollbar-track { background: transparent; margin: 12px 0; }
    .modal-scroll::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 9999px; }
    .modal-scroll::-webkit-scrollbar-thumb:hover { background: #94a3b8; }
</style>

    <!-- MODAL - NOVÉ HLÁŠENÍ -->
    <div id="createModal" class="fixed inset-0 bg-black/40 hidden flex items-end sm:items-center justify-center p-3 sm:p-4 z-[950]">
    <div class="bg-white rounded-2xl sm:rounded-xl shadow-lg w-full max-w-md overflow-hidden">
        <div class="modal-scroll max-h-[88dvh] overflow-y-auto p-5 sm:p-6">
            <h3 class="text-lg font-bold mb-4">Nové Hlášení Poruchy</h3>
            <form action="{{ route('poruchy.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf
                <input type="hidden" name="redirect_to" value="{{ $redirectTo ?? 'poruchy' }}">
                <x-vyber-lokace id="lokacePickerCreate" :povinne="true" />
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold uppercase text-slate-500 mb-1">Kategorie</label>
                        <select name="IDKategorie" required class="w-full border border-slate-300 p-2.5 sm:p-2 rounded-lg text-sm">
                            <option value="">-- Vyberte --</option>
                            @foreach($kategorie as $kat)
                                <option value="{{ $kat->IDKategorie }}">{{ $kat->Nazev }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold uppercase text-slate-500 mb-1">Priorita</label>
                        <select name="Priorita" required class="w-full border border-slate-300 p-2.5 sm:p-2 rounded-lg text-sm">
                            <option value="Nízká">Nízká</option>
                            <option value="Střední" selected>Střední</option>
                            <option value="Vysoká">Vysoká</option>
                            <option value="Kritická">Kritická</option>
                        </select>
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-semibold uppercase text-slate-500 mb-1">Popis závady</label>
                    <textarea name="Popis" rows="3" placeholder="Stručně popište problém..." class="w-full border border-slate-300 p-2.5 sm:p-2 rounded-lg text-sm"></textarea>
                </div>
                <x-nahrani-fotografii id="fotoUploadCreate" />

                @if($isStaff)
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-semibold uppercase text-slate-500 mb-1">Stav</label>
                            <select name="Status_poruchy" class="w-full border border-slate-300 p-2.5 sm:p-2 rounded-lg text-sm">
                                <option value="Nové" selected>Nové</option>
                                <option value="V řešení">V řešení</option>
                                <option value="Vyřešeno">Vyřešeno</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold uppercase text-slate-500 mb-1">Přiřadit technika</label>
                            <select name="IDTechnik" class="w-full border border-slate-300 p-2.5 sm:p-2 rounded-lg text-sm">
                                <option value="">-- Nepřiřazeno --</option>
                                @foreach($technici as $tech)
                                    <option value="{{ $tech->id }}">{{ $tech->name }} {{ $tech->surname }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                @else
                    <div class="rounded-lg bg-slate-50 border border-slate-200 px-3 py-2 text-xs text-slate-600">
                        Stav hlášení bude automaticky nastaven na <span class="font-semibold text-red-700">Nové</span>.
                    </div>
                @endif

                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" onclick="closeCreateModal()" class="px-4 py-2 border border-slate-300 rounded-lg text-sm cursor-pointer">Zrušit</button>
                    <button type="submit" class="px-4 py-2 bg-teal-700 text-white rounded-lg text-sm font-medium cursor-pointer">Uložit Hlášení</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    (function () {
        const modal = document.getElementById('createModal');
        window.openCreateModal  = () => modal.classList.remove('hidden');
        window.closeCreateModal = () => modal.classList.add('hidden');

        modal.addEventListener('click', e => { if (e.target === modal) closeCreateModal(); });
        document.addEventListener('keydown', e => { if (e.key === 'Escape') closeCreateModal(); });

        // odkaz s ?nahlasit=1 otevře okno hned po načtení
        const params = new URLSearchParams(window.location.search);
        if (params.get('nahlasit') === '1') {
            openCreateModal();
            params.delete('nahlasit');
            const qs = params.toString();
            history.replaceState({}, '', window.location.pathname + (qs ? '?' + qs : ''));
        }
    })();
</script>
