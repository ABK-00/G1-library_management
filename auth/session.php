<?php
declare(strict_types=1);
if (session_status() === PHP_SESSION_NONE) { session_start(); }

function require_role(string $role): void {
    if (($_SESSION['role'] ?? null) !== $role) {
        header('Location: /G1-library_management/login.php');
        exit;
    }
}
