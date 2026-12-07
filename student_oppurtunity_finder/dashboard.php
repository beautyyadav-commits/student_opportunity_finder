<?php
session_start();

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

$name = htmlspecialchars($_SESSION["user_name"] ?? "Student");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Dashboard</title>
    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f4f0ff;
            color: #29213b;
        }
        nav {
            background: #6c3bd1;
            padding: 18px;
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
        }
        nav a {
            color: white;
            text-decoration: none;
            margin-right: 15px;
        }
        .container {
            max-width: 900px;
            margin: 35px auto;
            padding: 20px;
        }
        .welcome, .card {
            background: white;
            padding: 25px;
            border-radius: 14px;
            margin-bottom: 20px;
            box-shadow: 0 4px 18px #0000000d;
        }
        h1, h2 { color: #6c3bd1; }
        .button {
            display: inline-block;
            background: #6c3bd1;
            color: white;
            padding: 12px 18px;
            border-radius: 7px;
            text-decoration: none;
            margin: 5px 5px 5px 0;
        }
    </style>
</head>
<body>
<nav>
    <div>
        <a href="index.php">Home</a>
        <a href="opportunities.php">Opportunities</a>
        <a href="saved_opportunities.php">Saved Opportunities</a>
    </div>
    <a href="logout.php">Logout</a>
</nav>

<div class="container">
    <div class="welcome">
        <h1>Welcome, <?= $name ?>!</h1>
        <p>This is your Student Opportunity Finder dashboard.</p>
        <p>Explore opportunities and find options that match your interests.</p>
        <a class="button" href="opportunities.php">Explore Opportunities</a>
    </div>

    <div class="card">
<h2>Your Account</h2>
<p>You are logged in successfully.</p>
<a class="button" href="saved_opportunities.php">
View Saved Opportunities
</a>
</div>
</div>
</body>
</html>
