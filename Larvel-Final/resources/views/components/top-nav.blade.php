<header class="sticky top-0 z-30 px-4 md:px-8 pt-4">
    <div
        class="w-full h-18 bg-white rounded-2xl shadow-[0_18px_45px_rgba(15,23,42,0.08)] flex items-center justify-between px-4 md:px-6">
        <div class="flex items-center gap-3">
            {{-- mobile menu --}}
            <button id="mobile-menu-toggle"
                    class="md:hidden inline-flex items-center justify-center w-9 h-9 rounded-lg border border-slate-200 text-slate-600">
                ☰
            </button>

            {{-- logo image --}}
            <div class="flex items-center justify-center w-10 h-10 rounded-full overflow-hidden bg-slate-100">
                <img
                    src="{{ asset('assets/icons/1600w-enoKffV7vWg.jpg') }}"
                    alt="HSL Labs logo"
                    class="w-full h-full object-cover">
            </div>

            <div>
                <div class="text-sm font-semibold text-slate-900">
                    HSL Labs Command Center
                </div>
                <div class="text-xs text-slate-500">
                    Healthcare Diagnostics &amp; Lab Operations
                </div>
            </div>
        </div>
    </div>
</header>
