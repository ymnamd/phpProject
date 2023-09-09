<?php
// Activate the session
//session_start();

include("connection.php");
global $proj_id;
global $dbh;
$stmt = $dbh->prepare("SELECT * FROM `organisation`");
$stmt->execute();
?>
<html lang="en_AU">
<head>
    <title>Organisations Page</title>
    <link rel="stylesheet" href="../styles.css">
    <style>
        table, td, th{
            border: black 1px solid;
        }
    </style>

</head>
<body>
<h1>Organisations</h1>
<table>
    <tr>
        <th>Organisation ID</th>
        <th>Organisation Name</th>
        <th>Website</th>
        <th>Description</th>
        <th>Technology Currently Used</th>
        <th>Industry</th>
        <th>Services</th>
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
    $stmt->closeCursor();
    ?>

</table>
</body>
</html>
