<?php
ob_start();

// Activate the session
session_start();
include("connection.php");
global $dbh;

// Test if the user already logged in. If yes, send the user back to dashboard
if (isset($_SESSION['user_id']))
    header("Location: index.php");
?>
<html lang="en_AU">
<head>
    <title>Login</title>
    <link rel="stylesheet" href="../styles.css">
</head>
<body class="authentication">
<h1>Please login with your credentials</h1>
<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!empty($_POST['username']) && !empty($_POST['password'])) {
        //Run some SQL query here to find that user
        $stmt = $dbh->prepare("SELECT * FROM `user` WHERE `user_username` = ? AND `user_password` = ?");
        if ($stmt->execute([
                $_POST['username'],
                hash('sha256', $_POST['password'])
            ]) && $stmt->rowCount() > 0) {
            $row = $stmt->fetchObject();
            $_SESSION['user_id'] = $row->id;
            //Successfully logged in, redirect user to dashboard
            header("Location: index.php");
        } else {
            echo "<h3>Either username or password is incorrect!</h3>";
        }
    }
}
?>
<form method="post">
    <label for="username">Username</label>
    <input type="text" id="username" name="username"/>
    <br>
    <label for="password">Password</label>
    <input type="password" id="password" name="password"/>
    <br>
    <br>
    <input type="submit" value="Login"/>
</form>

<p>
    <a href="register.php">Or, register a new account</a>
</p>
</body>
</html>

