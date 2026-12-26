<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$role = $_SESSION["role"] ?? "";
$name = $_SESSION["name"] ?? "User";
$current = basename($_SERVER["PHP_SELF"]);
$base = "/CampusComplaintSystem";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?= htmlspecialchars($pageTitle ?? "CampusCare") ?> | CampusCare</title>

    <link rel="stylesheet" href="<?= $base ?>/assets/style.css">
</head>

<body>

<div class="app-shell">

    <aside class="sidebar">

        <a class="brand" href="<?= $base ?>/index.php">
            <span class="brand-mark">✿</span>

            <span>
                <strong>CampusCare</strong>
                <small>Complaint portal</small>
            </span>
        </a>

        <div class="sidebar-label">WORKSPACE</div>

        <nav class="side-nav">

            <?php if ($role === "admin"): ?>

                <a class="<?= $current === 'dashboard.php' ? 'active' : '' ?>"
                   href="<?= $base ?>/admin/dashboard.php">
                    <span class="nav-icon">▦</span>
                    Dashboard
                </a>

                <a class="<?= $current === 'complaints.php' || $current === 'update_status.php' ? 'active' : '' ?>"
                   href="<?= $base ?>/admin/complaints.php">
                    <span class="nav-icon">▤</span>
                    All complaints
                </a>

            <?php elseif ($role === "student"): ?>

                <a class="<?= $current === 'dashboard.php' ? 'active' : '' ?>"
                   href="<?= $base ?>/student/dashboard.php">
                    <span class="nav-icon">▦</span>
                    Dashboard
                </a>

                <a class="<?= $current === 'submit_complaint.php' ? 'active' : '' ?>"
                   href="<?= $base ?>/student/submit_complaint.php">
                    <span class="nav-icon">＋</span>
                    New complaint
                </a>

                <a class="<?= $current === 'my_complaints.php' ? 'active' : '' ?>"
                   href="<?= $base ?>/student/my_complaints.php">
                    <span class="nav-icon">▤</span>
                    My complaints
                </a>

            <?php else: ?>

                <a href="<?= $base ?>/login.php">
                    <span class="nav-icon">↪</span>
                    Login
                </a>

                <a href="<?= $base ?>/register.php">
                    <span class="nav-icon">＋</span>
                    Create account
                </a>

            <?php endif; ?>

        </nav>

        <div class="sidebar-bottom">

            <div class="help-card">
                <span class="help-spark">✦</span>
                <strong>Need a hand?</strong>
                <p>Submit a complaint and our campus team will take it from there.</p>
            </div>

            <?php if ($role): ?>

                <a class="logout-link" href="<?= $base ?>/logout.php">
                    <span class="nav-icon">⇥</span>
                    Log out
                </a>

            <?php endif; ?>

        </div>

    </aside>

    <main class="main-area">

        <header class="topbar">

            <div>
                <div class="eyebrow">CAMPUS SERVICE DESK</div>
                <div class="topbar-title">
                    <?= htmlspecialchars($pageTitle ?? "Dashboard") ?>
                </div>
            </div>

            <div class="profile-chip">

                <span class="avatar">
                    <?= strtoupper(substr($name, 0, 1)) ?>
                </span>

                <span>
                    <strong><?= htmlspecialchars($name) ?></strong>
                    <small><?= htmlspecialchars(ucfirst($role ?: "Guest")) ?></small>
                </span>

            </div>

        </header>

        <section class="page-content">