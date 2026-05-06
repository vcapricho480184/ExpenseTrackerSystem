<?php
/**
 * Front Controller / Router
 * 
 * All requests are routed through this file.
 */

session_start();

// Load core files
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/csrf.php';
require_once __DIR__ . '/includes/helpers.php';
require_once __DIR__ . '/controllers/AuthController.php';
require_once __DIR__ . '/controllers/ExpenseController.php';

// Get database connection
$db = getConnection();

// Initialize controllers
$authController    = new AuthController($db);
$expenseController = new ExpenseController($db);

// Get action from query string
$action = $_GET['action'] ?? 'dashboard';
$method = $_SERVER['REQUEST_METHOD'];

// Route the request
switch ($action) {
    // ── Auth Routes ────────────────────────────────
    case 'login':
        if ($method === 'POST') {
            $authController->login();
        } else {
            $authController->loginForm();
        }
        break;

    case 'register':
        if ($method === 'POST') {
            $authController->register();
        } else {
            $authController->registerForm();
        }
        break;

    case 'logout':
        $authController->logout();
        break;

    // ── Expense Routes ─────────────────────────────
    case 'dashboard':
        $expenseController->index();
        break;

    case 'store':
        if ($method === 'POST') {
            $expenseController->store();
        } else {
            redirect('index.php?action=dashboard');
        }
        break;

    case 'update':
        if ($method === 'POST') {
            $expenseController->update();
        } else {
            redirect('index.php?action=dashboard');
        }
        break;

    case 'delete':
        if ($method === 'POST') {
            $expenseController->delete();
        } else {
            redirect('index.php?action=dashboard');
        }
        break;

    case 'get_expense':
        $expenseController->getExpense();
        break;

    case 'analytics':
        $expenseController->analytics();
        break;

    // ── Default ────────────────────────────────────
    default:
        if (isLoggedIn()) {
            redirect('index.php?action=dashboard');
        } else {
            redirect('index.php?action=login');
        }
        break;
}
