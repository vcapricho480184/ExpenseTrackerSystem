<?php
/**
 * Add/Edit Expense Modal (partial — included in dashboard)
 */
?>
<!-- Expense Form Modal -->
<div class="modal-overlay" id="expenseModal">
    <div class="modal">
        <div class="modal-header">
            <h3 class="modal-title" id="modalTitle">Add Expense</h3>
            <button class="modal-close" onclick="closeExpenseModal()" id="modalCloseBtn">&times;</button>
        </div>
        <form id="expenseForm" method="POST" action="index.php?action=store">
            <?= csrfField() ?>
            <input type="hidden" name="id" id="expenseId">
            <div class="modal-body">
                <div class="form-group">
                    <label for="expTitle" class="form-label">Title <span class="required">*</span></label>
                    <input type="text" id="expTitle" name="title" class="form-input" placeholder="e.g. Grocery shopping" required maxlength="255">
                    <span class="form-error" id="titleError"></span>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label for="expAmount" class="form-label">Amount (₱) <span class="required">*</span></label>
                        <input type="number" id="expAmount" name="amount" class="form-input" placeholder="0.00" step="0.01" min="0.01" required>
                        <span class="form-error" id="amountError"></span>
                    </div>
                    <div class="form-group">
                        <label for="expCategory" class="form-label">Category <span class="required">*</span></label>
                        <select id="expCategory" name="category" class="form-select" required>
                            <option value="">Select category</option>
                            <?php foreach ($categories as $cat): ?>
                            <option value="<?= htmlspecialchars($cat['name']) ?>" data-color="<?= $cat['color'] ?>"><?= htmlspecialchars($cat['name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                        <span class="form-error" id="categoryError"></span>
                    </div>
                </div>
                <div class="form-group">
                    <label for="expDate" class="form-label">Date <span class="required">*</span></label>
                    <input type="date" id="expDate" name="date" class="form-input" required value="<?= date('Y-m-d') ?>">
                    <span class="form-error" id="dateError"></span>
                </div>
                <div class="form-group">
                    <label for="expNotes" class="form-label">Notes <span class="optional">(optional)</span></label>
                    <textarea id="expNotes" name="notes" class="form-textarea" rows="3" placeholder="Add any additional notes..."></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-ghost" onclick="closeExpenseModal()">Cancel</button>
                <button type="submit" class="btn btn-primary" id="saveExpenseBtn">Save Expense</button>
            </div>
        </form>
    </div>
</div>
