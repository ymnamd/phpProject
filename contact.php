<!DOCTYPE html>
<html lang="en">
<head>
    <title>Add User Page</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-4bw+/aepP/YC94hEpVNVgiZdgIC5+VKNBQNGCHeKRQN+PtmoHDEXuppvnDJzQIu9" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js" integrity="sha384-HwwvtgBNo3bZJJLYd8oVXjrBZt8cqVSpeBNS5n7C8IVInixGAoxmnlMuBnhbgrkm" crossorigin="anonymous"></script>
    <div class="container text-center">
</head>
<body>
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
    try {
        // Execute the query
        $stmt->execute();

        // If there's no error, the program should continue to work
        echo "<h2>Sent!</h2>";
        echo "<a href='contact.php'>Go back to contact us page</a>";
    } catch (PDOException $e) {
        // Handle the exception when execution is failed
        $err = $stmt->errorInfo();
        echo "Error sending email – contact System Administrator <br>";
        echo "Error is: <b>" . $err[2] . "</b>";
    }
    ?><br/>
<?php endif; ?>
</body>
</html>
