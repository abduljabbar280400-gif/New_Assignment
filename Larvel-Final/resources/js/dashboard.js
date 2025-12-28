import {
    Chart,
    ArcElement,
    LineElement,
    CategoryScale,
    LinearScale,
    PointElement,
    Tooltip,
    DoughnutController,
    LineController,
    Legend,
} from 'chart.js';

Chart.register(ArcElement, LineElement, CategoryScale, LinearScale, PointElement, DoughnutController, LineController, Tooltip, Legend);

const state = {
    search: '',
    module: 'all',
    status: 'all',
    activeOverview: 'patients',
    data: {
        patients: [],
        inventory: [],
        billing: [],
        training: [],
        disclosures: [],
        packaging: [],
        operations: [],
    },
};

let kpiCharts = {};
let overviewChart = null;

document.addEventListener('DOMContentLoaded', () => {
    setupFilters();
    setupSidebarToggle();
    setupModals();
    setupKpiClickHandlers();
    setupFormHandlers();
    loadAllData();
});

async function loadAllData() {
    try {
        const res = await fetch('/db.json');
        const db = await res.json();

        state.data.patients    = (db.patients || []).filter(p => p.name && p.status);
        state.data.inventory   = db.inventory   || [];
        state.data.billing     = db.billing     || [];
        state.data.training    = db.training    || [];
        state.data.disclosures = db.disclosures || [];
        state.data.packaging   = db.packaging   || [];
        state.data.operations  = db.operations  || [];

        ['patients', 'inventory', 'billing', 'disclosures', 'packaging', 'training', 'operations']
            .forEach(loadModuleList);

        refreshUI();
    } catch (e) {
        console.error('Failed to load db.json', e);
    }
}

function setupFilters() {
    const desktopSearch   = document.getElementById('desktop-filter-search');
    const desktopModule   = document.getElementById('desktop-filter-module');
    const desktopStatus   = document.getElementById('desktop-filter-status');

    const mobileSearch    = document.getElementById('filter-search');
    const mobileModule    = document.getElementById('filter-module');
    const mobileStatus    = document.getElementById('filter-status');

    const handleSearchChange = (value) => {
        state.search = (value || '').toLowerCase();
        refreshUI();
    };

    const handleModuleChange = (value) => {
        state.module = value || 'all';
        refreshUI();
    };

    const handleStatusChange = (value) => {
        state.status = value || 'all';
        refreshUI();
    };

    if (desktopSearch) {
        desktopSearch.addEventListener('input', () => {
            handleSearchChange(desktopSearch.value);
            if (mobileSearch) mobileSearch.value = desktopSearch.value;
        });
    }

    if (desktopModule) {
        desktopModule.addEventListener('change', () => {
            handleModuleChange(desktopModule.value);
            if (mobileModule) mobileModule.value = desktopModule.value;
        });
    }

    if (desktopStatus) {
        desktopStatus.addEventListener('change', () => {
            handleStatusChange(desktopStatus.value);
            if (mobileStatus) mobileStatus.value = desktopStatus.value;
        });
    }

    if (mobileSearch) {
        mobileSearch.addEventListener('input', () => {
            handleSearchChange(mobileSearch.value);
            if (desktopSearch) desktopSearch.value = mobileSearch.value;
        });
    }

    if (mobileModule) {
        mobileModule.addEventListener('change', () => {
            handleModuleChange(mobileModule.value);
            if (desktopModule) desktopModule.value = mobileModule.value;
        });
    }

    if (mobileStatus) {
        mobileStatus.addEventListener('change', () => {
            handleStatusChange(mobileStatus.value);
            if (desktopStatus) desktopStatus.value = mobileStatus.value;
        });
    }
}

function setupSidebarToggle() {
    const btn = document.getElementById('mobile-menu-toggle');
    const sidebar = document.getElementById('sidebar');
    const dashboardBtn = document.getElementById('sidebar-dashboard');
    if (!btn || !sidebar) return;

    const toggleSidebar = () => {
        const isOpen = sidebar.classList.contains('translate-x-0');

        if (isOpen) {
            sidebar.classList.remove('translate-x-0');
            sidebar.classList.add('-translate-x-full');
        } else {
            sidebar.classList.remove('-translate-x-full');
            sidebar.classList.add('translate-x-0');
        }
    };

    btn.addEventListener('click', toggleSidebar);

    if (dashboardBtn) {
        dashboardBtn.addEventListener('click', () => {
            sidebar.classList.remove('translate-x-0');
            sidebar.classList.add('-translate-x-full');
        });
    }
}

