<html lang="en_AU">
<head>
    <title>Projects</title>
    <link rel="stylesheet" href="../styles.css">
    <style>
        table, td, th{
            border: black 1px solid;
        }
    </style>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-4bw+/aepP/YC94hEpVNVgiZdgIC5+VKNBQNGCHeKRQN+PtmoHDEXuppvnDJzQIu9" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js" integrity="sha384-HwwvtgBNo3bZJJLYd8oVXjrBZt8cqVSpeBNS5n7C8IVInixGAoxmnlMuBnhbgrkm" crossorigin="anonymous"></script>
    <div class="container text-center">
</head>
<?php
// Activate the session
//session_start();

include("connection.php");
include("projects.php");
global $proj_id;
global $dbh;
if (!isset($_SESSION['user_id'])) {
    echo "<h1>Please Login or Register first!</h1>";
    echo "<a href='login.php'>Click here to login</a>";
} else {
if (isset($_GET['project'])) {
    $project = $_GET['project'];
};
$stmt = $dbh->prepare("SELECT * FROM `project` WHERE `id` = $project");
$stmt->execute();
?>
<body>
<h1>Project Details</h1>
<table class="table table-striped">
    <tr>
        <th>ID</th>
        <th>Project Name</th>
        <th>Semester and Year</th>
        <th>Description and Proposal</th>
        <th>What is working for you</th>
        <th>What is not working for you</th>
        <th>Client ID</th>
    </tr>
    <?php while ($row = $stmt->fetch()): ?>
        <tr>
            <td><?php echo $row[0]; ?></td>
            <td><?php echo $row[1]; ?></td>
            <td><?php echo $row[2]; ?></td>
            <td><?php echo $row[3]; ?></td>
            <td><?php echo $row[4]; ?></td>
            <td><?php echo $row[5]; ?></td>
            <td><?php echo $row[6]; ?></td>
            <?php $raw = $row; ?>
        </tr>
    <?php
    endwhile;
    $stmt->closeCursor();}
    ?>

</table>
</body>
</html>
