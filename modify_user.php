<?php
//Buggy code, still works, but error messages can be annoying for this case only ;)
error_reporting(0); //Hide all error messages
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Modify User</title>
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
<center><h3>User Modification</h3></center>

<?php
if (!empty($_GET["id"]) && !empty($_GET["Action"])) {
    include("connection.php");
    global $dbh;
    $query = "SELECT * FROM `user` WHERE id =" . $_GET["id"];
    $stmt = $dbh->prepare($query);
    $stmt->execute();
    $row = $stmt->fetchObject();

    $strAction = $_GET["Action"];
} else {
    $strAction = "";
}


switch ($strAction):
case "Update":
    ?>
    <form method="post" action="?id=<?php echo $_GET["id"]; ?>&Action=ConfirmUpdate">
        <center>User details amendment<br/></center>
        <p/>
        <table align="center" cellpadding="3">
            <tr/>
            <td><b>ID</b></td>
            <td><?php echo $row->id; ?></td>
            </tr>
            <tr>
                <td><b>Username: </b></td>
                <td><input type="text" name="user_username" size="30" value="<?php echo $row->user_username; ?>"></td>
            </tr>
            <tr>
                <td><b>Full Name: </b></td>
                <td><input type="text" name="user_fullname" size="30" value="<?php echo $row->user_fullname; ?>"></td>
            </tr>
            <tr>
                <td><b>Email: </b></td>
                <td><input type="email" name="user_email" size="30" value="<?php echo $row->user_email; ?>"></td>
            </tr>
            <tr>
                <td><b>Password: </b></td>
                <td><input type="text" name="user_password" size="30" value="<?php echo $row->user_password; ?>"></td>
            </tr>
        </table>
        <br/>
        <table align="center">
            <tr>
                <td><input type="submit" value="Update User"></td>
                <td><input type="button" value="Return to List" OnClick="window.location='?'"></td>
            </tr>
        </table>
    </form>
    <?php
    break;

case "ConfirmUpdate":
    echo 111111;
    $query = "UPDATE `user` SET `user_username`='$_POST[user_username]', `user_fullname`='$_POST[user_fullname]', 
                `user_email`='$_POST[user_email]', `user_password`='$_POST[user_password]' WHERE `id` =" . $_GET["id"];
    $stmt = $dbh->prepare($query);
    $stmt->execute();
    echo 22221;
    header("Location: users.php"); // Go back to the home page (without any QueryString)
    break;

case "Delete":
    ?>
    <center>Confirm deletion of the following user record<br/></center><p/>
    <table align="center" cellpadding="3">
        <tr/>
        <td><b>ID: </b></td>
        <td><?php echo $row->id; ?></td>
        </tr>
        <tr>
            <td><b>User: </b></td>
            <td><?php echo "$row->user_username"; ?></td>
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
$query = "DELETE FROM `user` WHERE id =" . $_GET["id"];
$stmt = $dbh->prepare($query);
if ($stmt->execute()) {
?>
<center>
    The following user record has been successfully deleted<p/>
    <?php
    echo "ID $row->id : $row->user_username";
    echo "</center><p />";
    } else {
        echo "<center>Error deleting user record<p /></center>";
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
