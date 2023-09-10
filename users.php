<!DOCTYPE html>
<html lang="en">
<head>
    <title>Users Page</title>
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
    $query = "SELECT * FROM `user` ORDER BY `user_fullname`";
    $stmt = $dbh->prepare($query);
    $stmt->execute();
    ?>
    <h1>Users</h1>
    <a href="add_user.php">Add User</a><br>
    <a href="modify_user.php">Modify a User</a><br>
    <table>
        <tr>
            <th>ID</th>
            <th>Username</th>
            <th>Full Name</th>
            <th>Email</th>
            <th>Password</th>
            <th>Action</th>
        </tr>
        <?php while ($row = $stmt->fetch()): ?>
            <tr>
                <td><?php echo $row[0]; ?></td>
                <td><?php echo $row[1]; ?></td>
                <td><?php echo $row[2]; ?></td>
                <td><?php echo $row[3]; ?></td>
                <td><?php echo $row[4]; ?></td>
                <td><a href="?id=<?php echo $row[0]; ?>">Delete</a></td>
                <?php $raw = $row; ?>
            </tr>
        <?php endwhile; ?>
    </table>
<?php } else {
    // When actually deleting record with primary key
    $query = "DELETE FROM `user` WHERE `id` = :id";
    $stmt = $dbh->prepare($query);
    $stmt->bindParam(':id', $_GET['id']);

    try {
        // Execute the query
        $stmt->execute();

        // If there's no error, the program should continue to work
        echo "<br>User has been deleted! <br><br><br />";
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

