<?php
session_start();

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

require_once __DIR__ . '/config/database.php';

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: opportunities.php");
    exit;
}

$title = trim($_POST["opportunity_title"] ?? "");
$link = trim($_POST["opportunity_link"] ?? "");

if ($title === "" || $link === "" || !filter_var($link, FILTER_VALIDATE_URL)) {
    exit("Invalid opportunity details. Please go back and try again.");
}

$stmt = $pdo->prepare(
    "INSERT INTO saved_opportunities (user_id, opportunity_title, opportunity_link)
     VALUES (?, ?, ?)"
);

$stmt->execute([
    $_SESSION["user_id"],
    $title,
    $link
]);

header("Location: saved_opportunities.php");
exit;
?>
