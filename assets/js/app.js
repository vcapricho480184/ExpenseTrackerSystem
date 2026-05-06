/**
 * ExpenseTracker — Client-Side Logic
 */

document.addEventListener('DOMContentLoaded', () => {
    initDarkMode();
    initUserMenu();
    initCharts();
});

/* ── Dark Mode ─────────────────────────────── */
function initDarkMode() {
    const toggle = document.getElementById('darkModeToggle');
    if (!toggle) return;
    if (localStorage.getItem('darkMode') === 'true') {
        document.body.classList.add('dark-mode');
    }
    toggle.addEventListener('click', () => {
        document.body.classList.toggle('dark-mode');
        localStorage.setItem('darkMode', document.body.classList.contains('dark-mode'));
    });
}

/* ── User Menu Dropdown ────────────────────── */
function initUserMenu() {
    const btn = document.getElementById('userMenuBtn');
    const menu = document.getElementById('userMenu');
    if (!btn || !menu) return;
    btn.addEventListener('click', (e) => {
        e.stopPropagation();
        menu.classList.toggle('open');
    });
    document.addEventListener('click', () => menu.classList.remove('open'));
}

/* ── Expense Modal ─────────────────────────── */
function openAddModal() {
    const modal = document.getElementById('expenseModal');
    const form = document.getElementById('expenseForm');
    document.getElementById('modalTitle').textContent = 'Add Expense';
    document.getElementById('saveExpenseBtn').textContent = 'Save Expense';
    form.action = 'index.php?action=store';
    form.reset();
    document.getElementById('expenseId').value = '';
    document.getElementById('expDate').value = new Date().toISOString().split('T')[0];
    clearFormErrors();
    modal.classList.add('open');
}

function openEditModal(id) {
    const modal = document.getElementById('expenseModal');
    const form = document.getElementById('expenseForm');
    document.getElementById('modalTitle').textContent = 'Edit Expense';
    document.getElementById('saveExpenseBtn').textContent = 'Update Expense';
    form.action = 'index.php?action=update';
    clearFormErrors();

    fetch('index.php?action=get_expense&id=' + id)
        .then(r => r.json())
        .then(res => {
            if (res.success) {
                const d = res.data;
                document.getElementById('expenseId').value = d.id;
                document.getElementById('expTitle').value = d.title;
                document.getElementById('expAmount').value = d.amount;
                document.getElementById('expCategory').value = d.category;
                document.getElementById('expDate').value = d.date;
                document.getElementById('expNotes').value = d.notes || '';
                modal.classList.add('open');
            } else {
                showToast('error', res.message || 'Failed to load expense.');
            }
        })
        .catch(() => showToast('error', 'Network error. Please try again.'));
}

function closeExpenseModal() {
    document.getElementById('expenseModal').classList.remove('open');
}

/* ── Delete Modal ──────────────────────────── */
function openDeleteModal(id) {
    document.getElementById('deleteExpenseId').value = id;
    document.getElementById('deleteModal').classList.add('open');
}

function closeDeleteModal() {
    document.getElementById('deleteModal').classList.remove('open');
}

/* ── Form Validation ───────────────────────── */
function clearFormErrors() {
    document.querySelectorAll('.form-error').forEach(el => el.textContent = '');
    document.querySelectorAll('.form-input, .form-select').forEach(el => el.style.borderColor = '');
}

const expenseForm = document.getElementById('expenseForm');
if (expenseForm) {
    expenseForm.addEventListener('submit', function(e) {
        clearFormErrors();
        let valid = true;
        const title = document.getElementById('expTitle');
        const amount = document.getElementById('expAmount');
        const category = document.getElementById('expCategory');
        const date = document.getElementById('expDate');

        if (!title.value.trim()) {
            document.getElementById('titleError').textContent = 'Title is required.';
            title.style.borderColor = 'var(--danger)';
            valid = false;
        }
        if (!amount.value || parseFloat(amount.value) <= 0) {
            document.getElementById('amountError').textContent = 'Enter a valid amount.';
            amount.style.borderColor = 'var(--danger)';
            valid = false;
        }
        if (!category.value) {
            document.getElementById('categoryError').textContent = 'Select a category.';
            category.style.borderColor = 'var(--danger)';
            valid = false;
        }
        if (!date.value) {
            document.getElementById('dateError').textContent = 'Date is required.';
            date.style.borderColor = 'var(--danger)';
            valid = false;
        }
        if (!valid) e.preventDefault();
    });
}

