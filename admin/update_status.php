<?php
require_once __DIR__ . "/../config/auth.php";

requireRole("admin");

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: complaints.php");
    exit;
}

$id = filter_input(
    INPUT_POST,
    "complaint_id",
    FILTER_VALIDATE_INT
);

$status = $_POST["status"] ?? "";

$allowed = [
    "Pending",
    "In Progress",
    "Resolved"
];

if (!$id || !in_array($status, $allowed, true)) {
    header("Location: complaints.php");
    exit;
}

$stmt = $conn->prepare(
    "UPDATE complaints SET status=? WHERE id=?"
);

$stmt->bind_param("si", $status, $id);
$stmt->execute();

header("Location: complaints.php?updated=1");
exit;