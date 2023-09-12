<!DOCTYPE html>
<html lang="en">
<head>
    <title>Contact Form Fills</title>
    <style>
        /*table, th, td {*/
        /*    border: black 1px solid;*/
        /*}*/
    </style>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-4bw+/aepP/YC94hEpVNVgiZdgIC5+VKNBQNGCHeKRQN+PtmoHDEXuppvnDJzQIu9" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js" integrity="sha384-HwwvtgBNo3bZJJLYd8oVXjrBZt8cqVSpeBNS5n7C8IVInixGAoxmnlMuBnhbgrkm" crossorigin="anonymous"></script>
    <div class="container text-center">
</head>
<body>

<?php
session_start();
//Connect to the database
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

    if (empty($_GET["id"])) {
        //When listing records in DB
        $query = "SELECT * FROM `contact` ORDER BY `contact_replied`";
        $stmt = $dbh->prepare($query);
        $stmt->execute();
        ?>
        <h1>Contact Form Fills</h1>
        <a href="link_client_contact_form_fills.php" class="btn btn-primary enabled" tabindex="-1" role="button" aria-disabled="true">Link a client</a>
        <table class="table table-striped">
            <tr>
                <th>ID</th>
                <th>Contact Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Message</th>
                <th>Replied</th>
                <th>Client ID</th>
                <th>Action</th>
            </tr>
            <?php while ($row = $stmt->fetch()): ?>
                <tr>
                    <td><?php echo $row[0]; ?></td>
                    <td><?php echo $row[1]; ?></td>
                    <td><?php echo $row[2]; ?></td>
                    <td><?php echo $row[3]; ?></td>
                    <td><?php echo $row[4]; ?></td>
                    <td><?php echo $row[5]; ?></td>
                    <td><?php echo $row[6]; ?></td>
                    <td><a href="?id=<?php echo $row[0]; ?>" class="btn btn-secondary enabled" tabindex="-1" role="button" aria-disabled="true">Delete</a></td>
                    <?php $raw = $row; ?>
                </tr>
            <?php endwhile; ?>
        </table>
    <?php } else {
        // When actually deleting record with primary key
        $query = "DELETE FROM `contact` WHERE `id` = :id";
        $stmt = $dbh->prepare($query);
        $stmt->bindParam(':id', $_GET['id']);

        try {
            // Execute the query
            $stmt->execute();

            // If there's no error, the program should continue to work
            echo "<br>Deleted! <br><br><br />";
            echo "<a href='?'>Go back</a>";
        } catch (PDOException $e) {
            // Handle the exception when execution is failed
            $err = $stmt->errorInfo();
            echo "Error deleting record from database – contact System Administrator <br>";
            echo "Error is: <b>" . $err[2] . "</b>";
        }
    }

    $stmt->closeCursor();}
?>
</body>
</html>

