<!DOCTYPE html>
<html lang="en">
<head>
    <title>Add User Page</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-4bw+/aepP/YC94hEpVNVgiZdgIC5+VKNBQNGCHeKRQN+PtmoHDEXuppvnDJzQIu9" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js" integrity="sha384-HwwvtgBNo3bZJJLYd8oVXjrBZt8cqVSpeBNS5n7C8IVInixGAoxmnlMuBnhbgrkm" crossorigin="anonymous"></script>
    <div class="container text-center">
</head>
<body>

<?php
session_start();
include("connection.php");
global $dbh;
//var_dump($_POST);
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

<?php

if (empty($_POST["user_username"]) || empty($_POST["user_fullname"]) || empty($_POST["user_email"]) ||
    empty($_POST["user_password"])):?>
    <form method="post">
        Please type your user details in the fields below. <br>
        <br/>
        <label for="user-username">Username:</label> <input type="text" id="user_username" name="user_username"> <br/>
        <label for="user-fullname">Full Name:</label> <input type="text" id="user_fullname" name="user_fullname"> <br/>
        <label for="user-email">Email:</label> <input type="email" id="user_email" name="user_email"> <br/>
        <label for="organisation-services">Password:</label> <input type="text" id="user_password" name="user_password"> <br/>
        <br>
        <input type="Submit" Value="Add User">
        <input type="Reset" Value="Clear Form Fields">
    </form><br>

<?php else:
    $query = "INSERT INTO `user` (`user_username`, `user_fullname`, `user_email`, `user_password`) 
                VALUES ('$_POST[user_username]', '$_POST[user_fullname]', '$_POST[user_email]',
                        SHA2('$_POST[user_password]',0))";
    $stmt = $dbh->prepare($query);

    try {
        // Execute the query
        $stmt->execute();

        // If there's no error, the program should continue to work
        echo "<h2>User has been added!</h2>";
        echo "<a href='users.php'>Go back to users</a>";
    } catch (PDOException $e) {
        // Handle the exception when execution is failed
        $err = $stmt->errorInfo();
        echo "Error deleting record from database – contact System Administrator <br>";
        echo "Error is: <b>" . $err[2] . "</b>";
    }
    ?><br/>
<?php endif; }?>
</body>
</html>