/* ── Toast Notifications ───────────────────── */
function showToast(type, message) {
    const container = document.getElementById('toastContainer');
    if (!container) return;
    const toast = document.createElement('div');
    toast.className = 'toast toast-' + type;
    toast.innerHTML = '<span class="toast-message">' + message + '</span>' +
        '<button class="toast-close" onclick="this.parentElement.remove()">&times;</button>';
    container.appendChild(toast);
    requestAnimationFrame(() => toast.classList.add('show'));
    setTimeout(() => {
        toast.classList.remove('show');
        setTimeout(() => toast.remove(), 400);
    }, 4000);
}

/* ── Close modals on overlay click ─────────── */
document.querySelectorAll('.modal-overlay').forEach(overlay => {
    overlay.addEventListener('click', (e) => {
        if (e.target === overlay) {
            overlay.classList.remove('open');
        }
    });
});

/* ── Close modals on Escape key ────────────── */
document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') {
        document.querySelectorAll('.modal-overlay.open').forEach(m => m.classList.remove('open'));
    }
});

/* ── Chart.js Initialization ───────────────── */
function initCharts() {
    if (typeof window.chartData === 'undefined') return;
    const data = window.chartData;
    const isDark = document.body.classList.contains('dark-mode');
    const gridColor = isDark ? 'rgba(255,255,255,0.06)' : 'rgba(0,0,0,0.06)';
    const textColor = isDark ? '#8b92a8' : '#6b7280';

    Chart.defaults.font.family = "'Inter', sans-serif";
    Chart.defaults.color = textColor;

    // Monthly Spending Trend (Bar Chart)
    const monthlyCtx = document.getElementById('monthlyChart');
    if (monthlyCtx && data.monthly) {
        const labels = data.monthly.map(m => {
            const [y, mo] = m.month.split('-');
            return new Date(y, mo - 1).toLocaleDateString('en-US', { month: 'short', year: '2-digit' });
        });
        const values = data.monthly.map(m => parseFloat(m.total));

        new Chart(monthlyCtx, {
            type: 'bar',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Spending',
                    data: values,
                    backgroundColor: 'rgba(0, 212, 170, 0.3)',
                    borderColor: '#00D4AA',
                    borderWidth: 2,
                    borderRadius: 8,
                    borderSkipped: false,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: isDark ? '#1e2340' : '#fff',
                        titleColor: isDark ? '#e8ecf4' : '#1a1d29',
                        bodyColor: isDark ? '#8b92a8' : '#6b7280',
                        borderColor: isDark ? '#2d3456' : '#e5e7eb',
                        borderWidth: 1,
                        padding: 12,
                        cornerRadius: 8,
                        callbacks: {
                            label: ctx => '₱' + ctx.parsed.y.toLocaleString(undefined, {minimumFractionDigits: 2})
                        }
                    }
                },
                scales: {
                    x: { grid: { display: false }, ticks: { font: { size: 11 } } },
                    y: {
                        grid: { color: gridColor },
                        ticks: {
                            font: { size: 11 },
                            callback: v => '₱' + v.toLocaleString()
                        }
                    }
                }
            }
        });
        monthlyCtx.parentElement.style.height = '300px';
    }

    // Category Breakdown (Doughnut)
    const catCtx = document.getElementById('categoryChart');
    if (catCtx && data.categories) {
        const catLabels = data.categories.map(c => c.category);
        const catValues = data.categories.map(c => parseFloat(c.total));
        const catColors = catLabels.map(name => data.categoryColors[name] || '#B8B8B8');

        new Chart(catCtx, {
            type: 'doughnut',
            data: {
                labels: catLabels,
                datasets: [{
                    data: catValues,
                    backgroundColor: catColors,
                    borderWidth: 0,
                    hoverOffset: 8,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                cutout: '65%',
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: { padding: 16, usePointStyle: true, pointStyleWidth: 10, font: { size: 12 } }
                    },
                    tooltip: {
                        backgroundColor: isDark ? '#1e2340' : '#fff',
                        titleColor: isDark ? '#e8ecf4' : '#1a1d29',
                        bodyColor: isDark ? '#8b92a8' : '#6b7280',
                        borderColor: isDark ? '#2d3456' : '#e5e7eb',
                        borderWidth: 1,
                        padding: 12,
                        cornerRadius: 8,
                        callbacks: {
                            label: ctx => ctx.label + ': ₱' + ctx.parsed.toLocaleString(undefined, {minimumFractionDigits: 2})
                        }
                    }
                }
            }
        });
    }
}
