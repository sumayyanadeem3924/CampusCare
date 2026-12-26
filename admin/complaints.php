<?php
require_once __DIR__ . "/../config/auth.php";

requireRole("admin");

$filter = $_GET["filter"] ?? "";

if (in_array($filter, ["Pending", "In Progress", "Resolved"], true)) {

    $stmt = $conn->prepare(
        "SELECT
            c.id,
            c.category,
            c.location,
            c.description,
            c.status,
            c.created_at,
            u.name,
            u.email
         FROM complaints c
         JOIN users u ON c.user_id=u.id
         WHERE c.status=?
         ORDER BY c.created_at DESC"
    );

    $stmt->bind_param("s", $filter);
    $stmt->execute();

    $complaints = $stmt->get_result();

} else {

    $complaints = $conn->query(
        "SELECT
            c.id,
            c.category,
            c.location,
            c.description,
            c.status,
            c.created_at,
            u.name,
            u.email
         FROM complaints c
         JOIN users u ON c.user_id=u.id
         ORDER BY c.created_at DESC"
    );
}

$pageTitle = "All complaints";

include __DIR__ . "/../config/header.php";
?>

<div class="welcome-row">

    <div>
        <span class="pill-label">COMPLAINT MANAGEMENT</span>

        <h1>All complaints</h1>

        <p class="muted">
            Review student reports and update their progress.
        </p>
    </div>

</div>

<?php if (isset($_GET["updated"])): ?>

    <div class="alert success">
        Complaint status updated successfully.
    </div>

<?php endif; ?>

<div class="filter-row">

    <a
        class="filter-chip <?= $filter === '' ? 'selected' : '' ?>"
        href="complaints.php"
    >
        All requests
    </a>

    <a
        class="filter-chip <?= $filter === 'Pending' ? 'selected' : '' ?>"
        href="complaints.php?filter=Pending"
    >
        Pending
    </a>

    <a
        class="filter-chip <?= $filter === 'In Progress' ? 'selected' : '' ?>"
        href="complaints.php?filter=In%20Progress"
    >
        In progress
    </a>

    <a
        class="filter-chip <?= $filter === 'Resolved' ? 'selected' : '' ?>"
        href="complaints.php?filter=Resolved"
    >
        Resolved
    </a>

</div>

<div class="panel table-panel">

    <div class="panel-heading">

        <div>
            <h3>Student requests</h3>

            <p class="muted">
                Change a status using the action control in each row.
            </p>
        </div>

        <span class="soft-tag">
            <?= $complaints->num_rows ?> RESULTS
        </span>

    </div>

    <div class="table-wrap">

        <table>

            <thead>
                <tr>
                    <th>Student</th>
                    <th>Complaint</th>
                    <th>Location</th>
                    <th>Submitted</th>
                    <th>Status</th>
                    <th>Update status</th>
                </tr>
            </thead>

            <tbody>

                <?php if ($complaints->num_rows): ?>

                    <?php while ($row = $complaints->fetch_assoc()): ?>

                        <tr>

                            <td>

                                <strong>
                                    <?= htmlspecialchars($row["name"]) ?>
                                </strong>

                                <small class="table-sub">
                                    <?= htmlspecialchars($row["email"]) ?>
                                </small>

                            </td>

                            <td>

                                <strong>
                                    <?= htmlspecialchars($row["category"]) ?>
                                </strong>

                                <small class="table-sub">
                                    <?= htmlspecialchars($row["description"]) ?>
                                </small>

                            </td>

                            <td>
                                <?= htmlspecialchars($row["location"]) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars(date("d M Y", strtotime($row["created_at"]))) ?>
                            </td>

                            <td>

                                <span class="status <?= strtolower(str_replace(" ", "-", $row["status"])) ?>">
                                    <?= htmlspecialchars($row["status"]) ?>
                                </span>

                            </td>

                            <td>

                                <form
                                    class="inline-update"
                                    method="POST"
                                    action="update_status.php"
                                >

                                    <input
                                        type="hidden"
                                        name="complaint_id"
                                        value="<?= (int)$row["id"] ?>"
                                    >

                                    <select name="status" aria-label="New status">

                                        <option <?= $row["status"] === "Pending" ? "selected" : "" ?>>
                                            Pending
                                        </option>

                                        <option <?= $row["status"] === "In Progress" ? "selected" : "" ?>>
                                            In Progress
                                        </option>

                                        <option <?= $row["status"] === "Resolved" ? "selected" : "" ?>>
                                            Resolved
                                        </option>

                                    </select>

                                    <button class="btn btn-small" type="submit">
                                        Save
                                    </button>

                                </form>

                            </td>

                        </tr>

                    <?php endwhile; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="6" class="empty-state">
                            No complaints found for this filter.
                        </td>
                    </tr>

                <?php endif; ?>

            </tbody>

        </table>

    </div>

</div>

<?php include __DIR__ . "/../config/footer.php"; ?>