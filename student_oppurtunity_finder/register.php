<?php
require_once __DIR__ . '/config/database.php';

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
$fullname = trim($_POST["fullname"] ?? "");
$email = trim($_POST["email"] ?? "");
$password = $_POST["password"] ?? "";
$confirm_password = $_POST["confirm_password"] ?? "";

if (empty($fullname) || empty($email) || empty($password)) {
$message = "Please fill in all required fields.";
} elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
$message = "Please enter a valid email address.";
} elseif ($password !== $confirm_password) {
$message = "Passwords do not match.";
} elseif (strlen($password) < 8) {
$message = "Password must be at least 8 characters.";
} else {
try {
$check = $pdo->prepare(
"SELECT id FROM users WHERE email = ?"
);
$check->execute([$email]);

if ($check->fetch()) {
$message = "This email is already registered.";
} else {
$hashedPassword = password_hash(
$password,
PASSWORD_DEFAULT
);

$insert = $pdo->prepare(
"INSERT INTO users (fullname, email, password)
VALUES (?, ?, ?)"
);
$insert->execute([
$fullname,
$email,
$hashedPassword
]);

$message = "Registration successful! You can now log in.";
}
} catch (PDOException $e) {
$message = "Registration failed. Please try again.";
}
}
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Student Registration</title>
<style>
body {
font-family: Arial, sans-serif;
background: #f4f0ff;
margin: 0;
padding: 30px 15px;
}
.container {
max-width: 420px;
margin: 30px auto;
background: white;
padding: 28px;
border-radius: 14px;
box-shadow: 0 4px 18px #00000012;
}
h1 { color: #6c3bd1; text-align: center; }
label { display: block; margin-top: 15px; }
input {
box-sizing: border-box;
width: 100%;
padding: 12px;
margin-top: 7px;
border: 1px solid #ccc;
border-radius: 7px;
}
button {
width: 100%;
padding: 12px;
margin-top: 22px;
background: #6c3bd1;
color: white;
border: none;
border-radius: 7px;
cursor: pointer;
}
.message {
padding: 10px;
background: #f0eaff;
border-radius: 7px;
}
a { color: #6c3bd1; }
</style>
</head>
<body>
<div class="container">
<h1>Create Account</h1>

<?php if ($message !== ""): ?>
<p class="message"><?= htmlspecialchars($message) ?></p>
<?php endif; ?>

<form action="register.php" method="POST">
<label for="fullname">Full Name</label>
<input type="text" id="fullname" name="fullname"
required maxlength="100">

<label for="email">Email</label>
<input type="email" id="email" name="email"
required maxlength="150">

<label for="password">Password</label>
<input type="password" id="password" name="password"
required minlength="8">

<label for="confirm_password">Confirm Password</label>
<input type="password" id="confirm_password"
name="confirm_password" required minlength="8">

<button type="submit">Register</button>
</form>

<p>Already have an account? <a href="login.php">Login here</a></p>
<p><a href="index.php">Back to Home</a></p>
</div>
</body>
</html>