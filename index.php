<?php
// Activate the session
session_start();

include("connection.php");
global $dbh;
var_dump($_SESSION);
?>
<html lang="en_AU">
<head>
    <title>Index</title>
    <link rel="stylesheet" href="../styles.css">
</head>
<body>
<?php
if (!isset($_SESSION['user_id'])) {
echo "<h1>Please Login or Register first!</h1>";
echo "<a href='login.php'>Click here to login</a>";
} else {?>

<div class="topnav">
    <a class="active" href="index.php">Home</a>
    <a href="projects.php">Projects</a>
    <a href="clients.php">Clients</a>
    <a href="organisations.php">Organisations</a>
    <a href="users.php">Users</a>
    <a href="contact.php">Contact Us</a>
</div>
<h1>Dashboard</h1>

<?php
if (isset($_GET['action']) && $_GET['action'] == 'logout') {
    session_destroy();
    echo "<h1>You are logged out successfully. </h1>";
    echo "<a href='login.php'>Click here to login</a>";
} else {
    if (isset($_SESSION['user_id'])) {
        // Check if the session-stored user ID still exist in the database
        $user_stmt = $dbh->prepare("SELECT * FROM `user` WHERE `id` = ?");
        if ($user_stmt->execute([$_SESSION['user_id']]) && $user_stmt->rowCount() == 1) {
            $user = $user_stmt->fetchObject();
            echo "<h1>Hello " . $user->user_fullname . "!</h1>";
            echo "<a href='?action=logout'>Click here to logout</a>";
        } else {
            echo "<h1>Your account does not exist!</h1>";
            session_destroy();
        }
    } else {
        echo "<h1>Please Login or Register first!</h1>";
        echo "<a href='login.php'>Click here to login</a>";
    }
}}
?>
</body>
</html>

