<?php
session_start();
require_once __DIR__ . "/config/db.php";

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";

    $stmt = $conn->prepare(
        "SELECT id,name,email,password,role
         FROM users
         WHERE email=?
         LIMIT 1"
    );

    $stmt->bind_param("s", $email);
    $stmt->execute();

    $user = $stmt->get_result()->fetch_assoc();

    if ($user && password_verify($password, $user["password"])) {

        session_regenerate_id(true);

        $_SESSION["user_id"] = $user["id"];
        $_SESSION["name"] = $user["name"];
        $_SESSION["role"] = $user["role"];

        if ($user["role"] === "admin") {
            header("Location: admin/dashboard.php");
        } else {
            header("Location: student/dashboard.php");
        }

        exit;

    } else {
        $error = "Incorrect email or password. Please try again.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Sign in | CampusCare</title>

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

            <span class="pill-label">CAMPUS SERVICE DESK</span>

            <h1>
                Small actions.<br>
                Better campus days.
            </h1>

            <p>
                Your space to raise concerns, keep track of updates,
                and make campus life smoother.
            </p>

            <div class="visual-orbit">✦</div>

        </div>

        <div class="visual-foot">
            Here to make your voice count.
        </div>

    </div>

    <div class="auth-form-side">

        <div class="auth-card">

            <div class="eyebrow">WELCOME BACK</div>

            <h2>Sign in to CampusCare</h2>

            <p class="muted">
                Enter your details to continue to your workspace.
            </p>

            <?php if (isset($_GET["registered"])): ?>

                <div class="alert success">
                    Registration successful. You can now sign in.
                </div>

            <?php endif; ?>

            <?php if ($error): ?>

                <div class="alert error">
                    <?= htmlspecialchars($error) ?>
                </div>

            <?php endif; ?>

            <form method="POST" class="form-plain">

                <label>Email address</label>

                <input
                    type="email"
                    name="email"
                    placeholder="you@example.com"
                    required
                    value="<?= htmlspecialchars($_POST["email"] ?? "") ?>"
                >

                <label>Password</label>

                <input
                    type="password"
                    name="password"
                    placeholder="Enter your password"
                    required
                >

                <button class="btn btn-primary full-width" type="submit">
                    Sign in <span>→</span>
                </button>

            </form>

            <p class="auth-switch">
                New to CampusCare?
                <a href="register.php">Create an account</a>
            </p>

        </div>

    </div>

</div>

</body>
</html>