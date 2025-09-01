<?php
session_start();

// Hard-coded admin credentials
$adminUser = "admin";
$adminPass = "123456"; // you can change this

$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? "";
    $password = $_POST['password'] ?? "";

    if ($username === $adminUser && $password === $adminPass) {
        $_SESSION['admin_logged_in'] = true;
        header("Location: index.php");
        exit;
    } else {
        $error = "Invalid username or password!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Login - Elvora</title>
<style>
body { font-family: "Segoe UI", sans-serif; background: #f4f4f4; display:flex; justify-content:center; align-items:center; height:100vh; margin:0; }
.login-box { background:#fff; padding:40px; border-radius:10px; box-shadow:0 4px 20px rgba(0,0,0,0.2); width:350px; text-align:center; }
.login-box h2 { margin-bottom:30px; }
.login-box input { width:100%; padding:12px; margin:10px 0; border-radius:5px; border:1px solid #ccc; }
.login-box button { width:100%; padding:12px; background:#28a745; color:#fff; border:none; border-radius:5px; cursor:pointer; font-size:16px; }
.login-box button:hover { background:#218838; }
.error { color:red; margin-bottom:10px; }
</style>
</head>
<body>
<div class="login-box">
    <h2>Admin Login</h2>
    <?php if($error): ?>
        <div class="error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>
    <form method="post">
        <input type="text" name="username" placeholder="Username" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit">Login</button>
    </form>
</div>
</body>
</html>
