<!DOCTYPE html>
<html lang="en">
<head>
    <title>Contact Form Fills</title>
    <style>
        table, th, td {
            border: black 1px solid;
        }
    </style>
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

    <div class="topnav">
        <a class="active" href="index.php">Home</a>
        <a href="projects.php">Projects</a>
        <a href="clients.php">Clients</a>
        <a href="organisations.php">Organisations</a>
        <a href="users.php">Users</a>
        <a href="contact.php">Contact Us</a>
    </div>
    <?php

    if (empty($_GET["id"])) {
        //When listing records in DB
        $query = "SELECT * FROM `contact` ORDER BY `contact_replied`";
        $stmt = $dbh->prepare($query);
        $stmt->execute();
        ?>
        <h1>Contact Form Fills</h1>
        <a href="link_client_contact_form_fills.php">Link a client</a><br>
        <table>
            <tr>
                <th>ID</th>
                <th>Contact Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Message</th>
                <th>Replied</th>
                <th>Client ID</th>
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
                    <td><a href="?id=<?php echo $row[0]; ?>">Delete</a></td>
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

