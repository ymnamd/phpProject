<?php
// Activate the session
session_start();

include("connection.php");
global $dbh;
?>
<html lang="en_AU">
<head>
    <title>Index</title>
    <link rel="stylesheet" href="../styles.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-4bw+/aepP/YC94hEpVNVgiZdgIC5+VKNBQNGCHeKRQN+PtmoHDEXuppvnDJzQIu9" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js" integrity="sha384-HwwvtgBNo3bZJJLYd8oVXjrBZt8cqVSpeBNS5n7C8IVInixGAoxmnlMuBnhbgrkm" crossorigin="anonymous"></script>
    <div class="container text-center">
</head>
<body>
<?php
if (!isset($_SESSION['user_id'])) {
echo "<h1>Please Login or Register first!</h1>";
echo "<a href='login.php'>Click here to login</a>";
} else {?>
<nav class="navbar navbar-expand-lg bg-body-tertiary">
    <div class="container-fluid">
        <a class="navbar-brand" href="index.php">Home</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavDropdown" aria-controls="navbarNavDropdown" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNavDropdown">
            <ul class="navbar-nav">
                <li class="nav-item">
                    <a class="nav-link" href="projects.php">Projects</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="clients.php">Clients</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="organisations.php">Organisations</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="users.php">Users</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="contact.php">Contact Us</a>
                </li>
            </ul>
        </div>
    </div>
</nav>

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
            echo "<h2>Hello " . $user->user_fullname . "!</h2>";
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

