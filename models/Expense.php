<?php
/**
 * Expense Model — handles all expense data access
 */

class Expense
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    /**
     * Get paginated expenses with optional filters
     */
    public function getAll(int $userId, array $filters = [], int $page = 1, int $perPage = 10): array
    {
        $where  = ["e.user_id = :user_id"];
        $params = [':user_id' => $userId];

        // Search filter
        if (!empty($filters['search'])) {
            $where[] = "e.title LIKE :search";
            $params[':search'] = '%' . $filters['search'] . '%';
        }

        // Category filter
        if (!empty($filters['category'])) {
            $where[] = "e.category = :category";
            $params[':category'] = $filters['category'];
        }

        // Date range filter
        if (!empty($filters['date_from'])) {
            $where[] = "e.date >= :date_from";
            $params[':date_from'] = $filters['date_from'];
        }
        if (!empty($filters['date_to'])) {
            $where[] = "e.date <= :date_to";
            $params[':date_to'] = $filters['date_to'];
        }

        $whereClause = implode(' AND ', $where);

        // Get total count
        $countStmt = $this->db->prepare("SELECT COUNT(*) FROM expenses e WHERE $whereClause");
        $countStmt->execute($params);
        $total = (int) $countStmt->fetchColumn();

        // Get paginated results
        $offset = ($page - 1) * $perPage;
        $stmt = $this->db->prepare(
            "SELECT e.* FROM expenses e
             WHERE $whereClause
             ORDER BY e.date DESC, e.created_at DESC
             LIMIT :limit OFFSET :offset"
        );

        foreach ($params as $key => $val) {
            $stmt->bindValue($key, $val);
        }
        $stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();

        return [
            'data'        => $stmt->fetchAll(),
            'total'       => $total,
            'page'        => $page,
            'perPage'     => $perPage,
            'totalPages'  => (int) ceil($total / $perPage),
        ];
    }

    /**
     * Get single expense by ID (scoped to user)
     */
    public function getById(int $id, int $userId): ?array
    {
        $stmt = $this->db->prepare(
            "SELECT * FROM expenses WHERE id = :id AND user_id = :user_id LIMIT 1"
        );
        $stmt->execute([':id' => $id, ':user_id' => $userId]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    /**
     * Create a new expense
     */
    public function create(array $data): bool
    {
        $stmt = $this->db->prepare(
            "INSERT INTO expenses (user_id, title, amount, category, date, notes)
             VALUES (:user_id, :title, :amount, :category, :date, :notes)"
        );
        return $stmt->execute([
            ':user_id'  => $data['user_id'],
            ':title'    => $data['title'],
            ':amount'   => $data['amount'],
            ':category' => $data['category'],
            ':date'     => $data['date'],
            ':notes'    => $data['notes'] ?? null,
        ]);
    }

    /**
     * Update an existing expense
     */
    public function update(int $id, int $userId, array $data): bool
    {
        $stmt = $this->db->prepare(
            "UPDATE expenses
             SET title = :title, amount = :amount, category = :category,
                 date = :date, notes = :notes
             WHERE id = :id AND user_id = :user_id"
        );
        return $stmt->execute([
            ':id'       => $id,
            ':user_id'  => $userId,
            ':title'    => $data['title'],
            ':amount'   => $data['amount'],
            ':category' => $data['category'],
            ':date'     => $data['date'],
            ':notes'    => $data['notes'] ?? null,
        ]);
    }

    /**
     * Delete an expense
     */
    public function delete(int $id, int $userId): bool
    {
        $stmt = $this->db->prepare(
            "DELETE FROM expenses WHERE id = :id AND user_id = :user_id"
        );
        return $stmt->execute([':id' => $id, ':user_id' => $userId]);
    }

    /**
     * Get total expenses for a user
     */
    public function getTotalExpenses(int $userId): float
    {
        $stmt = $this->db->prepare(
            "SELECT COALESCE(SUM(amount), 0) FROM expenses WHERE user_id = :user_id"
        );
        $stmt->execute([':user_id' => $userId]);
        return (float) $stmt->fetchColumn();
    }

    /**
     * Get monthly expenses for a user (current month by default)
     */
    public function getMonthlyExpenses(int $userId, ?int $year = null, ?int $month = null): float
    {
        $year  = $year  ?? (int) date('Y');
        $month = $month ?? (int) date('m');

        $stmt = $this->db->prepare(
            "SELECT COALESCE(SUM(amount), 0) FROM expenses
             WHERE user_id = :user_id AND YEAR(date) = :year AND MONTH(date) = :month"
        );
        $stmt->execute([':user_id' => $userId, ':year' => $year, ':month' => $month]);
        return (float) $stmt->fetchColumn();
    }

    /**
     * Get transaction count for a user
     */
    public function getTransactionCount(int $userId): int
    {
        $stmt = $this->db->prepare(
            "SELECT COUNT(*) FROM expenses WHERE user_id = :user_id"
        );
        $stmt->execute([':user_id' => $userId]);
        return (int) $stmt->fetchColumn();
    }

    /**
     * Get monthly summary for charts (last 12 months)
     */
    public function getMonthlySummary(int $userId): array
    {
        $stmt = $this->db->prepare(
            "SELECT DATE_FORMAT(date, '%Y-%m') AS month,
                    SUM(amount) AS total
             FROM expenses
             WHERE user_id = :user_id
               AND date >= DATE_SUB(CURDATE(), INTERVAL 12 MONTH)
             GROUP BY DATE_FORMAT(date, '%Y-%m')
             ORDER BY month ASC"
        );
        $stmt->execute([':user_id' => $userId]);
        return $stmt->fetchAll();
    }

    /**
     * Get category breakdown for charts
     */
    public function getCategorySummary(int $userId): array
    {
        $stmt = $this->db->prepare(
            "SELECT category, SUM(amount) AS total, COUNT(*) AS count
             FROM expenses
             WHERE user_id = :user_id
             GROUP BY category
             ORDER BY total DESC"
        );
        $stmt->execute([':user_id' => $userId]);
        return $stmt->fetchAll();
    }

    /**
     * Get top expenses
     */
    public function getTopExpenses(int $userId, int $limit = 5): array
    {
        $stmt = $this->db->prepare(
            "SELECT title, amount, category, date
             FROM expenses
             WHERE user_id = :user_id
             ORDER BY amount DESC
             LIMIT :lim"
        );
        $stmt->bindValue(':user_id', $userId, PDO::PARAM_INT);
        $stmt->bindValue(':lim', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    /**
     * Get all distinct categories from the categories table
     */
    public function getCategories(): array
    {
        $stmt = $this->db->query("SELECT name, color FROM categories ORDER BY name ASC");
        return $stmt->fetchAll();
    }
}
