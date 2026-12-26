<?php
require_once __DIR__ . "/../config/auth.php";

requireRole("student");

$userId = (int)$_SESSION["user_id"];

$stmt = $conn->prepare(
    "SELECT id,category,location,description,status,created_at
     FROM complaints
     WHERE user_id=?
     ORDER BY created_at DESC"
);

$stmt->bind_param("i", $userId);
$stmt->execute();

$complaints = $stmt->get_result();

$pageTitle = "My complaints";

include __DIR__ . "/../config/header.php";
?>

<div class="welcome-row">

    <div>
        <span class="pill-label">REQUEST HISTORY</span>

        <h1>My complaints</h1>

        <p class="muted">
            Keep an eye on every issue you've reported.
        </p>
    </div>

    <a class="btn btn-primary" href="submit_complaint.php">
        ＋ New complaint
    </a>

</div>

<?php if (isset($_GET["submitted"])): ?>

    <div class="alert success">
        Your complaint has been submitted successfully.
    </div>

<?php endif; ?>

<div class="panel table-panel">

    <div class="panel-heading">

        <div>
            <h3>All submitted complaints</h3>
            <p class="muted">Your complaints, newest first</p>
        </div>

        <span class="soft-tag">
            <?= $complaints->num_rows ?> REQUESTS
        </span>

    </div>

    <div class="table-wrap">

        <table>

            <thead>
                <tr>
                    <th>ID</th>
                    <th>Category</th>
                    <th>Location</th>
                    <th>Description</th>
                    <th>Submitted</th>
                    <th>Status</th>
                </tr>
            </thead>

            <tbody>

                <?php if ($complaints->num_rows): ?>

                    <?php while ($row = $complaints->fetch_assoc()): ?>

                        <tr>

                            <td>#<?= (int)$row["id"] ?></td>

                            <td>
                                <strong><?= htmlspecialchars($row["category"]) ?></strong>
                            </td>

                            <td>
                                <?= htmlspecialchars($row["location"]) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($row["description"]) ?>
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
                        <td colspan="6" class="empty-state">
                            You haven't submitted any complaints yet.
                        </td>
                    </tr>

                <?php endif; ?>

            </tbody>

        </table>

    </div>

</div>

<?php include __DIR__ . "/../config/footer.php"; ?>