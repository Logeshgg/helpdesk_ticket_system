/**
 * ============================================================
 * IT Helpdesk — Main Application JS
 * ============================================================
 */

'use strict';

/* ── DOM Ready ──────────────────────────────────────────────── */
document.addEventListener('DOMContentLoaded', function () {
    initSidebar();
    initTooltips();
    initConfirmDialogs();
    initAutoClose();
    autoResizeTextarea();
    initCharCount();
});

/* ── Sidebar Toggle (mobile) ────────────────────────────────── */
function initSidebar() {
    const toggle  = document.getElementById('sidebarToggle');
    const sidebar = document.querySelector('.sidebar');
    const overlay = document.getElementById('sidebarOverlay');

    if (!toggle || !sidebar) return;

    toggle.addEventListener('click', () => {
        sidebar.classList.toggle('show');
        if (overlay) overlay.classList.toggle('show');
    });

    if (overlay) {
        overlay.addEventListener('click', () => {
            sidebar.classList.remove('show');
            overlay.classList.remove('show');
        });
    }
}

/* ── Bootstrap Tooltips ─────────────────────────────────────── */
function initTooltips() {
    const els = document.querySelectorAll('[data-bs-toggle="tooltip"]');
    els.forEach(el => new bootstrap.Tooltip(el, { trigger: 'hover' }));
}

/* ── Confirm Delete / Action Dialogs ────────────────────────── */
function initConfirmDialogs() {
    document.querySelectorAll('[data-confirm]').forEach(el => {
        el.addEventListener('click', function (e) {
            const msg = this.dataset.confirm || 'Are you sure?';
            if (!confirm(msg)) e.preventDefault();
        });
    });
}

/* ── Auto-dismiss flash alerts ──────────────────────────────── */
function initAutoClose() {
    setTimeout(() => {
        document.querySelectorAll('.alert:not(.alert-permanent)').forEach(alert => {
            const bsAlert = new bootstrap.Alert(alert);
            bsAlert.close();
        });
    }, 5000);
}

/* ── Auto-resize textarea ───────────────────────────────────── */
function autoResizeTextarea() {
    document.querySelectorAll('textarea[data-autoresize]').forEach(ta => {
        const resize = () => {
            ta.style.height = 'auto';
            ta.style.height = ta.scrollHeight + 'px';
        };
        ta.addEventListener('input', resize);
        resize();
    });
}

/* ── Character Count ────────────────────────────────────────── */
function initCharCount() {
    document.querySelectorAll('[data-maxlength]').forEach(el => {
        const max     = parseInt(el.dataset.maxlength, 10);
        const counter = document.getElementById(el.dataset.counter);
        if (!counter) return;
        const update = () => {
            const left = max - el.value.length;
            counter.textContent = left + ' chars left';
            counter.className   = left < 20 ? 'text-danger small' : 'text-muted small';
        };
        el.addEventListener('input', update);
        update();
    });
}

/* ── AJAX Helper ────────────────────────────────────────────── */
/**
 * Generic AJAX POST
 * @param {string} url
 * @param {object} data
 * @returns {Promise<object>}
 */
function ajaxPost(url, data) {
    return fetch(url, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
        body: JSON.stringify(data),
    }).then(r => r.json());
}

/* ── Dynamic Category loader ────────────────────────────────── */
const deptSelect = document.getElementById('department_id');
const catSelect  = document.getElementById('category_id');

if (deptSelect && catSelect) {
    deptSelect.addEventListener('change', function () {
        const deptId = this.value;
        catSelect.innerHTML = '<option value="">Loading...</option>';

        fetch(`?page=ajax_tickets&action=categories&dept_id=${deptId}`)
            .then(r => r.json())
            .then(cats => {
                catSelect.innerHTML = '<option value="">-- Select Category --</option>';
                cats.forEach(c => {
                    const opt = document.createElement('option');
                    opt.value       = c.id;
                    opt.textContent = c.name;
                    catSelect.appendChild(opt);
                });
            })
            .catch(() => {
                catSelect.innerHTML = '<option value="">Error loading</option>';
            });
    });
}

/* ── SLA Countdown Timers ────────────────────────────────────── */
document.querySelectorAll('[data-sla-due]').forEach(el => {
    const due = new Date(el.dataset.slaDue).getTime();
    if (isNaN(due)) return;

    const update = () => {
        const diff = due - Date.now();
        if (diff <= 0) {
            el.innerHTML = '<span class="badge bg-danger">Overdue</span>';
            return;
        }
        const h = Math.floor(diff / 3600000);
        const m = Math.floor((diff % 3600000) / 60000);
        const color = h < 2 ? 'danger' : h < 6 ? 'warning' : 'success';
        el.innerHTML = `<span class="badge bg-${color}">${h}h ${m}m left</span>`;
    };
    update();
    setInterval(update, 60000);
});

/* ── Print page ─────────────────────────────────────────────── */
document.querySelectorAll('[data-print]').forEach(btn => {
    btn.addEventListener('click', () => window.print());
});

/* ── Chart.js helpers ───────────────────────────────────────── */
/**
 * Render a doughnut/pie chart
 */
function renderDoughnut(canvasId, labels, data, colors) {
    const ctx = document.getElementById(canvasId);
    if (!ctx) return;
    new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels,
            datasets: [{ data, backgroundColor: colors, borderWidth: 2, borderColor: '#fff' }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { position: 'right', labels: { boxWidth: 12, font: { size: 11 } } },
            },
            cutout: '60%',
        }
    });
}

/**
 * Render a bar chart
 */
function renderBar(canvasId, labels, datasets, options = {}) {
    const ctx = document.getElementById(canvasId);
    if (!ctx) return;
    new Chart(ctx, {
        type: 'bar',
        data: { labels, datasets },
        options: {
            responsive: true,
            plugins: { legend: { display: datasets.length > 1 } },
            scales: { y: { beginAtZero: true, ticks: { precision: 0 } } },
            ...options
        }
    });
}

/**
 * Render a line chart
 */
function renderLine(canvasId, labels, datasets) {
    const ctx = document.getElementById(canvasId);
    if (!ctx) return;
    new Chart(ctx, {
        type: 'line',
        data: { labels, datasets },
        options: {
            responsive: true,
            tension: 0.4,
            plugins: { legend: { display: datasets.length > 1 } },
            scales: { y: { beginAtZero: true, ticks: { precision: 0 } } },
        }
    });
}
