<?php
//Buggy code, still works, but error messages can be annoying for this case only ;)
error_reporting(0); //Hide all error messages
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Modify Project</title>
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
<div class="topnav">
    <a class="active" href="index.php">Home</a>
    <a href="projects.php">Projects</a>
    <a href="clients.phpt">Clients</a>
    <a href="organisations.php">Organisations</a>
    <a href="users.php">Users</a>
    <a href="contact.php">Contact Us</a>
</div><br>
<center><h3>Project Modification</h3></center>
<?php
if (!empty($_GET["id"]) && !empty($_GET["Action"])) {
    include("connection.php");
    global $dbh;
    $query = "SELECT * FROM `project` WHERE id =" . $_GET["id"];
    $stmt = $dbh->prepare($query);
    $stmt->execute();
    $row = $stmt->fetchObject();

    $strAction = $_GET["Action"];
} else {
    $strAction = "";
}
var_dump($_POST);echo "<br>";
var_dump($_GET);echo "<br>";
var_dump($strAction);

switch ($strAction):
case "Update":
    ?>
    <form method="post" action="?id=<?php echo $_GET["id"]; ?>&Action=ConfirmUpdate">
        <center>Project details amendment<br/></center>
        <p/>
        <table align="center" cellpadding="3">
            <tr/>
            <td><b>ID</b></td>
            <td><?php echo $row->id; ?></td>
            </tr>
            <tr>
                <td><b>Project Name: </b></td>
                <td><input type="text" name="project_name" size="30" value="<?php echo $row->project_name; ?>"></td>
            </tr>
            <tr>
                <td><b>Sem and Year: </b></td>
                <td><input type="text" name="project_sem_year" size="30" value="<?php echo $row->project_sem_year; ?>"></td>
            </tr>
            <tr>
                <td><b>Description: </b></td>
                <td><input type="text" name="project_description" size="30" value="<?php echo $row->project_description; ?>"></td>
            </tr>
            <tr>
                <td><b>What is working for you? </b></td>
                <td><input type="text" name="project_working" size="30" value="<?php echo $row->project_working; ?>"></td>
            </tr>
            <tr>
                <td><b>What is not working for you? </b></td>
                <td><input type="text" name="project_not_working" size="30" value="<?php echo $row->project_not_working; ?>"></td>
            </tr>
            <tr>
                <td><b>Cleint ID: </b></td>
                <td><input type="number" name="client_id" size="30" value="<?php echo $row->client_id; ?>"></td>
            </tr>
        </table>
        <br/>
        <table align="center">
            <tr>
                <td><input type="submit" value="Update Project"></td>
                <td><input type="button" value="Return to List" OnClick="window.location='?'"></td>
            </tr>
        </table>
    </form>
    <?php
    break;

case "ConfirmUpdate":
    echo 111111;
    $query = "UPDATE `project` SET `project_name`='$_POST[project_name]', `project_sem_year`='$_POST[project_sem_year]', 
                `project_description`='$_POST[project_description]', `project_working`='$_POST[project_working]', 
                `project_not_working`='$_POST[project_not_working]', `client_id`='$_POST[client_id]' WHERE `id` =" . $_GET["id"];
    $stmt = $dbh->prepare($query);
    $stmt->execute();
    echo 22221;
    header("Location: projects.php"); // Go back to the home page (without any QueryString)
    break;

case "Delete":
    ?>
    <center>Confirm deletion of the following project record<br/></center><p/>
    <table align="center" cellpadding="3">
        <tr/>
        <td><b>ID</b></td>
        <td><?php echo $row->id; ?></td>
        </tr>
        <tr>
            <td><b>Project</b></td>
            <td><?php echo "$row->project_name"; ?></td>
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
$query = "DELETE FROM `project` WHERE id =" . $_GET["id"];
$stmt = $dbh->prepare($query);
if ($stmt->execute()) {
?>
<center>
    The following project record has been successfully deleted<p/>
    <?php
    echo "ID $row->id : $row->project_name";
    echo "</center><p />";
    } else {
        echo "<center>Error deleting project record<p /></center>";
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
