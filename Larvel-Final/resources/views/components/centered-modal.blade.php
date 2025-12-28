@props(['id', 'title'])

<div id="{{ $id }}"
     class="hidden fixed inset-0 z-50 bg-slate-300/30 backdrop-blur-sm items-center justify-center">
    <div class="w-full max-w-xl bg-white rounded-2xl border border-slate-200 shadow-[0_18px_45px_rgba(15,23,42,0.18)]">
        <div class="flex items-center justify-between border-b border-slate-100 px-5 py-3">
            <h2 class="text-sm font-semibold text-slate-900">
                {{ $title }}
            </h2>
            <button type="button"
                    data-modal-close="{{ $id }}"
                    class="w-7 h-7 inline-flex items-center justify-center rounded-full bg-slate-100 text-slate-500 hover:bg-slate-200">
                ×
            </button>
        </div>
        <div class="px-5 py-4">
            {{ $slot }}
        </div>
    </div>
</div>
