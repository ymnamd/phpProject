<?php
error_reporting(0); //Hide all error messages
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Modify Client</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-4bw+/aepP/YC94hEpVNVgiZdgIC5+VKNBQNGCHeKRQN+PtmoHDEXuppvnDJzQIu9" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js" integrity="sha384-HwwvtgBNo3bZJJLYd8oVXjrBZt8cqVSpeBNS5n7C8IVInixGAoxmnlMuBnhbgrkm" crossorigin="anonymous"></script>
    <div class="container text-center">
</head>
<body>

<script language="javascript">
    function confirm_delete() {
        window.location = '?id=<?php echo $_GET["id"]; ?>&Action=ConfirmDelete';
    }
</script>
<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    echo "<h1>Please Login or Register first!</h1>";
    echo "<a href='login.php'>Click here to login</a>";
} else {
?>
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
<center><h3>Client Modification</h3></center>

<?php

if (!empty($_GET["id"]) && !empty($_GET["Action"])) {
    include("connection.php");
    global $dbh;
    $query = "SELECT * FROM `client` WHERE id =" . $_GET["id"];
//    if(row$query )
    $stmt = $dbh->prepare($query);
    $stmt->execute();
    $row = $stmt->fetchObject();
    if($row==false){
        echo "<a href='modify_client.php'>ID does not exist, click to go back</a>";
    }

    $strAction = $_GET["Action"];
} else {
    $strAction = "";
}

switch ($strAction):
case "Update":
    if($row->id)
    ?>
    <form method="post" action="?id=<?php echo $_GET["id"]; ?>&Action=ConfirmUpdate">
        <center>Client details amendment<br/></center>
        <p/>
        <table align="center" cellpadding="3">
            <tr/>
            <td><b>ID</b></td>
            <td><?php echo $row->id; ?></td>
            </tr>
            <tr>
                <td><b>First Name: </b></td>
                <td><input type="text" name="client_fname" size="30" value="<?php echo $row->client_fname; ?>"></td>
            </tr>
            <tr>
                <td><b>Surname: </b></td>
                <td><input type="text" name="client_surname" size="30" value="<?php echo $row->client_surname; ?>"></td>
            </tr>
            <tr>
                <td><b>Email: </b></td>
                <td><input type="text" name="client_email" size="30" value="<?php echo $row->client_email; ?>"></td>
            </tr>
            <tr>
                <td><b>Address: </b></td>
                <td><input type="text" name="client_address" size="30" value="<?php echo $row->client_address; ?>"></td>
            </tr>
            <tr>
                <td><b>Phone: </b></td>
                <td><input type="text" name="client_phone" size="30" value="<?php echo $row->client_phone; ?>"></td>
            </tr>
            <tr>
                <td><b>Suburb: </b></td>
                <td><input type="text" name="client_suburb" size="30" value="<?php echo $row->client_suburb; ?>"></td>
            </tr>
            <tr>
                <td><b>Recruited from Channel: </b></td>
                <td><input type="text" name="client_recruit_channel" size="30" value="<?php echo $row->client_recruit_channel; ?>"></td>
            </tr>
        </table>
        <br/>
        <table align="center">
            <tr>
                <td><input type="submit" value="Update Client"></td>
                <td><input type="button" value="Go back" OnClick="window.location='?'"></td>
            </tr>
        </table>
    </form>
    <?php
    break;

case "ConfirmUpdate":
    $query = "UPDATE `client` SET `client_fname`='$_POST[client_fname]', `client_surname`='$_POST[client_surname]', 
                `client_email`='$_POST[client_email]', `client_address`='$_POST[client_address]', 
                `client_phone`='$_POST[client_phone]', `client_suburb`='$_POST[client_suburb]', `client_recruit_channel`='$_POST[client_recruit_channel]'
                      WHERE `id` =" . $_GET["id"];
    $stmt = $dbh->prepare($query);
    $stmt->execute();
    header("Location: clients.php"); // Go back to the home page (without any QueryString)
    break;

case "Delete":
    ?>
    <center>Confirm deletion of the following organisation record<br/></center><p/>
    <table align="center" cellpadding="3">
        <tr/>
        <td><b>ID: </b></td>
        <td><?php echo $row->id; ?></td>
        </tr>
        <tr>
            <td><b>Client: </b></td>
            <td><?php echo "$row->client_fname"; ?></td>
        </tr>
    </table>
    <br/>
    <table align="center">
        <tr>
            <td><input type="button" value="Confirm" OnClick="confirm_delete();">
            <td><input type="button" value="Cancel" OnClick="window.location='?'"></td>
        </tr>
    </table>
    <?php
    break;

case "ConfirmDelete":
$query = "DELETE FROM `client` WHERE id =" . $_GET["id"];
$stmt = $dbh->prepare($query);
if ($stmt->execute()) {
?>
<center>
    The following client record has been successfully deleted<p/>
    <?php
    echo "ID $row->id : $row->client_name";
    echo "</center><p />";
    } else {
        echo "<center>Error deleting client record<p /></center>";
    }
    echo "<center><input type='button' value='Return to List' OnClick='window.location=\"?\"'></center>";
    break;
    default:
        ?>
        <form method="get">
            <table align="center" cellpadding="3">
                <tr/>
                <td><b>ID</b></td>
                <td><input type="text" name="id" size="30"></td>
                </tr>
            </table>
            <br/>
            <table align="center">
                <tr>
                    <td><input type="submit" name="Action" value="Update"></td>
                    <td><input type="submit" name="Action" value="Delete"></td>
                </tr>
            </table>
        </form>
        <?php
        break;
    endswitch;
    if (isset($stmt)) $stmt->closeCursor();}
    ?>
</body>
</html>
