@props(['title', 'id'])

<div {{ $attributes->merge([
    'class' =>
        'bg-white border border-slate-200 rounded-2xl shadow-sm px-5 py-4 hover:shadow-md transition-shadow cursor-pointer'
]) }}>
    <div class="flex items-center justify-between mb-2">
        <span class="text-[11px] font-medium tracking-[0.08em] uppercase text-slate-400">
            {{ $title }}
        </span>
    </div>
    <div class="flex items-center gap-4">
        <div class="h-20 w-20">
            <canvas id="{{ $id }}"></canvas>
        </div>
        <ul class="text-xs text-slate-600 space-y-1" id="{{ $id }}-legend"></ul>
    </div>
</div>
