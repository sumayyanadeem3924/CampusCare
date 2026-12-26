<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . "/db.php";

function requireLogin(): void {
    if (empty($_SESSION["user_id"])) {
        header("Location: /CampusComplaintSystem/login.php");
        exit;
    }
}

function requireRole(string $role): void {
    requireLogin();

    if (($_SESSION["role"] ?? "") !== $role) {
        http_response_code(403);
        exit("Access denied.");
    }
}