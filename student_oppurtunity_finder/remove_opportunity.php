<?php
session_start();

if (!isset($_SESSION["user_id"])) {
header("Location: login.php");
exit;
}

require_once __DIR__ . '/config/database.php';

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
header("Location: saved_opportunities.php");
exit;
}

$id = filter_input(INPUT_POST, "id", FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
header("Location: saved_opportunities.php");
exit;
}

$stmt = $pdo->prepare(
"DELETE FROM saved_opportunities
WHERE id = ? AND user_id = ?"
);

$stmt->execute([$id, $_SESSION["user_id"]]);

header("Location: saved_opportunities.php");
exit;
?>