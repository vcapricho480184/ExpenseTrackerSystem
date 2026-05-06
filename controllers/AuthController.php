<?php
/**
 * Auth Controller — handles login, register, logout
 */

require_once __DIR__ . '/../models/User.php';

class AuthController
{
    private User $userModel;

    public function __construct(PDO $db)
    {
        $this->userModel = new User($db);
    }

    /**
     * Show login form
     */
    public function loginForm(): void
    {
        $errors = [];
        require __DIR__ . '/../views/auth/login.php';
    }

    /**
     * Process login
     */
    public function login(): void
    {
        $errors = [];

        if (!validateCsrfToken($_POST['csrf_token'] ?? '')) {
            $errors[] = 'Invalid request. Please try again.';
            require __DIR__ . '/../views/auth/login.php';
            return;
        }

        $email    = sanitize($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        // Validation
        if (empty($email))    $errors[] = 'Email is required.';
        if (empty($password)) $errors[] = 'Password is required.';

        if (empty($errors)) {
            $user = $this->userModel->findByEmail($email);

            if ($user && $this->userModel->verifyPassword($password, $user['password'])) {
                $_SESSION['user_id']   = $user['id'];
                $_SESSION['user_name'] = $user['name'];
                $_SESSION['user_email'] = $user['email'];
                setFlash('success', 'Welcome back, ' . htmlspecialchars($user['name']) . '!');
                redirect('index.php?action=dashboard');
            } else {
                $errors[] = 'Invalid email or password.';
            }
        }

        require __DIR__ . '/../views/auth/login.php';
    }

    /**
     * Show register form
     */
    public function registerForm(): void
    {
        $errors = [];
        require __DIR__ . '/../views/auth/register.php';
    }

    /**
     * Process registration
     */
    public function register(): void
    {
        $errors = [];

        if (!validateCsrfToken($_POST['csrf_token'] ?? '')) {
            $errors[] = 'Invalid request. Please try again.';
            require __DIR__ . '/../views/auth/register.php';
            return;
        }

        $name     = sanitize($_POST['name'] ?? '');
        $email    = sanitize($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $confirm  = $_POST['confirm_password'] ?? '';

        // Validation
        if (empty($name))     $errors[] = 'Name is required.';
        if (empty($email))    $errors[] = 'Email is required.';
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Please enter a valid email address.';
        if (strlen($password) < 6) $errors[] = 'Password must be at least 6 characters.';
        if ($password !== $confirm)  $errors[] = 'Passwords do not match.';

        if (empty($errors) && $this->userModel->emailExists($email)) {
            $errors[] = 'An account with this email already exists.';
        }

        if (empty($errors)) {
            if ($this->userModel->create($name, $email, $password)) {
                setFlash('success', 'Account created successfully! Please log in.');
                redirect('index.php?action=login');
            } else {
                $errors[] = 'Registration failed. Please try again.';
            }
        }

        require __DIR__ . '/../views/auth/register.php';
    }

    /**
     * Logout
     */
    public function logout(): void
    {
        session_destroy();
        session_start();
        setFlash('success', 'You have been logged out.');
        redirect('index.php?action=login');
    }
}
