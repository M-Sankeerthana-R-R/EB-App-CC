<?php
session_start();
if(isset($_SESSION['user'])){
    header("Location: dashboard.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Login</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<h2>Login</h2>

<form action="login.php" method="post">
<input type="text" name="username" placeholder="Enter Username" required><br>
<input type="password" name="password" placeholder="Enter Password" required><br>
<button type="submit">Login</button>
</form>

</body>
</html>