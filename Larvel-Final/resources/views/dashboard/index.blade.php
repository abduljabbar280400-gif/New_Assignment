@extends('layouts.app')

@section('content')
    <div class="hidden md:block sticky top-26 z-30 pt-1 pb-3">
        <div class="w-full bg-white rounded-2xl shadow-sm flex flex-wrap gap-3 items-center px-4 py-3">
            <input
                id="desktop-filter-search"
                type="text"
                placeholder="Search patients, inventory, billing..."
                class="flex-1 min-w-100 h-10 rounded-full bg-slate-100 border border-slate-200 px-4 text-sm text-slate-600 outline-none"
            />

            <select id="desktop-filter-module"
                    class="h-10 rounded-full border border-slate-200 px-3 text-sm text-slate-700">
                <option value="all">All Modules</option>
                <option value="patients">Patients</option>
                <option value="inventory">Inventory</option>
                <option value="billing">Billing</option>
                <option value="training">Training</option>
            </select>

            <select id="desktop-filter-status"
                    class="h-10 rounded-full border border-slate-200 px-3 text-sm text-slate-700">
                <option value="all">All Status</option>
                <option value="pending">Pending</option>
                <option value="approved">Approved</option>
                <option value="completed">Completed</option>
                <option value="paid">Paid</option>
            </select>
        </div>
    </div>
    <section class="space-y-1 mt-2">
        <h1 class="text-[22px] md:text-2xl font-semibold text-slate-900">
            Command Center
        </h1>
        <p class="text-[13px] text-slate-500">
            High-level overview of HSL Labs operations
        </p>
    </section>
    <section id="kpi-grid"
             class="grid grid-cols-1 md:grid-cols-4 gap-4 mt-3">
        <x-kpi-card title="Patients"  id="kpi-patients"  data-overview="patients" />
        <x-kpi-card title="Inventory" id="kpi-inventory" data-overview="inventory" />
        <x-kpi-card title="Billing"   id="kpi-billing"   data-overview="billing" />
        <x-kpi-card title="Training"  id="kpi-training"  data-overview="training" />
    </section>
   {{-- OVERVIEW CHART --}}
<section
    class="mt-4 bg-white border border-slate-200 rounded-2xl shadow-sm px-4 py-4">
    <h2 id="overview-title"
        class="text-sm font-semibold text-slate-900 mb-3">
        Patients Overview
    </h2>
    <div class="h-72 w-full relative">
        <canvas id="overview-chart" class="w-full h-full"></canvas>
    </div>