function setupModals() {
    const openButtons = document.querySelectorAll('[data-modal-open]');
    const closeButtons = document.querySelectorAll('[data-modal-close]');

    openButtons.forEach(btn => {
        btn.addEventListener('click', () => {
            const target = btn.getAttribute('data-modal-open');
            openModal(target);
        });
    });

    closeButtons.forEach(btn => {
        btn.addEventListener('click', () => {
            const id = btn.getAttribute('data-modal-close');
            closeModal(id);
        });
    });

    document.querySelectorAll('[id^="modal-"]').forEach(modal => {
        modal.addEventListener('click', (e) => {
            if (e.target === modal) {
                modal.classList.add('hidden');
                modal.classList.remove('flex');
            }
        });
    });
}

function openModal(module) {
    const id = `modal-${module}`;
    const el = document.getElementById(id);
    if (!el) return;
    el.classList.remove('hidden');
    el.classList.add('flex');
    loadModuleList(module);
}

function closeModal(id) {
    const el = document.getElementById(id);
    if (!el) return;
    el.classList.add('hidden');
    el.classList.remove('flex');
}

function setupKpiClickHandlers() {
    const grid = document.getElementById('kpi-grid');
    if (!grid) return;

    grid.querySelectorAll('[data-overview]').forEach(card => {
        card.addEventListener('click', () => {
            state.activeOverview = card.getAttribute('data-overview');
            updateOverviewChart();
        });
    });
}

function setupFormHandlers() {
    const addHandlers = [
        { buttonId: 'patient-add',    inputId: 'patient-name',    path: 'patients',    field: 'name' },
        { buttonId: 'inventory-add',  inputId: 'inventory-item',  path: 'inventory',   field: 'item' },
        { buttonId: 'billing-add',    inputId: 'billing-amount',  path: 'billing',     field: 'amount' },
        { buttonId: 'disclosure-add', inputId: 'disclosure-text', path: 'disclosures', field: 'text' },
        { buttonId: 'package-add',    inputId: 'package-type',    path: 'packaging',   field: 'type' },
        { buttonId: 'training-add',   inputId: 'training-title',  path: 'training',    field: 'title' },
        { buttonId: 'operation-add',  inputId: 'operation-task',  path: 'operations',  field: 'task' },
    ];

    addHandlers.forEach(x => {
        const btn = document.getElementById(x.buttonId);
        const input = document.getElementById(x.inputId);
        if (!btn || !input) return;

        btn.addEventListener('click', () => {
            const value = input.value.trim();
            if (!value) return;

            const arr = state.data[x.path];
            const nextId = arr.length ? Math.max(...arr.map(i => i.id || 0)) + 1 : 1;
            const obj = { id: nextId, [x.field]: value };
            if (x.path === 'patients') obj.status = 'pending';
            if (x.path === 'billing') obj.status = 'pending';

            arr.push(obj);
            input.value = '';
            loadModuleList(x.path);
            if (['patients', 'inventory', 'billing', 'training'].includes(x.path)) refreshUI();
        });
    });
}

function loadModuleList(module) {
    const map = {
        patients: 'patients-list',
        inventory: 'inventory-list',
        billing: 'billing-list',
        disclosures: 'disclosures-list',
        packaging: 'packaging-list',
        training: 'training-list',
        operations: 'operations-list',
    };
    const ul = document.getElementById(map[module]);
    if (!ul) return;

    ul.innerHTML = '';
    const items = state.data[module] || [];

    items.forEach(item => {
        const li = document.createElement('li');
        li.className = 'px-3 py-2 rounded-lg bg-slate-50 border border-slate-100 text-slate-800 text-sm';

        if (module === 'patients') li.textContent = `${item.name} (${item.status})`;
        else if (module === 'inventory') li.textContent = `${item.item} - stock: ${item.stock}`;
        else if (module === 'billing') li.textContent = `₹ ${item.amount} (${item.status})`;
        else if (module === 'disclosures') li.textContent = item.text;
        else if (module === 'packaging') li.textContent = item.type;
        else if (module === 'training') li.textContent = item.title;
        else if (module === 'operations') li.textContent = item.task;

        ul.appendChild(li);
    });
}

function filterArray(arr) {
    return arr.filter(item => {
        const textMatch = JSON.stringify(item).toLowerCase().includes(state.search);
        let statusMatch = true;

        if (state.status !== 'all' && 'status' in item) {
            statusMatch = item.status === state.status;
        }
        return textMatch && statusMatch;
    });
}

