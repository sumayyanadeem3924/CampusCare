<?php
session_start();
require_once __DIR__ . "/config/db.php";

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $name = trim($_POST["name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";

    if (
        $name === "" ||
        !filter_var($email, FILTER_VALIDATE_EMAIL) ||
        strlen($password) < 6
    ) {
        $error = "Enter a valid name and email. Password must be at least 6 characters.";
    } else {

        try {
            $hash = password_hash($password, PASSWORD_DEFAULT);

            $stmt = $conn->prepare(
                "INSERT INTO users (name,email,password,role)
                 VALUES (?,?,?,'student')"
            );

            $stmt->bind_param("sss", $name, $email, $hash);
            $stmt->execute();

            header("Location: login.php?registered=1");
            exit;

        } catch (mysqli_sql_exception $e) {
            $error = "This email is already registered. Please use another email.";
        }
    }
}

$pageTitle = "Create account";
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Create account | CampusCare</title>

    <link rel="stylesheet" href="assets/style.css">
</head>

<body class="auth-page">

<div class="auth-layout">

    <div class="auth-visual">

        <a class="brand auth-brand" href="index.php">
            <span class="brand-mark">✿</span>

            <span>
                <strong>CampusCare</strong>
                <small>Complaint portal</small>
            </span>
        </a>

        <div class="visual-copy">

            <span class="pill-label">YOUR CAMPUS, YOUR VOICE</span>

            <h1>
                A better campus starts with being heard.
            </h1>

            <p>
                Report campus issues, follow their progress,
                and help make your surroundings better.
            </p>

            <div class="visual-orbit">✦</div>

        </div>

        <div class="visual-foot">
            A simple way to make things better.
        </div>

    </div>

    <div class="auth-form-side">

        <div class="auth-card">

            <div class="eyebrow">JOIN THE COMMUNITY</div>

            <h2>Create your account</h2>

            <p class="muted">
                Register as a student to submit and track complaints.
            </p>

            <?php if ($error): ?>
                <div class="alert error">
                    <?= htmlspecialchars($error) ?>
                </div>
            <?php endif; ?>

            <form method="POST" class="form-plain">

                <label>Full name</label>

                <input
                    name="name"
                    type="text"
                    placeholder="Enter your full name"
                    required
                    value="<?= htmlspecialchars($_POST["name"] ?? "") ?>"
                >

                <label>Email address</label>

                <input
                    name="email"
                    type="email"
                    placeholder="you@example.com"
                    required
                    value="<?= htmlspecialchars($_POST["email"] ?? "") ?>"
                >

                <label>Password</label>

                <input
                    name="password"
                    type="password"
                    placeholder="At least 6 characters"
                    required
                    minlength="6"
                >

                <button class="btn btn-primary full-width" type="submit">
                    Create account <span>→</span>
                </button>

            </form>

            <p class="auth-switch">
                Already have an account?
                <a href="login.php">Sign in</a>
            </p>

        </div>

    </div>

</div>

</body>
</html>