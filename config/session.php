<?php
// ==================== SESSION HELPER ====================
session_start();

/**
 * Require the user to be logged in.
 * Redirects to login page if not authenticated.
 */
function requireLogin()
{
    if (empty($_SESSION['user_id'])) {
        header('Location: /todo-app/auth/login.php');
        exit();
    }
}

/**
 * Redirect to app if already logged in.
 */
function redirectIfLoggedIn()
{
    if (!empty($_SESSION['user_id'])) {
        header('Location: /todo-app/index.php');
        exit();
    }
}

/**
 * Get current logged-in user id.
 */
function currentUserId()
{
    return $_SESSION['user_id'] ?? null;
}

/**
 * Get current logged-in user data.
 */
function currentUser()
{
    $name = $_SESSION['user_name'] ?? 'User';
    return [
        'id' => $_SESSION['user_id'] ?? null,
        'name' => $name,
        'email' => $_SESSION['user_email'] ?? '',
        'initials' => strtoupper(substr($name, 0, 1)),
        'color' => $_SESSION['user_color'] ?? '#6366f1',
    ];
}
