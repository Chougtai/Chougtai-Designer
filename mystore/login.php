<?php
session_start();
// Change this to whatever password you want
$correct_password = "admin123"; 

if (isset($_POST['login'])) {
    if ($_POST['password'] === $correct_password) {
        $_SESSION['logged_in'] = true;
        header("Location: admin.php"); // Redirect to your dashboard
        exit;
    } else {
        $error = "Incorrect Password!";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Admin Login</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body style="display:grid; place-items:center; height:100vh;">
    <form method="POST" class="admin-card" style="width:300px;">
        <h3>Admin Login</h3>
        <?php if(isset($error)) echo "<p style='color:red'>$error</p>"; ?>
        <input type="password" name="password" placeholder="Enter Password" required>
        <button type="submit" name="login" class="btn btn-primary" style="width:100%; margin-top:10px;">Login</button>
    </form>
</body>
</html>