function getFilteredData() {
    const out = { patients: [], inventory: [], billing: [], training: [] };

    if (state.module === 'all' || state.module === 'patients') {
        out.patients = filterArray(state.data.patients || []);
    }
    if (state.module === 'all' || state.module === 'inventory') {
        out.inventory = filterArray(state.data.inventory || []);
    }
    if (state.module === 'all' || state.module === 'billing') {
        out.billing = filterArray(state.data.billing || []);
    }
    if (state.module === 'all' || state.module === 'training') {
        out.training = filterArray(state.data.training || []);
    }
    return out;
}

function refreshUI() {
    const filtered = getFilteredData();

    const patientStats = {
        pending:   filtered.patients.filter(p => p.status === 'pending').length,
        approved:  filtered.patients.filter(p => p.status === 'approved').length,
        completed: filtered.patients.filter(p => p.status === 'completed').length,
    };

    const lowStockItems = filtered.inventory.filter(i => i.stock < 10);

    const billingSummary = {
        pending: filtered.billing.filter(b => b.status === 'pending').length,
        paid:    filtered.billing.filter(b => b.status === 'paid').length,
    };

    const trainingProgress = {
        completed: filtered.training.filter(t => t.completed).length,
        total:     filtered.training.length,
    };

    updateKpi('kpi-patients', [
        { name: 'Pending',   value: patientStats.pending,   color: '#f59e0b' },
        { name: 'Approved',  value: patientStats.approved,  color: '#22c55e' },
        { name: 'Completed', value: patientStats.completed, color: '#3b82f6' },
    ]);

    updateKpi('kpi-inventory', [
        { name: 'Low Stock', value: lowStockItems.length,                      color: '#f59e0b' },
        { name: 'OK',        value: filtered.inventory.length - lowStockItems.length, color: '#22c55e' },
    ]);

    updateKpi('kpi-billing', [
        { name: 'Pending', value: billingSummary.pending, color: '#f59e0b' },
        { name: 'Paid',    value: billingSummary.paid,    color: '#22c55e' },
    ]);

    updateKpi('kpi-training', [
        { name: 'Completed', value: trainingProgress.completed,                      color: '#22c55e' },
        { name: 'Remaining', value: trainingProgress.total - trainingProgress.completed, color: '#3b82f6' },
    ]);

    updateActionTracker(patientStats, lowStockItems, billingSummary, trainingProgress);

    updateOverviewChart();
}

function updateKpi(canvasId, series) {
    const canvas = document.getElementById(canvasId);
    if (!canvas) return;

    const container = canvas.closest('.h-20');
    if (container) {
        canvas.width = container.clientWidth;
        canvas.height = container.clientHeight;
    }

    const labels = series.map(s => s.name);
    const values = series.map(s => s.value);
    const colors = series.map(s => s.color);
    const legendContainer = document.getElementById(canvasId + '-legend');

    if (legendContainer) {
        legendContainer.innerHTML = '';
        series.forEach(item => {
            const li = document.createElement('li');
            li.innerHTML =
                `<span class="inline-block w-2 h-2 rounded-full mr-2" style="background:${item.color}"></span>` +
                `${item.name}: <span class="font-semibold">${item.value}</span>`;
            legendContainer.appendChild(li);
        });
    }

    if (!kpiCharts[canvasId]) {
        kpiCharts[canvasId] = new Chart(canvas, {
            type: 'doughnut',
            data: {
                labels,
                datasets: [{
                    data: values,
                    backgroundColor: colors,
                    borderWidth: 0,
                }],
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                cutout: '70%',
            },
        });
    } else {
        const chart = kpiCharts[canvasId];
        chart.data.labels = labels;
        chart.data.datasets[0].data = values;
        chart.data.datasets[0].backgroundColor = colors;
        chart.resize();
        chart.update('none');
    }
}

