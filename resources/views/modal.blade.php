@vite(['resources/css/app.css', 'resources/js/app.js'])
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