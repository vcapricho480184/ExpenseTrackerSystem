<?php
/**
 * Dashboard View — summary cards, filters, expense table, pagination
 */
$pageTitle = 'Dashboard';
require __DIR__ . '/layout/header.php';
?>

<div class="container">
    <!-- Summary Cards -->
    <div class="summary-cards">
        <div class="summary-card" id="card-total">
            <div class="card-icon card-icon-total">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="9" y1="3" x2="9" y2="21"></line>
                    <path d="M9 6h6a4 4 0 0 1 0 8H9"></path>
                    <line x1="6" y1="8" x2="15" y2="8"></line>
                    <line x1="6" y1="11" x2="15" y2="11"></line>
                </svg>
            </div>
            <div class="card-content">
                <span class="card-label">Total Expenses</span>
                <span class="card-value" data-count="<?= $totalExpenses ?>"><?= formatCurrency($totalExpenses) ?></span>
            </div>
        </div>
        <div class="summary-card" id="card-monthly">
            <div class="card-icon card-icon-monthly">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line><line x1="3" y1="10" x2="21" y2="10"></line></svg>
            </div>
            <div class="card-content">
                <span class="card-label">This Month</span>
                <span class="card-value"><?= formatCurrency($monthlyExpenses) ?></span>
            </div>
        </div>
        <div class="summary-card" id="card-transactions">
            <div class="card-icon card-icon-count">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"></polyline></svg>
            </div>
            <div class="card-content">
                <span class="card-label">Transactions</span>
                <span class="card-value"><?= number_format($transactionCount) ?></span>
            </div>
        </div>
    </div>

    <!-- Filter Bar -->
    <div class="filter-bar" id="filterBar">
        <form method="GET" action="index.php" class="filter-form" id="filterForm">
            <input type="hidden" name="action" value="dashboard">
            <div class="filter-group">
                <div class="filter-item">
                    <label class="filter-label">Search</label>
                    <div class="input-wrapper input-sm">
                        <svg class="input-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
                        <input type="text" name="search" class="form-input" placeholder="Search expenses..." value="<?= htmlspecialchars($filters['search'] ?? '') ?>" id="searchInput">
                    </div>
                </div>
                <div class="filter-item">
                    <label class="filter-label">Category</label>
                    <select name="category" class="form-select" id="categoryFilter">
                        <option value="">All Categories</option>
                        <?php foreach ($categories as $cat): ?>
                        <option value="<?= htmlspecialchars($cat['name']) ?>" <?= ($filters['category'] ?? '') === $cat['name'] ? 'selected' : '' ?>><?= htmlspecialchars($cat['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="filter-item">
                    <label class="filter-label">From</label>
                    <input type="date" name="date_from" class="form-input input-date" value="<?= htmlspecialchars($filters['date_from'] ?? '') ?>" id="dateFrom">
                </div>
                <div class="filter-item">
                    <label class="filter-label">To</label>
                    <input type="date" name="date_to" class="form-input input-date" value="<?= htmlspecialchars($filters['date_to'] ?? '') ?>" id="dateTo">
                </div>
                <div class="filter-actions">
                    <button type="submit" class="btn btn-sm btn-primary" id="applyFilter">Apply</button>
                    <a href="index.php?action=dashboard" class="btn btn-sm btn-ghost" id="clearFilter">Clear</a>
                </div>
            </div>
        </form>
    </div>

    <!-- Actions Bar -->
    <div class="actions-bar">
        <h2 class="section-title">Expenses</h2>
        <button class="btn btn-primary" onclick="openAddModal()" id="addExpenseBtn">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
            Add Expense
        </button>
    </div>

    <!-- Expense Table -->
    <div class="table-wrapper">
        <?php if (empty($expenses)): ?>
        <div class="empty-state">
            <svg width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1" opacity="0.4"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="16" y1="13" x2="8" y2="13"></line><line x1="16" y1="17" x2="8" y2="17"></line></svg>
            <h3>No expenses found</h3>
            <p>Start tracking your spending by adding your first expense.</p>
        </div>
        <?php else: ?>
        <table class="expense-table" id="expenseTable">
            <thead>
                <tr>
                    <th>Title</th>
                    <th>Amount</th>
                    <th>Category</th>
                    <th>Date</th>
                    <th>Notes</th>
                    <th class="th-actions">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($expenses as $exp): ?>
                <tr data-id="<?= $exp['id'] ?>">
                    <td class="td-title"><?= htmlspecialchars($exp['title']) ?></td>
                    <td class="td-amount"><?= formatCurrency($exp['amount']) ?></td>
                    <td>
                        <span class="category-tag" style="--cat-color: <?= getCategoryColor($exp['category']) ?>">
                            <?= htmlspecialchars($exp['category']) ?>
                        </span>
                    </td>
                    <td class="td-date"><?= formatDate($exp['date']) ?></td>
                    <td class="td-notes"><?= htmlspecialchars($exp['notes'] ?? '—') ?></td>
                    <td class="td-actions">
                        <button class="btn-icon btn-edit" onclick="openEditModal(<?= $exp['id'] ?>)" title="Edit">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path></svg>
                        </button>
                        <button class="btn-icon btn-delete" onclick="openDeleteModal(<?= $exp['id'] ?>)" title="Delete">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 6 21 6"></polyline><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path></svg>
                        </button>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <!-- Pagination -->
        <?php if ($pagination['totalPages'] > 1): ?>
        <div class="pagination" id="pagination">
            <?php
            $baseUrl = 'index.php?action=dashboard';
            if (!empty($filters['search']))    $baseUrl .= '&search=' . urlencode($filters['search']);
            if (!empty($filters['category']))  $baseUrl .= '&category=' . urlencode($filters['category']);
            if (!empty($filters['date_from'])) $baseUrl .= '&date_from=' . urlencode($filters['date_from']);
            if (!empty($filters['date_to']))   $baseUrl .= '&date_to=' . urlencode($filters['date_to']);
            ?>
            <?php if ($pagination['page'] > 1): ?>
            <a href="<?= $baseUrl ?>&page=<?= $pagination['page'] - 1 ?>" class="page-link">&laquo; Prev</a>
            <?php endif; ?>

            <?php for ($i = 1; $i <= $pagination['totalPages']; $i++): ?>
            <a href="<?= $baseUrl ?>&page=<?= $i ?>" class="page-link <?= $i === $pagination['page'] ? 'active' : '' ?>"><?= $i ?></a>
            <?php endfor; ?>

            <?php if ($pagination['page'] < $pagination['totalPages']): ?>
            <a href="<?= $baseUrl ?>&page=<?= $pagination['page'] + 1 ?>" class="page-link">Next &raquo;</a>
            <?php endif; ?>
        </div>
        <?php endif; ?>
        <?php endif; ?>
    </div>
</div>

<?php require __DIR__ . '/expenses/_form_modal.php'; ?>
<?php require __DIR__ . '/layout/footer.php'; ?>