</section>

    <section
        class="mt-4 bg-white border border-slate-200 rounded-2xl shadow-sm px-4 py-4">
        <h2 class="text-sm font-semibold text-slate-900 mb-3">
            Action Tracker
        </h2>

        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-slate-50 text-xs text-slate-500">
                <tr>
                    <th class="px-3 py-2 text-left font-medium">Module</th>
                    <th class="px-3 py-2 text-left font-medium">Pending</th>
                    <th class="px-3 py-2 text-left font-medium">Actions</th>
                </tr>
                </thead>
                <tbody id="action-rows"></tbody>
            </table>
        </div>
    </section>
    <x-centered-modal id="modal-patients" title="Patient Intake">
        <div class="space-y-4">
            <div class="flex items-center gap-3">
                <input id="patient-name"
                       placeholder="Patient name"
                       class="flex-1 border border-slate-200 rounded-lg px-3 py-2 text-sm bg-white placeholder:text-slate-400 outline-none" />
                <button id="patient-add"
                        class="px-4 py-2 rounded-lg bg-emerald-600 text-white text-sm font-medium hover:bg-emerald-700">
                    Add
                </button>
            </div>
            <ul id="patients-list" class="space-y-2 max-h-64 overflow-y-auto"></ul>
        </div>
    </x-centered-modal>

    <x-centered-modal id="modal-inventory" title="Inventory">
        <div class="space-y-4">
            <div class="flex items-center gap-3">
                <input id="inventory-item"
                       placeholder="Item name"
                       class="flex-1 border border-slate-200 rounded-lg px-3 py-2 text-sm bg-white placeholder:text-slate-400 outline-none" />
                <button id="inventory-add"
                        class="px-4 py-2 rounded-lg bg-emerald-600 text-white text-sm font-medium hover:bg-emerald-700">
                    Add
                </button>
            </div>
            <ul id="inventory-list" class="space-y-2 max-h-64 overflow-y-auto"></ul>
        </div>
    </x-centered-modal>

    <x-centered-modal id="modal-disclosures" title="Disclosures">
        <div class="space-y-4">
            <div class="flex items-center gap-3">
                <input id="disclosure-text"
                       placeholder="Disclosure text"
                       class="flex-1 border border-slate-200 rounded-lg px-3 py-2 text-sm bg-slate-50 placeholder:text-slate-400 outline-none" />
                <button id="disclosure-add"
                        class="px-4 py-2 rounded-lg bg-emerald-600 text-white text-sm font-medium hover:bg-emerald-700">
                    Add
                </button>
            </div>
            <ul id="disclosures-list" class="space-y-2 max-h-64 overflow-y-auto"></ul>
        </div>
    </x-centered-modal>

    <x-centered-modal id="modal-packaging" title="Packaging">
        <div class="space-y-4">
            <div class="flex items-center gap-3">
                <input id="package-type"
                       placeholder="Package type"
                       class="flex-1 border border-slate-200 rounded-lg px-3 py-2 text-sm bg-slate-50 placeholder:text-slate-400 outline-none" />
                <button id="package-add"
                        class="px-4 py-2 rounded-lg bg-emerald-600 text-white text-sm font-medium hover:bg-emerald-700">
                    Add
                </button>
            </div>
            <ul id="packaging-list" class="space-y-2 max-h-64 overflow-y-auto"></ul>
        </div>
    </x-centered-modal>

    <x-centered-modal id="modal-billing" title="Billing">
        <div class="space-y-4">
            <div class="flex items-center gap-3">
                <input id="billing-amount"
                       placeholder="Amount"
                       class="flex-1 border border-slate-200 rounded-lg px-3 py-2 text-sm bg-slate-50 placeholder:text-slate-400 outline-none" />
                <button id="billing-add"
                        class="px-4 py-2 rounded-lg bg-emerald-600 text-white text-sm font-medium hover:bg-emerald-700">
                    Add
                </button>
            </div>
            <ul id="billing-list" class="space-y-2 max-h-64 overflow-y-auto"></ul>
        </div>
    </x-centered-modal>

    <x-centered-modal id="modal-training" title="Training">
        <div class="space-y-4">
            <div class="flex items-center gap-3">
                <input id="training-title"
                       placeholder="Training title"
                       class="flex-1 border border-slate-200 rounded-lg px-3 py-2 text-sm bg-slate-50 placeholder:text-slate-400 outline-none" />
                <button id="training-add"
                        class="px-4 py-2 rounded-lg bg-emerald-600 text-white text-sm font-medium hover:bg-emerald-700">
                    Add
                </button>
            </div>
            <ul id="training-list" class="space-y-2 max-h-64 overflow-y-auto"></ul>
        </div>
    </x-centered-modal>

    <x-centered-modal id="modal-operations" title="Operations Tasks">
        <div class="space-y-4">
            <div class="flex items-center gap-3">
                <input id="operation-task"
                       placeholder="Operation task"
                       class="flex-1 border border-slate-200 rounded-lg px-3 py-2 text-sm bg-slate-50 placeholder:text-slate-400 outline-none" />
                <button id="operation-add"
                        class="px-4 py-2 rounded-lg bg-emerald-600 text-white text-sm font-medium hover:bg-emerald-700">
                    Add
                </button>
            </div>
            <ul id="operations-list" class="space-y-2 max-h-64 overflow-y-auto"></ul>
        </div>
    </x-centered-modal>
@endsection
