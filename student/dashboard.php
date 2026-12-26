<?php
require_once __DIR__ . "/../config/auth.php";

requireRole("student");

$userId = (int)$_SESSION["user_id"];

$stmt = $conn->prepare(
    "SELECT
        COUNT(*) total,
        SUM(status='Pending') pending,
        SUM(status='In Progress') progress,
        SUM(status='Resolved') resolved
     FROM complaints
     WHERE user_id=?"
);

$stmt->bind_param("i", $userId);
$stmt->execute();

$stats = $stmt->get_result()->fetch_assoc();

$stmt = $conn->prepare(
    "SELECT category,description,status,created_at
     FROM complaints
     WHERE user_id=?
     ORDER BY created_at DESC
     LIMIT 5"
);

$stmt->bind_param("i", $userId);
$stmt->execute();

$recent = $stmt->get_result();

$pageTitle = "Dashboard";

include __DIR__ . "/../config/header.php";
?>

<div class="welcome-row">

    <div>
        <span class="pill-label">YOUR STUDENT SPACE</span>

        <h1>
            Good to see you, <?= htmlspecialchars($_SESSION["name"]) ?>
            <span class="wave">✦</span>
        </h1>

        <p class="muted">
            Here's what's happening with your campus requests.
        </p>
    </div>

    <a class="btn btn-primary" href="submit_complaint.php">
        ＋ New complaint
    </a>

</div>

<div class="stats-grid">

    <div class="stat-card stat-total">
        <div class="stat-top">
            <span>Total complaints</span>
            <span class="stat-icon">▤</span>
        </div>

        <strong><?= (int)($stats["total"] ?? 0) ?></strong>

        <small>All your submitted requests</small>
        <div class="stat-accent"></div>
    </div>

    <div class="stat-card stat-pending">
        <div class="stat-top">
            <span>Pending</span>
            <span class="stat-icon">◷</span>
        </div>

        <strong><?= (int)($stats["pending"] ?? 0) ?></strong>

        <small>Waiting for review</small>
        <div class="stat-accent"></div>
    </div>

    <div class="stat-card stat-progress">
        <div class="stat-top">
            <span>In progress</span>
            <span class="stat-icon">↗</span>
        </div>

        <strong><?= (int)($stats["progress"] ?? 0) ?></strong>

        <small>Currently being handled</small>
        <div class="stat-accent"></div>
    </div>

    <div class="stat-card stat-resolved">
        <div class="stat-top">
            <span>Resolved</span>
            <span class="stat-icon">✓</span>
        </div>

        <strong><?= (int)($stats["resolved"] ?? 0) ?></strong>

        <small>Successfully completed</small>
        <div class="stat-accent"></div>
    </div>

</div>

<div class="dashboard-grid">

    <div class="panel activity-panel">

        <div class="panel-heading">

            <div>
                <h3>Complaint overview</h3>
                <p class="muted">Your request status at a glance</p>
            </div>

            <span class="soft-tag">MY ACTIVITY</span>

        </div>

        <?php $total = max(1, (int)($stats["total"] ?? 0)); ?>

        <div class="progress-list">

            <div class="progress-item">

                <div>
                    <span>Pending</span>
                    <strong><?= (int)($stats["pending"] ?? 0) ?></strong>
                </div>

                <div class="progress-track">
                    <span
                        class="bar-pending"
                        style="width:<?= round(((int)($stats["pending"] ?? 0))/$total*100) ?>%">
                    </span>
                </div>

            </div>

            <div class="progress-item">

                <div>
                    <span>In progress</span>
                    <strong><?= (int)($stats["progress"] ?? 0) ?></strong>
                </div>

                <div class="progress-track">
                    <span
                        class="bar-progress"
                        style="width:<?= round(((int)($stats["progress"] ?? 0))/$total*100) ?>%">
                    </span>
                </div>

            </div>

            <div class="progress-item">

                <div>
                    <span>Resolved</span>
                    <strong><?= (int)($stats["resolved"] ?? 0) ?></strong>
                </div>

                <div class="progress-track">
                    <span
                        class="bar-resolved"
                        style="width:<?= round(((int)($stats["resolved"] ?? 0))/$total*100) ?>%">
                    </span>
                </div>

            </div>

        </div>

        <div class="panel-note">
            <span>✦</span>
            Keep your campus better by reporting issues when you notice them.
        </div>

    </div>

    <div class="panel quick-panel">

        <div class="panel-heading">
            <div>
                <h3>Quick actions</h3>
                <p class="muted">What would you like to do?</p>
            </div>
        </div>

        <a class="quick-action" href="submit_complaint.php">

            <span class="quick-icon pink-icon">＋</span>

            <span>
                <strong>Submit a complaint</strong>
                <small>Tell us about a campus issue</small>
            </span>

            <b>→</b>

        </a>

        <a class="quick-action" href="my_complaints.php">

            <span class="quick-icon yellow-icon">▤</span>

            <span>
                <strong>Track my complaints</strong>
                <small>Check the latest status</small>
            </span>

            <b>→</b>

        </a>

    </div>

</div>

<div class="panel table-panel">

    <div class="panel-heading">

        <div>
            <h3>Recent complaints</h3>
            <p class="muted">Your latest submitted requests</p>
        </div>

        <a class="text-link" href="my_complaints.php">
            View all →
        </a>

    </div>

    <div class="table-wrap">

        <table>

            <thead>
                <tr>
                    <th>Category</th>
                    <th>Description</th>
                    <th>Date</th>
                    <th>Status</th>
                </tr>
            </thead>

            <tbody>

                <?php if ($recent->num_rows): ?>

                    <?php while ($row = $recent->fetch_assoc()): ?>

                        <tr>

                            <td>
                                <strong><?= htmlspecialchars($row["category"]) ?></strong>
                            </td>

                            <td>
                                <?= htmlspecialchars(mb_strimwidth($row["description"], 0, 55, "...")) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars(date("d M Y", strtotime($row["created_at"]))) ?>
                            </td>

                            <td>
                                <span class="status <?= strtolower(str_replace(" ", "-", $row["status"])) ?>">
                                    <?= htmlspecialchars($row["status"]) ?>
                                </span>
                            </td>

                        </tr>

                    <?php endwhile; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="4" class="empty-state">
                            No complaints yet. Submit your first complaint to get started.
                        </td>
                    </tr>

                <?php endif; ?>

            </tbody>

        </table>

    </div>

</div>

<?php include __DIR__ . "/../config/footer.php"; ?>