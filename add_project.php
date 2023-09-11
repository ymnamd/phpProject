<!DOCTYPE html>
<html lang="en">
<head>
    <title>Add Project Page</title>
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

if (empty($_POST["project_name"]) || empty($_POST["project_sem_year"]) || empty($_POST["project_description"]) ||
    empty($_POST["project_working"]) || empty($_POST["project_not_working"]) || empty($_POST["client_id"])): ?>
    <form method="post">
        Please type your project details in the fields below. <br>
        <br/>
        <label for="project-name">Project Name:</label> <input type="text" id="project_name" name="project_name"> <br/>
        <label for="project-sem-year">Semester and Year:</label> <input type="text" id="project_sem_year" name="project_sem_year"> <br/>
        <label for="project-description">Description:</label> <input type="text" id="project_description" name="project_description"> <br/>
        <label for="project-working">What is working for you?</label> <input type="text" id="project_working" name="project_working"> <br/>
        <label for="project-not-working">What is not working for you?</label> <input type="text" id="project_not_working" name="project_not_working"> <br/>
        <label for="client-id">Client ID:</label> <input type="number" id="client_id" name="client_id"> <br/>
        <br>
        <input type="Submit" Value="Add Project">
        <input type="Reset" Value="Clear Form Fields">
    </form><br>

<?php else:
    $query = "INSERT INTO `project` (`project_name`, `project_sem_year`, `project_description`, `project_working`, 
                `project_not_working`, `client_id`) VALUES ('$_POST[project_name]', '$_POST[project_sem_year]', 
                '$_POST[project_description]', '$_POST[project_working]', '$_POST[project_not_working]', '$_POST[client_id]')";
    $stmt = $dbh->prepare($query);

    try {
        // Execute the query
        $stmt->execute();

        // If there's no error, the program should continue to work
        echo "<h2>Your project has been added!</h2>";
        echo "<a href='projects.php'>Go back to projects</a>";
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
