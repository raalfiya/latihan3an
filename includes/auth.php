<?php
if (session_status() !== PHP_SESSION_ACTIVE) session_start();

function requireLogin(): void {
    if (empty($_SESSION['staff'])) {
        header('Location: index.php?page=login');
        exit;
    }
}
function currentStaff(): array {
    return $_SESSION['staff'] ?? [];
}