function updateOverviewChart() {
    const filtered = getFilteredData();
    let data = [];
    const module = state.activeOverview;
    const titleEl = document.getElementById('overview-title');

    if (module === 'patients') {
        const stats = {
            pending:   filtered.patients.filter(p => p.status === 'pending').length,
            approved:  filtered.patients.filter(p => p.status === 'approved').length,
            completed: filtered.patients.filter(p => p.status === 'completed').length,
        };
        data = [
            { name: 'Pending',   value: stats.pending },
            { name: 'Approved',  value: stats.approved },
            { name: 'Completed', value: stats.completed },
        ];
    } else if (module === 'inventory') {
        const lowStock = filtered.inventory.filter(i => i.stock < 10).length;
        data = [
            { name: 'Low Stock', value: lowStock },
            { name: 'OK',        value: filtered.inventory.length - lowStock },
        ];
    } else if (module === 'billing') {
        const pending = filtered.billing.filter(b => b.status === 'pending').length;
        const paid    = filtered.billing.filter(b => b.status === 'paid').length;
        data = [
            { name: 'Pending', value: pending },
            { name: 'Paid',    value: paid },
        ];
    } else if (module === 'training') {
        const completed = filtered.training.filter(t => t.completed).length;
        data = [
            { name: 'Completed', value: completed },
            { name: 'Remaining', value: filtered.training.length - completed },
        ];
    }

    if (titleEl) {
        titleEl.textContent = module.charAt(0).toUpperCase() + module.slice(1) + ' Overview';
    }

    const labels = data.map(d => d.name);
    const values = data.map(d => d.value);

    const ctx = document.getElementById('overview-chart');
    if (!ctx) return;

    const container = ctx.closest('.h-72');
    if (container) {
        ctx.width = container.clientWidth;
        ctx.height = container.clientHeight;
    }

    if (!overviewChart) {
        overviewChart = new Chart(ctx, {
            type: 'line',
            data: {
                labels,
                datasets: [{
                    label: 'Count',
                    data: values,
                    borderColor: '#2563eb',
                    backgroundColor: 'rgba(37,99,235,0.15)',
                    borderWidth: 3,
                    tension: 0.4,
                    pointRadius: 5,
                    pointBackgroundColor: '#2563eb',
                }],
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: { precision: 0 },
                        grid: { color: '#e5e7eb' },
                    },
                    x: { grid: { display: false } },
                },
                plugins: { legend: { display: false } },
            },
        });
    } else {
        overviewChart.data.labels = labels;
        overviewChart.data.datasets[0].data = values;
        overviewChart.resize();
        overviewChart.update('none');
    }
}

function updateActionTracker(patientStats, lowStockItems, billingSummary, trainingProgress) {
    const tbody = document.getElementById('action-rows');
    if (!tbody) return;

    tbody.innerHTML = '';

    const rows = [
        {
            label: 'Patient Intake',
            module: 'patients',
            pending: patientStats.pending + patientStats.approved,
        },
        {
            label: 'Inventory',
            module: 'inventory',
            pending: lowStockItems.length,
        },
        {
            label: 'Billing',
            module: 'billing',
            pending: billingSummary.pending,
        },
        {
            label: 'Training',
            module: 'training',
            pending: trainingProgress.total - trainingProgress.completed,
        },
    ];

    rows.forEach(row => {
        const tr = document.createElement('tr');
        tr.className = 'border-t border-slate-100';
        tr.innerHTML = `
            <td class="px-3 py-2 text-slate-800">${row.label}</td>
            <td class="px-3 py-2 font-semibold text-slate-900">${row.pending}</td>
            <td class="px-3 py-2 flex flex-wrap gap-2">
                <button
                    class="px-3 py-1.5 text-[11px] rounded-full bg-sky-600 text-white hover:bg-sky-700"
                    data-action="approve"
                    data-module="${row.module}">
                    Approve
                </button>
                <button
                    class="px-3 py-1.5 text-[11px] rounded-full bg-emerald-600 text-white hover:bg-emerald-700"
                    data-action="mark-done"
                    data-module="${row.module}">
                    Mark done
                </button>
            </td>
        `;
        tbody.appendChild(tr);
    });

    tbody.querySelectorAll('button[data-action]').forEach(btn => {
        btn.addEventListener('click', () => handleActionClick(btn));
    });
}

async function handleActionClick(btn) {
    const action = btn.getAttribute('data-action');
    const module = btn.getAttribute('data-module');

    const list = state.data[module] || [];
    let item = null;

    if (action === 'approve') {
        item = list.find(x => x.status === 'pending');
        if (item) item.status = 'approved';
    } else if (action === 'mark-done') {
        if (module === 'billing') {
            item = list.find(x => x.status === 'pending');
            if (item) item.status = 'paid';
        } else if (module === 'patients') {
            item = list.find(x => x.status !== 'completed');
            if (item) item.status = 'completed';
        } else if (module === 'training') {
            item = list.find(x => !x.completed);
            if (item) item.completed = true;
        }
    }

    refreshUI();
}
