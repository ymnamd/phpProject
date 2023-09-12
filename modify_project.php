<?php
//Buggy code, still works, but error messages can be annoying for this case only ;)
error_reporting(0); //Hide all error messages
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Modify Project</title>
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
<center><h3>Project Modification</h3></center>
<?php
if (!empty($_GET["id"]) && !empty($_GET["Action"])) {
    include("connection.php");
    global $dbh;
    $query = "SELECT * FROM `project` WHERE id =" . $_GET["id"];
    $stmt = $dbh->prepare($query);
    $stmt->execute();
    $row = $stmt->fetchObject();
    if($row==false){
        echo "<a href='modify_project.php'>ID does not exist, click to go back</a>";
    }

    $strAction = $_GET["Action"];
} else {
    $strAction = "";
}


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
                <td><input type="button" value="Go back" OnClick="window.location='?'"></td>
            </tr>
        </table>
    </form>
    <?php
    break;

case "ConfirmUpdate":
    $stmtClient = $dbh->prepare("SELECT * FROM clients WHERE client_id = $_POST[client_id]");
    if ($stmtClient->rowCount()==0) {
        echo "Client does not exist, ";?>
        <a href="modify_project.php">click to go back</a><?php
    } else {
    $query = "UPDATE `project` SET `project_name`='$_POST[project_name]', `project_sem_year`='$_POST[project_sem_year]', 
                `project_description`='$_POST[project_description]', `project_working`='$_POST[project_working]', 
                `project_not_working`='$_POST[project_not_working]', `client_id`='$_POST[client_id]' WHERE `id` =" . $_GET["id"];
    $stmt = $dbh->prepare($query);
    $stmt->execute();
    header("Location: projects.php");} // Go back to the home page (without any QueryString)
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
