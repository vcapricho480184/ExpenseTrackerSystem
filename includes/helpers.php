<?php
/**
 * General helper functions
 */

/**
 * Sanitize user input
 */
function sanitize(?string $input): string
{
    return htmlspecialchars(trim($input ?? ''), ENT_QUOTES, 'UTF-8');
}

/**
 * Format amount as Philippine Peso
 */
function formatCurrency(float $amount): string
{
    return '₱' . number_format($amount, 2);
}

/**
 * Format date for display
 */
function formatDate(string $date): string
{
    return date('M d, Y', strtotime($date));
}

/**
 * Get category color by name
 */
function getCategoryColor(string $category): string
{
    $colors = [
        'Food'          => '#FF6B6B',
        'Transport'     => '#4ECDC4',
        'Shopping'      => '#45B7D1',
        'Bills'         => '#96CEB4',
        'Entertainment' => '#FFEAA7',
        'Health'        => '#DDA0DD',
        'Education'     => '#98D8C8',
        'Other'         => '#B8B8B8',
    ];
    return $colors[$category] ?? '#B8B8B8';
}

/**
 * Redirect to a URL
 */
function redirect(string $url): void
{
    header("Location: $url");
    exit;
}

/**
 * Set a flash message in session
 */
function setFlash(string $type, string $message): void
{
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

/**
 * Get and clear flash message
 */
function getFlash(): ?array
{
    $flash = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $flash;
}

/**
 * Check if user is logged in
 */
function isLoggedIn(): bool
{
    return isset($_SESSION['user_id']);
}

/**
 * Require authentication — redirect to login if not logged in
 */
function requireAuth(): void
{
    if (!isLoggedIn()) {
        redirect('index.php?action=login');
    }
}

/**
 * Get current user ID
 */
function currentUserId(): int
{
    return (int) ($_SESSION['user_id'] ?? 0);
}

/**
 * Get current user name
 */
function currentUserName(): string
{
    return $_SESSION['user_name'] ?? '';
}
