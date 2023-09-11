<!DOCTYPE html>
<html lang="en">
<head>
    <title>Add Client Page</title>
</head>
<body>

<?php
session_start();
include("connection.php");
global $dbh;
if (!isset($_SESSION['user_id'])) {
    echo "<h1>Please Login or Register first!</h1>";
    echo "<a href='login.php'>Click here to login</a>";
} else {
//var_dump($_POST);

if (empty($_POST["client_fname"]) || empty($_POST["client_surname"]) || empty($_POST["client_email"]) ||
    empty($_POST["client_address"]) || empty($_POST["client_phone"]) || empty($_POST["client_suburb"]) ||
    empty($_POST["client_recruit_channel"])): ?>
    <form method="post">
        Please type your client details in the fields below. <br>
        <br/>
        <label for="client-fname">First Name: </label> <input type="text" id="client_fname" name="client_fname"> <br/>
        <label for="client-surname">Surname: </label> <input type="text" id="client_surname" name="client_surname"> <br/>
        <label for="client-email">Email: </label> <input type="email" id="client_email" name="client_email"> <br/>
        <label for="client-address">Address: </label> <input type="text" id="client_address" name="client_address"> <br/>
        <label for="client-phone">Phone: </label> <input type="text" id="client_phone" name="client_phone"> <br/>
        <label for="client-suburb">Suburb:</label> <input type="text" id="client_suburb" name="client_suburb"> <br/>
        <label for="client-recruit-channel">Recruited from Channel: </label> <input type="text" id="client_recruit_channel" name="client_recruit_channel"> <br/>
        <br>
        <input type="Submit" Value="Add Client">
        <input type="Reset" Value="Clear Form Fields">
    </form><br>

<?php else:
    $query = "INSERT INTO `client` (`client_fname`, `client_surname`, `client_email`, `client_address`, 
                `client_phone`, `client_suburb`, `client_recruit_channel`) VALUES ('$_POST[client_fname]', '$_POST[client_surname]', 
                '$_POST[client_email]', '$_POST[client_address]', '$_POST[client_phone]', '$_POST[client_suburb]', '$_POST[client_recruit_channel]')";
    $stmt = $dbh->prepare($query);

    try {
        // Execute the query
        $stmt->execute();

        // If there's no error, the program should continue to work
        echo "<h2>Client has been added!</h2>";
        echo "<a href='clients.php'>Go back to clients</a>";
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
