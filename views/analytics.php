<?php
/**
 * Analytics View — charts + insights
 */
$pageTitle = 'Analytics';
require __DIR__ . '/layout/header.php';
?>

<div class="container">
    <div class="page-header">
        <h1 class="page-title">Analytics</h1>
        <p class="page-subtitle">Insights into your spending patterns</p>
    </div>

    <!-- Summary Cards (repeated for analytics context) -->
    <div class="summary-cards">
        <div class="summary-card">
            <div class="card-icon card-icon-total">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="1" x2="12" y2="23"></line><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path></svg>
            </div>
            <div class="card-content">
                <span class="card-label">Total Expenses</span>
                <span class="card-value"><?= formatCurrency($totalExpenses) ?></span>
            </div>
        </div>
        <div class="summary-card">
            <div class="card-icon card-icon-monthly">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line><line x1="3" y1="10" x2="21" y2="10"></line></svg>
            </div>
            <div class="card-content">
                <span class="card-label">This Month</span>
                <span class="card-value"><?= formatCurrency($monthlyExpenses) ?></span>
            </div>
        </div>
        <div class="summary-card">
            <div class="card-icon card-icon-count">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"></polyline></svg>
            </div>
            <div class="card-content">
                <span class="card-label">Transactions</span>
                <span class="card-value"><?= number_format($transactionCount) ?></span>
            </div>
        </div>
    </div>

    <!-- Charts Grid -->
    <div class="charts-grid">
        <!-- Monthly Spending Trend -->
        <div class="chart-card chart-card-wide" id="monthlyChartCard">
            <div class="chart-header">
                <h3 class="chart-title">Monthly Spending Trend</h3>
                <span class="chart-badge">Last 12 Months</span>
            </div>
            <div class="chart-body">
                <canvas id="monthlyChart"></canvas>
            </div>
        </div>

        <!-- Category Breakdown -->
        <div class="chart-card" id="categoryChartCard">
            <div class="chart-header">
                <h3 class="chart-title">Category Breakdown</h3>
            </div>
            <div class="chart-body chart-body-doughnut">
                <canvas id="categoryChart"></canvas>
            </div>
        </div>

        <!-- Top Expenses -->
        <div class="chart-card" id="topExpensesCard">
            <div class="chart-header">
                <h3 class="chart-title">Top Expenses</h3>
            </div>
            <div class="chart-body">
                <?php if (empty($topExpenses)): ?>
                <div class="empty-state-sm">No expenses yet.</div>
                <?php else: ?>
                <div class="top-expenses-list">
                    <?php foreach ($topExpenses as $i => $top): ?>
                    <div class="top-expense-item">
                        <span class="top-rank"><?= $i + 1 ?></span>
                        <div class="top-info">
                            <span class="top-title"><?= htmlspecialchars($top['title']) ?></span>
                            <span class="category-tag sm" style="--cat-color: <?= getCategoryColor($top['category']) ?>"><?= htmlspecialchars($top['category']) ?></span>
                        </div>
                        <span class="top-amount"><?= formatCurrency($top['amount']) ?></span>
                    </div>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Embed chart data as JSON -->
<script>
    window.chartData = {
        monthly: <?= json_encode($monthlySummary) ?>,
        categories: <?= json_encode($categorySummary) ?>,
        categoryColors: <?= json_encode(array_column($categories, 'color', 'name')) ?>
    };
</script>

<?php require __DIR__ . '/layout/footer.php'; ?>
