<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>HSL Labs Command Center</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-100 text-slate-900 antialiased">
    <div id="app" class="min-h-screen flex bg-slate-100">
        <aside
            id="sidebar"
            class="fixed top-4 left-0 z-40 h-230 w-65 flex flex-col gap-1.5 bg-white rounded-4xl shadow-[0_18px_45px_rgba(15,23,42,0.08)] px-4 py-5 
                   md:translate-x-0
                   -translate-x-full
                   transition-transform duration-200 ease-out md:mx-5">
            <nav class="space-y-1">
                <button type="button" id="sidebar-dashboard"
                        class="group w-full flex items-center gap-3 px-2 py-2 rounded-2xl text-[13px] text-slate-700 hover:bg-slate-50 transition cursor-pointer">
                    <span class="inline-flex items-center justify-center w-8 h-8 rounded-xl bg-sky-50 text-sky-500 group-hover:bg-sky-100">▢</span>
                    <span>Dashboard</span>
                </button>

                <button type="button" data-modal-open="patients"
                        class="group w-full flex items-center gap-3 px-2 py-2 rounded-2xl text-[13px] text-slate-700 hover:bg-slate-50 transition cursor-pointer">
                    <span class="inline-flex items-center justify-center w-8 h-8 rounded-xl bg-emerald-50 text-emerald-500 group-hover:bg-emerald-100">👤</span>
                    <span>Patient Intake</span>
                </button>

                <button type="button" data-modal-open="disclosures"
                        class="group w-full flex items-center gap-3 px-2 py-2 rounded-2xl text-[13px] text-slate-700 hover:bg-slate-50 transition cursor-pointer">
                    <span class="inline-flex items-center justify-center w-8 h-8 rounded-xl bg-sky-50 text-sky-500 group-hover:bg-sky-100">📄</span>
                    <span>Disclosures</span>
                </button>

                <button type="button" data-modal-open="inventory"
                        class="group w-full flex items-center gap-3 px-2 py-2 rounded-2xl text-[13px] text-slate-700 hover:bg-slate-50 transition cursor-pointer">
                    <span class="inline-flex items-center justify-center w-8 h-8 rounded-xl bg-purple-50 text-purple-500 group-hover:bg-purple-100">📦</span>
                    <span>Inventory</span>
                </button>

                <button type="button" data-modal-open="packaging"
                        class="group w-full flex items-center gap-3 px-2 py-2 rounded-2xl text-[13px] text-slate-700 hover:bg-slate-50 transition cursor-pointer">
                    <span class="inline-flex items-center justify-center w-8 h-8 rounded-xl bg-amber-50 text-amber-500 group-hover:bg-amber-100">📦</span>
                    <span>Packaging</span>
                </button>

                <button type="button" data-modal-open="billing"
                        class="group w-full flex items-center gap-3 px-2 py-2 rounded-2xl text-[13px] text-slate-700 hover:bg-slate-50 transition cursor-pointer">
                    <span class="inline-flex items-center justify-center w-8 h-8 rounded-xl bg-rose-50 text-rose-500 group-hover:bg-rose-100">₹</span>
                    <span>Billing</span>
                </button>

                <button type="button" data-modal-open="training"
                        class="group w-full flex items-center gap-3 px-2 py-2 rounded-2xl text-[13px] text-slate-700 hover:bg-slate-50 transition cursor-pointer">
                    <span class="inline-flex items-center justify-center w-8 h-8 rounded-xl bg-pink-50 text-pink-500 group-hover:bg-pink-100">◆</span>
                    <span>Training</span>
                </button>

                <button type="button" data-modal-open="operations"
                        class="group w-full flex items-center gap-3 px-2 py-2 rounded-2xl text-[13px] text-slate-700 hover:bg-slate-50 transition cursor-pointer">
                    <span class="inline-flex items-center justify-center w-8 h-8 rounded-xl bg-slate-50 text-slate-500 group-hover:bg-slate-100">☰</span>
                    <span>Operations</span>
                </button>
            </nav>
        </aside>

        <div class="flex-1 flex flex-col md:ml-75">
            <x-top-nav />
            <main class="flex-1 px-4 md:px-8 pt-4 pb-8 space-y-6">
                @yield('content')
            </main>
        </div>
        <button
            id="mobile-filter-toggle"
            type="button"
            class="fixed md:hidden bottom-6 right-6 w-14 h-14 rounded-full bg-emerald-500 text-white text-3xl shadow-[0_16px_30px_rgba(16,185,129,0.45)] flex items-center justify-center"
            aria-label="Toggle filters">
            <span class="w-10 h-10">🔍︎</span>
        </button>
        <button
            id="mobile-filter-backdrop"
            class="fixed inset-0 z-100 bg-slate-900/20 sm:hidden hidden"
            aria-hidden="true"
        ></button>

        {{-- MOBILE FILTER SHEET WITH BACK BUTTON --}}
        <div
            id="mobile-filter-sheet"
            class=" md:hidden fixed left-0 w-full z-101 px-2 pb-2 transition-all duration-200 ease-out -bottom-5 opacity-0 pointer-events-none"
        >
            <div class="shadow-[0_-8px_16px_rgba(15,23,42,0.15)] mb-4 bg-white/95 border border-slate-200 rounded-2xl">
                <div class="p-3 space-y-2 relative">
                    <!-- BACK BUTTON -->
                    <button
                        id="mobile-filter-close"
                        class="absolute top-3 right-3 w-8 h-8 rounded-full bg-emerald-500 hover:bg-slate-200 text-white hover:text-emerald-500 flex items-center justify-center text-lg font-bold transition-all"
                    >
                        ×
                    </button>
                    
                    <div class="w-full bg-slate-50 rounded-2xl border border-slate-200 flex flex-col gap-2 px-3 py-3">
                        <input
                            id="filter-search"
                            type="text"
                            placeholder="Search patients, inventory, billing..."
                            class="w-full h-10 rounded-full bg-white border border-slate-200 px-4 text-sm text-slate-600 outline-none"
                        />

                        <div class="flex gap-2">
                            <select id="filter-module"
                                    class="flex-1 h-10 rounded-full border border-slate-200 px-3 text-sm text-slate-700">
                                <option value="all">All Modules</option>
                                <option value="patients">Patients</option>
                                <option value="inventory">Inventory</option>
                                <option value="billing">Billing</option>
                                <option value="training">Training</option>
                            </select>

                            <select id="filter-status"
                                    class="flex-1 h-10 rounded-full border border-slate-200 px-3 text-sm text-slate-700">
                                <option value="all">All Status</option>
                                <option value="pending">Pending</option>
                                <option value="approved">Approved</option>
                                <option value="completed">Completed</option>
                                <option value="paid">Paid</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
</body>
</html>
