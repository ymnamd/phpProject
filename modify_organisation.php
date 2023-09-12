<?php
error_reporting(0); //Hide all error messages
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Modify Organisation</title>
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
<center><h3>Organisation Modification</h3></center>

<?php

if (!empty($_GET["id"]) && !empty($_GET["Action"])) {
    include("connection.php");
    global $dbh;
    $query = "SELECT * FROM `organisation` WHERE id =" . $_GET["id"];
    $stmt = $dbh->prepare($query);
    $stmt->execute();
    $row = $stmt->fetchObject();
    if($row==false){
        echo "<a href='modify_organisation.php'>ID does not exist, click to go back</a>";
    }

    $strAction = $_GET["Action"];
} else {
    $strAction = "";
}

switch ($strAction):
case "Update":
    ?>
    <form method="post" action="?id=<?php echo $_GET["id"]; ?>&Action=ConfirmUpdate">
        <center>Organisation details amendment<br/></center>
        <p/>
        <table align="center" cellpadding="3">
            <tr/>
            <td><b>ID</b></td>
            <td><?php echo $row->id; ?></td>
            </tr>
            <tr>
                <td><b>Organisation Name: </b></td>
                <td><input type="text" name="organisation_name" size="30" value="<?php echo $row->organisation_name; ?>"></td>
            </tr>
            <tr>
                <td><b>Website: </b></td>
                <td><input type="text" name="organisation_website" size="30" value="<?php echo $row->organisation_website; ?>"></td>
            </tr>
            <tr>
                <td><b>Description: </b></td>
                <td><input type="text" name="organisation_description" size="30" value="<?php echo $row->organisation_description; ?>"></td>
            </tr>
            <tr>
                <td><b>Technology Currently Used: </b></td>
                <td><input type="text" name="organisation_technology" size="30" value="<?php echo $row->organisation_technology; ?>"></td>
            </tr>
            <tr>
                <td><b>Industry: </b></td>
                <td><input type="text" name="organisation_industry" size="30" value="<?php echo $row->organisation_industry; ?>"></td>
            </tr>
            <tr>
                <td><b>Services: </b></td>
                <td><input type="text" name="organisation_services" size="30" value="<?php echo $row->organisation_services; ?>"></td>
            </tr>
        </table>
        <br/>
        <table align="center">
            <tr>
                <td><input type="submit" value="Update Organisation"></td>
                <td><input type="button" value="Go back" OnClick="window.location='?'"></td>
            </tr>
        </table>
    </form>
    <?php
    break;

case "ConfirmUpdate":
    $query = "UPDATE `organisation` SET `organisation_name`='$_POST[organisation_name]', `organisation_website`='$_POST[organisation_website]', 
                `organisation_description`='$_POST[organisation_description]', `organisation_technology`='$_POST[organisation_technology]', 
                `organisation_industry`='$_POST[organisation_industry]', `organisation_services`='$_POST[organisation_services]'
                      WHERE `id` =" . $_GET["id"];
    $stmt = $dbh->prepare($query);
    $stmt->execute();
    header("Location: organisations.php"); // Go back to the home page (without any QueryString)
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
            <td><b>Organisation: </b></td>
            <td><?php echo "$row->organisation_name"; ?></td>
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
$query = "DELETE FROM `organisation` WHERE id =" . $_GET["id"];
$stmt = $dbh->prepare($query);
if ($stmt->execute()) {
?>
<center>
    The following organisation record has been successfully deleted<p/>
    <?php
    echo "ID $row->id : $row->project_name";
    echo "</center><p />";
    } else {
        echo "<center>Error deleting organisation record<p /></center>";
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
