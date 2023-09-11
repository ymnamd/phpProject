<!DOCTYPE html>
<html lang="en">
<head>
    <title>Add Organisation Page</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-4bw+/aepP/YC94hEpVNVgiZdgIC5+VKNBQNGCHeKRQN+PtmoHDEXuppvnDJzQIu9" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js" integrity="sha384-HwwvtgBNo3bZJJLYd8oVXjrBZt8cqVSpeBNS5n7C8IVInixGAoxmnlMuBnhbgrkm" crossorigin="anonymous"></script>
    <div class="container text-center">
</head>
<body>

<?php
session_start();
include("connection.php");
global $dbh;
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

if (empty($_POST["organisation_name"]) || empty($_POST["organisation_website"]) || empty($_POST["organisation_description"]) ||
    empty($_POST["organisation_technology"]) || empty($_POST["organisation_industry"]) || empty($_POST["organisation_services"])):?>
    <form method="post">
        Please type your organisation details in the fields below. <br>
        <br/>
        <label for="organisation-name">Organisation Name:</label> <input type="text" id="organisation_name" name="organisation_name"> <br/>
        <label for="organisation-website">Website:</label> <input type="text" id="organisation_website" name="organisation_website"> <br/>
        <label for="organisation-description">Description:</label> <input type="text" id="organisation_description" name="organisation_description"> <br/>
        <label for="organisation-technology">Technology Currently Used:</label> <input type="text" id="organisation_technology" name="organisation_technology"> <br/>
        <label for="organisation-industry">Industry:</label> <input type="text" id="organisation_industry" name="organisation_industry"> <br/>
        <label for="organisation-services">Services:</label> <input type="text" id="organisation_services" name="organisation_services"> <br/>
        <br>
        <input type="Submit" Value="Add Organisation">
        <input type="Reset" Value="Clear Form Fields">
    </form><br>

<?php else:
    $query = "INSERT INTO `organisation` (`organisation_name`, `organisation_website`, `organisation_description`, `organisation_technology`, 
                `organisation_industry`, `organisation_services`) VALUES ('$_POST[organisation_name]', '$_POST[organisation_website]', 
                '$_POST[organisation_description]', '$_POST[organisation_technology]', '$_POST[organisation_industry]', '$_POST[organisation_services]')";
    $stmt = $dbh->prepare($query);

    try {
        // Execute the query
        $stmt->execute();

        // If there's no error, the program should continue to work
        echo "<h2>Your organisation has been added!</h2>";
        echo "<a href='organisations.php'>Go back to organisations</a>";
    } catch (PDOException $e) {
        // Handle the exception when execution is failed
        $err = $stmt->errorInfo();
        echo "Error deleting record from database – contact System Administrator <br>";
        echo "Error is: <b>" . $err[2] . "</b>";
    }
    ?><br/>
<?php endif;} ?>
</body>
</html>
