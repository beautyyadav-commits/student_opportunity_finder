<?php
session_start();

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

require_once __DIR__ . '/config/database.php';

$stmt = $pdo->prepare(
    "SELECT id, opportunity_title, opportunity_link, saved_at
     FROM saved_opportunities
     WHERE user_id = ?
     ORDER BY saved_at DESC"
);
$stmt->execute([$_SESSION["user_id"]]);
$opportunities = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Saved Opportunities</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f0ff;
            margin: 0;
            color: #29213b;
        }
        nav {
            background: #6c3bd1;
            padding: 18px;
        }
        nav a {
            color: white;
            text-decoration: none;
            margin-right: 18px;
        }
        .container {
            max-width: 850px;
            margin: 30px auto;
            padding: 20px;
        }
        .card {
            background: white;
            padding: 20px;
            border-radius: 12px;
            margin-bottom: 15px;
            box-shadow: 0 4px 18px #0000000d;
        }
        h1, h2 { color: #6c3bd1; }
        .button {
            display: inline-block;
            background: #6c3bd1;
            color: white;
            padding: 10px 14px;
            border-radius: 7px;
            text-decoration: none;
        }
    </style>
</head>
<body>
<nav>
    <a href="dashboard.php">Dashboard</a>
    <a href="opportunities.php">Opportunities</a>
    <a href="logout.php">Logout</a>
</nav>

<div class="container">
    <h1>My Saved Opportunities</h1>

    <?php if (count($opportunities) === 0): ?>
        <div class="card">
            <p>You haven't saved any opportunities yet.</p>
            <a class="button" href="opportunities.php">Explore Opportunities</a>
        </div>
    <?php else: ?>
        <?php foreach ($opportunities as $opportunity): ?>
            <div class="card">
                <h2><?= htmlspecialchars($opportunity["opportunity_title"]) ?></h2>
                <p>Saved on: <?= htmlspecialchars($opportunity["saved_at"]) ?></p>
                <a class="button"
                   href="<?= htmlspecialchars($opportunity["opportunity_link"], ENT_QUOTES, 'UTF-8') ?>"
                   target="_blank" rel="noopener noreferrer">Visit Opportunity</a>
                   <form action="remove_opportunity.php" method="POST">
<input
type="hidden"
name="id"
value="<?= (int) $opportunity['id'] ?>"
>
<button type="submit" class="button">
Remove
</button>
</form>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>
</body>
</html>
