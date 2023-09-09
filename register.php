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
    <title>User Register</title>
    <link rel="stylesheet" href="../styles.css">
</head>
<body class="authentication">
<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!empty($_POST['username']) && !empty($_POST['password']) && !empty($_POST['fullname'])) {
        //Run some SQL query here to find that user
        $stmt = $dbh->prepare("INSERT INTO `users`(`fullname`, `username`, `password`) VALUES (:fullname, :username, SHA2(:password, 0))");
        if ($stmt->execute([
            'fullname' => $_POST['fullname'],
            'username' => $_POST['username'],
            'password' => $_POST['password']  //Or you can hash the password in PHP: hash('sha256', $_POST['password']) - don't hash the password TWICE!
        ])) {
            //Successfully registered, redirect user to login
            header("Location: login.php");
        } else {
            echo "<h1>Cannot register!</h1><div>Error message: " . $stmt->errorInfo()[2] . "</div>";
        }
    }
}
?>
<h1>Please Register</h1>
<form method="post">
    <label for="username">Username</label>
    <input type="text" id="username" name="username"/>
    <br>
    <label for="password">Password</label>
    <input type="password" id="password" name="password"/>
    <br>
    <label for="fullname">Full name</label>
    <input type="text" id="fullname" name="fullname"/>
    <br>
    <br>
    <input type="submit" value="Register"/>
</form>

<p>
    <a href="login.php">Or, login with an existing account</a>
</p>
</body>
</html>
