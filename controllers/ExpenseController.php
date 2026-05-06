<?php
/**
 * Expense Controller — handles CRUD + analytics
 */

require_once __DIR__ . '/../models/Expense.php';

class ExpenseController
{
    private Expense $model;
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db    = $db;
        $this->model = new Expense($db);
    }

    /**
     * Dashboard — summary cards + paginated expense list
     */
    public function index(): void
    {
        requireAuth();
        $userId = currentUserId();

        // Summary data
        $totalExpenses    = $this->model->getTotalExpenses($userId);
        $monthlyExpenses  = $this->model->getMonthlyExpenses($userId);
        $transactionCount = $this->model->getTransactionCount($userId);

        // Filters
        $filters = [
            'search'    => $_GET['search']    ?? '',
            'category'  => $_GET['category']  ?? '',
            'date_from' => $_GET['date_from'] ?? '',
            'date_to'   => $_GET['date_to']   ?? '',
        ];

        $page = max(1, (int) ($_GET['page'] ?? 1));
        $result = $this->model->getAll($userId, $filters, $page, 10);

        $expenses   = $result['data'];
        $pagination = $result;
        $categories = $this->model->getCategories();

        require __DIR__ . '/../views/dashboard.php';
    }

    /**
     * Store a new expense (POST)
     */
    public function store(): void
    {
        requireAuth();

        // AJAX request
        if ($this->isAjax()) {
            $this->storeAjax();
            return;
        }

        if (!validateCsrfToken($_POST['csrf_token'] ?? '')) {
            setFlash('error', 'Invalid request. Please try again.');
            redirect('index.php?action=dashboard');
            return;
        }

        $errors = $this->validateExpense($_POST);

        if (empty($errors)) {
            $data = [
                'user_id'  => currentUserId(),
                'title'    => sanitize($_POST['title']),
                'amount'   => (float) $_POST['amount'],
                'category' => sanitize($_POST['category']),
                'date'     => $_POST['date'],
                'notes'    => sanitize($_POST['notes'] ?? ''),
            ];

            if ($this->model->create($data)) {
                setFlash('success', 'Expense added successfully!');
            } else {
                setFlash('error', 'Failed to add expense.');
            }
        } else {
            setFlash('error', implode(' ', $errors));
        }

        redirect('index.php?action=dashboard');
    }

    /**
     * Store via AJAX
     */
    private function storeAjax(): void
    {
        header('Content-Type: application/json');

        if (!validateCsrfToken($_POST['csrf_token'] ?? '')) {
            echo json_encode(['success' => false, 'message' => 'Invalid CSRF token.']);
            return;
        }

        $errors = $this->validateExpense($_POST);

        if (!empty($errors)) {
            echo json_encode(['success' => false, 'message' => implode(' ', $errors)]);
            return;
        }

        $data = [
            'user_id'  => currentUserId(),
            'title'    => sanitize($_POST['title']),
            'amount'   => (float) $_POST['amount'],
            'category' => sanitize($_POST['category']),
            'date'     => $_POST['date'],
            'notes'    => sanitize($_POST['notes'] ?? ''),
        ];

        if ($this->model->create($data)) {
            echo json_encode(['success' => true, 'message' => 'Expense added successfully!']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to add expense.']);
        }
    }

    /**
     * Update an existing expense (POST)
     */
    public function update(): void
    {
        requireAuth();

        if ($this->isAjax()) {
            $this->updateAjax();
            return;
        }

        if (!validateCsrfToken($_POST['csrf_token'] ?? '')) {
            setFlash('error', 'Invalid request.');
            redirect('index.php?action=dashboard');
            return;
        }

        $id     = (int) ($_POST['id'] ?? 0);
        $errors = $this->validateExpense($_POST);

        if (empty($errors)) {
            $data = [
                'title'    => sanitize($_POST['title']),
                'amount'   => (float) $_POST['amount'],
                'category' => sanitize($_POST['category']),
                'date'     => $_POST['date'],
                'notes'    => sanitize($_POST['notes'] ?? ''),
            ];

            if ($this->model->update($id, currentUserId(), $data)) {
                setFlash('success', 'Expense updated successfully!');
            } else {
                setFlash('error', 'Failed to update expense.');
            }
        } else {
            setFlash('error', implode(' ', $errors));
        }

        redirect('index.php?action=dashboard');
    }

    /**
     * Update via AJAX
     */
    private function updateAjax(): void
    {
        header('Content-Type: application/json');

        if (!validateCsrfToken($_POST['csrf_token'] ?? '')) {
            echo json_encode(['success' => false, 'message' => 'Invalid CSRF token.']);
            return;
        }

        $id     = (int) ($_POST['id'] ?? 0);
        $errors = $this->validateExpense($_POST);

        if (!empty($errors)) {
            echo json_encode(['success' => false, 'message' => implode(' ', $errors)]);
            return;
        }

        $data = [
            'title'    => sanitize($_POST['title']),
            'amount'   => (float) $_POST['amount'],
            'category' => sanitize($_POST['category']),
            'date'     => $_POST['date'],
            'notes'    => sanitize($_POST['notes'] ?? ''),
        ];

        if ($this->model->update($id, currentUserId(), $data)) {
            echo json_encode(['success' => true, 'message' => 'Expense updated successfully!']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to update expense.']);
        }
    }

    /**
     * Delete an expense (POST)
     */
    public function delete(): void
    {
        requireAuth();

        if ($this->isAjax()) {
            $this->deleteAjax();
            return;
        }

        if (!validateCsrfToken($_POST['csrf_token'] ?? '')) {
            setFlash('error', 'Invalid request.');
            redirect('index.php?action=dashboard');
            return;
        }

        $id = (int) ($_POST['id'] ?? 0);

        if ($this->model->delete($id, currentUserId())) {
            setFlash('success', 'Expense deleted successfully!');
        } else {
            setFlash('error', 'Failed to delete expense.');
        }

        redirect('index.php?action=dashboard');
    }

    /**
     * Delete via AJAX
     */
    private function deleteAjax(): void
    {
        header('Content-Type: application/json');

        if (!validateCsrfToken($_POST['csrf_token'] ?? '')) {
            echo json_encode(['success' => false, 'message' => 'Invalid CSRF token.']);
            return;
        }

        $id = (int) ($_POST['id'] ?? 0);

        if ($this->model->delete($id, currentUserId())) {
            echo json_encode(['success' => true, 'message' => 'Expense deleted successfully!']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to delete expense.']);
        }
    }

    /**
     * Get single expense as JSON (for edit modal)
     */
    public function getExpense(): void
    {
        requireAuth();
        header('Content-Type: application/json');

        $id      = (int) ($_GET['id'] ?? 0);
        $expense = $this->model->getById($id, currentUserId());

        if ($expense) {
            echo json_encode(['success' => true, 'data' => $expense]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Expense not found.']);
        }
    }

    /**
     * Analytics page
     */
    public function analytics(): void
    {
        requireAuth();
        $userId = currentUserId();

        $monthlySummary  = $this->model->getMonthlySummary($userId);
        $categorySummary = $this->model->getCategorySummary($userId);
        $topExpenses     = $this->model->getTopExpenses($userId, 5);
        $totalExpenses   = $this->model->getTotalExpenses($userId);
        $monthlyExpenses = $this->model->getMonthlyExpenses($userId);
        $transactionCount = $this->model->getTransactionCount($userId);
        $categories      = $this->model->getCategories();

        require __DIR__ . '/../views/analytics.php';
    }

    /**
     * Validate expense input
     */
    private function validateExpense(array $data): array
    {
        $errors = [];

        if (empty(trim($data['title'] ?? ''))) {
            $errors[] = 'Title is required.';
        }
        if (empty($data['amount']) || (float) $data['amount'] <= 0) {
            $errors[] = 'Amount must be greater than zero.';
        }
        if (empty(trim($data['category'] ?? ''))) {
            $errors[] = 'Category is required.';
        }
        if (empty($data['date'])) {
            $errors[] = 'Date is required.';
        } elseif (!strtotime($data['date'])) {
            $errors[] = 'Invalid date format.';
        }

        return $errors;
    }

    /**
     * Check if request is AJAX
     */
    private function isAjax(): bool
    {
        return !empty($_SERVER['HTTP_X_REQUESTED_WITH']) &&
               strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';
    }
}
