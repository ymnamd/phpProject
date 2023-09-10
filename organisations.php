<!DOCTYPE html>
<html lang="en">
<head>
    <title>POST - Form to SQL DELETE</title>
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
    $query = "SELECT * FROM `organisation` ORDER BY `organisation_name`";
    $stmt = $dbh->prepare($query);
    $stmt->execute();
    ?>
    <h1>Organisation</h1>
    <a href="add_organisation.php">Add Organisation</a><br>
    <a href="modify_organisation.php">Modify an Organisation</a><br>
    <table>
        <tr>
            <th>ID</th>
            <th>Organisation Name</th>
            <th>Website</th>
            <th>Description</th>
            <th>Technology Currently Used</th>
            <th>Industry</th>
            <th>Services</th>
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
                <td><a href="?id=<?php echo $row[0]; ?>">Delete</a></td>
                <?php $raw = $row; ?>
            </tr>
        <?php endwhile; ?>
    </table>
<?php } else {
    // When actually deleting record with primary key
    $query = "DELETE FROM `organisation` WHERE `id` = :id";
    $stmt = $dbh->prepare($query);
    $stmt->bindParam(':id', $_GET['id']);

    try {
        // Execute the query
        $stmt->execute();

        // If there's no error, the program should continue to work
        echo "<br>Organisation has been deleted! <br><br><br />";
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

