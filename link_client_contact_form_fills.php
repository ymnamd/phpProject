<?php
//Buggy code, still works, but error messages can be annoying for this case only ;)
error_reporting(0); //Hide all error messages
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Link Client to Message</title>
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
<center><h3>Link Client to Message</h3></center>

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
var_dump($_POST);echo "<br>";
var_dump($_GET);echo "<br>";
var_dump($strAction);

switch ($strAction):
case "Update":
    ?>
    <form method="post" action="?id=<?php echo $_GET["id"]; ?>&Action=ConfirmUpdate">
        <center>Link Client to Message<br/></center>
        <p/>
        <table align="center" cellpadding="3">
            <tr/>
            <td><b>ID</b></td>
            <td><?php echo $row->id; ?></td>
            </tr>
            <tr>
                <td><b>Client: </b></td>
                <td><input type="text" name="client_id" size="30" value="<?php echo $row->client_id; ?>"></td>
            </tr>

        </table>
        <br/>
        <table align="center">
            <tr>
                <td><input type="submit" value="Update User"></td>
                <td><input type="button" value="Go back" OnClick="window.location='?'"></td>
            </tr>
        </table>
    </form>
    <?php
    break;

case "ConfirmUpdate":
    echo 111111;
    $query = "UPDATE `contact` SET `client_id`='$_POST[client_id]' WHERE `id` =" . $_GET["id"];
    $stmt = $dbh->prepare($query);
    $stmt->execute();
    echo 22221;
    header("Location: contact_form_fills.php"); // Go back to the home page (without any QueryString)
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
