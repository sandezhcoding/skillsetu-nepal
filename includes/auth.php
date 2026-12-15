<?php
require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/functions.php';
require_once __DIR__ . '/csrf.php';

function is_logged_in(): bool {
    return !empty($_SESSION['user_id']) && !empty($_SESSION['user_role']);
}

function current_user_id(): ?int {
    return isset($_SESSION['user_id']) ? (int)$_SESSION['user_id'] : null;
}

function current_user_role(): ?string {
    return $_SESSION['user_role'] ?? null;
}

function current_user_name(): string {
    return $_SESSION['user_name'] ?? 'User';
}

function require_login(): void {
    if (!is_logged_in()) {
        set_flash('warning', 'Please sign in to access your SkillSetu Nepal workspace.');
        redirect('login.php');
    }
}

function require_role(string $role): void {
    require_login();
    if (current_user_role() !== $role) {
        set_flash('danger', 'Access denied: Role-Based Access Control restricts this page to ' . ucfirst($role) . ' accounts.');
        $dash = match (current_user_role()) {
            'student'  => 'student/dashboard.php',
            'employer' => 'employer/dashboard.php',
            'admin'    => 'admin/dashboard.php',
            default    => 'index.php',
        };
        redirect($dash);
    }
}
