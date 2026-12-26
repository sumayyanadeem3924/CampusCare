<?php
require_once __DIR__ . "/../config/auth.php";

requireRole("admin");

$stats = $conn->query(
    "SELECT
        COUNT(*) total,
        SUM(status='Pending') pending,
        SUM(status='In Progress') progress,
        SUM(status='Resolved') resolved
     FROM complaints"
)->fetch_assoc();

$recent = $conn->query(
    "SELECT
        c.id,
        c.category,
        c.location,
        c.status,
        c.created_at,
        u.name
     FROM complaints c
     JOIN users u ON c.user_id=u.id
     ORDER BY c.created_at DESC
     LIMIT 6"
);

$pageTitle = "Dashboard";

include __DIR__ . "/../config/header.php";
?>

<div class="welcome-row">

    <div>
        <span class="pill-label">ADMIN WORKSPACE</span>

        <h1>
            Campus overview <span class="wave">✦</span>
        </h1>

        <p class="muted">
            Here's the latest activity across campus complaints.
        </p>
    </div>

    <a class="btn btn-primary" href="complaints.php">
        Manage complaints <span>→</span>
    </a>

</div>

<div class="stats-grid">

    <div class="stat-card stat-total">

        <div class="stat-top">
            <span>Total complaints</span>
            <span class="stat-icon">▤</span>
        </div>

        <strong><?= (int)($stats["total"] ?? 0) ?></strong>

        <small>All requests received</small>
        <div class="stat-accent"></div>

    </div>

    <div class="stat-card stat-pending">

        <div class="stat-top">
            <span>Pending</span>
            <span class="stat-icon">◷</span>
        </div>

        <strong><?= (int)($stats["pending"] ?? 0) ?></strong>

        <small>Need to be reviewed</small>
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
                <h3>Complaint status</h3>
                <p class="muted">
                    Distribution of all submitted requests
                </p>
            </div>

            <span class="soft-tag">OVERVIEW</span>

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
            Review new complaints regularly to keep campus services running smoothly.
        </div>

    </div>

    <div class="panel quick-panel">

        <div class="panel-heading">

            <div>
                <h3>Admin shortcuts</h3>
                <p class="muted">Manage campus requests</p>
            </div>

        </div>

        <a class="quick-action" href="complaints.php">

            <span class="quick-icon pink-icon">▤</span>

            <span>
                <strong>View all complaints</strong>
                <small>Review student requests</small>
            </span>

            <b>→</b>

        </a>

        <a class="quick-action" href="complaints.php?filter=Pending">

            <span class="quick-icon yellow-icon">◷</span>

            <span>
                <strong>Review pending</strong>
                <small>See requests awaiting action</small>
            </span>

            <b>→</b>

        </a>

    </div>

</div>

<div class="panel table-panel">

    <div class="panel-heading">

        <div>
            <h3>Latest submissions</h3>
            <p class="muted">Recently reported campus issues</p>
        </div>

        <a class="text-link" href="complaints.php">
            View all →
        </a>

    </div>

    <div class="table-wrap">

        <table>

            <thead>
                <tr>
                    <th>Student</th>
                    <th>Category</th>
                    <th>Location</th>
                    <th>Date</th>
                    <th>Status</th>
                </tr>
            </thead>

            <tbody>

                <?php if ($recent->num_rows): ?>

                    <?php while ($row = $recent->fetch_assoc()): ?>

                        <tr>

                            <td>
                                <strong><?= htmlspecialchars($row["name"]) ?></strong>
                            </td>

                            <td><?= htmlspecialchars($row["category"]) ?></td>

                            <td><?= htmlspecialchars($row["location"]) ?></td>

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
                        <td colspan="5" class="empty-state">
                            No complaints have been submitted yet.
                        </td>
                    </tr>

                <?php endif; ?>

            </tbody>

        </table>

    </div>

</div>

<?php include __DIR__ . "/../config/footer.php"; ?>