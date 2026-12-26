<?php
require_once __DIR__ . "/../config/auth.php";

requireRole("student");

$error = "";

$categories = [
    "Classroom",
    "Laboratory",
    "Furniture",
    "Electricity",
    "Internet"
];

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $category = $_POST["category"] ?? "";
    $location = trim($_POST["location"] ?? "");
    $description = trim($_POST["description"] ?? "");

    if (
        !in_array($category, $categories, true) ||
        $location === "" ||
        $description === ""
    ) {
        $error = "Please complete all fields and select a valid category.";
    } else {

        $userId = (int)$_SESSION["user_id"];

        $stmt = $conn->prepare(
            "INSERT INTO complaints
            (user_id,category,location,description,status)
            VALUES (?,?,?,?, 'Pending')"
        );

        $stmt->bind_param(
            "isss",
            $userId,
            $category,
            $location,
            $description
        );

        $stmt->execute();

        header("Location: my_complaints.php?submitted=1");
        exit;
    }
}

$pageTitle = "Submit a complaint";

include __DIR__ . "/../config/header.php";
?>

<div class="welcome-row">

    <div>
        <span class="pill-label">LET US KNOW</span>

        <h1>Submit a complaint</h1>

        <p class="muted">
            Share the details and we'll make sure your concern reaches the right team.
        </p>
    </div>

</div>

<div class="panel form-panel">

    <div class="form-intro">

        <span class="large-icon">✦</span>

        <div>
            <h3>Tell us what's happening</h3>

            <p class="muted">
                Please provide accurate details so the issue can be addressed.
            </p>
        </div>

    </div>

    <?php if ($error): ?>

        <div class="alert error">
            <?= htmlspecialchars($error) ?>
        </div>

    <?php endif; ?>

    <form method="POST" class="form-grid">

        <div class="field">

            <label>Complaint category</label>

            <select name="category" required>

                <option value="">Choose a category</option>

                <?php foreach ($categories as $c): ?>

                    <option
                        value="<?= htmlspecialchars($c) ?>"
                        <?= (($_POST["category"] ?? "") === $c) ? "selected" : "" ?>
                    >
                        <?= htmlspecialchars($c) ?>
                    </option>

                <?php endforeach; ?>

            </select>

        </div>

        <div class="field">

            <label>Location</label>

            <input
                name="location"
                placeholder="e.g. Block A, Room 204"
                required
                value="<?= htmlspecialchars($_POST["location"] ?? "") ?>"
            >

        </div>

        <div class="field full-field">

            <label>Description</label>

            <textarea
                name="description"
                placeholder="Describe the issue and any useful details..."
                required
            ><?= htmlspecialchars($_POST["description"] ?? "") ?></textarea>

        </div>

        <div class="form-actions full-field">

            <button class="btn btn-primary" type="submit">
                Submit complaint <span>→</span>
            </button>

            <a class="btn btn-light" href="dashboard.php">
                Cancel
            </a>

        </div>

    </form>

</div>

<?php include __DIR__ . "/../config/footer.php"; ?>