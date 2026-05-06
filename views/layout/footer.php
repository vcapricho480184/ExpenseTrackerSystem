    </main>

    <!-- Delete Confirmation Modal -->
    <div class="modal-overlay" id="deleteModal">
        <div class="modal modal-sm">
            <div class="modal-header">
                <h3 class="modal-title">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#FF6B6B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"></path><line x1="12" y1="9" x2="12" y2="13"></line><line x1="12" y1="17" x2="12.01" y2="17"></line></svg>
                    Confirm Delete
                </h3>
                <button class="modal-close" onclick="closeDeleteModal()">&times;</button>
            </div>
            <div class="modal-body">
                <p>Are you sure you want to delete this expense? This action cannot be undone.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-ghost" onclick="closeDeleteModal()">Cancel</button>
                <form id="deleteForm" method="POST" action="index.php?action=delete" style="display:inline">
                    <?= csrfField() ?>
                    <input type="hidden" name="id" id="deleteExpenseId">
                    <button type="submit" class="btn btn-danger" id="confirmDeleteBtn">Delete</button>
                </form>
            </div>
        </div>
    </div>

    <script src="assets/js/app.js"></script>

    <script>
        // Auto-dismiss flash toast after 4 seconds
        const flashToast = document.getElementById('flash-toast');
        if (flashToast) {
            setTimeout(() => {
                flashToast.classList.remove('show');
                setTimeout(() => flashToast.remove(), 400);
            }, 4000);
        }
    </script>
</body>
</html>
