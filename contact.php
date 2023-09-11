<!DOCTYPE html>
<html lang="en">
<head>
    <title>Add User Page</title>
</head>
<body>
<div class="topnav">
    <a class="active" href="index.php">Home</a>
    <a href="projects.php">Projects</a>
    <a href="clients.php">Clients</a>
    <a href="organisations.php">Organisations</a>
    <a href="users.php">Users</a>
    <a href="contact.php">Contact Us</a>
</div>

<h1>Contact Us</h1>
<?php
session_start();
include("connection.php");
global $dbh;
//var_dump($_POST["contact_message"]);

if (empty($_POST["contact_name"]) || empty($_POST["contact_email"]) || empty($_POST["contact_phone"]) ||
    empty($_POST["contact_message"])):?>
    <form method="post">
        Please type your user details in the fields below. <br>
        <br/>
        <label for="contact-name">Name:</label> <input type="text" id="contact_name" name="contact_name"> <br/>
        <label for="contact-email">Email:</label> <input type="email" id="contact_email" name="contact_email"> <br/>
        <label for="contact_phone">Phone:</label> <input type="text" id="contact_phone" name="contact_phone"> <br/>
        <label for="contact-message">Message:</label> <input type="text" id="contact_message" name="contact_message"> <br/>
        <br>
        <input type="Submit" Value="Send">
        <input type="Reset" Value="Clear Form Fields">
    </form><br>
<a href="contact_form_fills.php">Click here to access contact form fills (Nathan)</a>

<?php else:

    // The message
    $msg = $_POST["contact_message"];

    // Send email
    $mail = mail(
        "John Doe <nathan.recruiter@example.com>",
        "Contact Us",
        $msg
    );

    // Display send status. See https://www.php.net/manual/en/function.mail.php for details
    var_dump($mail);
    echo "Message has been sent!";

    $query = "INSERT INTO `contact` (`contact_name`, `contact_email`, `contact_phone`, `contact_message`, `contact_replied`) 
                VALUES ('$_POST[contact_name]', '$_POST[contact_email]', '$_POST[contact_phone]', '$_POST[contact_message]', 'No')";
    $stmt = $dbh->prepare($query);
    $stmt->execute();
    ?><br/>
<?php endif; ?>
</body>
</html>
