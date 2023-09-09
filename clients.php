<?php
// Activate the session
//session_start();

include("connection.php");
global $proj_id;
global $dbh;
$stmt = $dbh->prepare("SELECT * FROM `client`");
$stmt->execute();
?>
<html lang="en_AU">
<head>
    <title>Clients</title>
    <link rel="stylesheet" href="../styles.css">
    <style>
        table, td, th{
            border: black 1px solid;
        }
    </style>

</head>
<body>
<h1>Clients</h1>
<table>
    <tr>
        <th>Client ID</th>
        <th>First Name</th>
        <th>Last Name</th>
        <th>Email</th>
        <th>Address</th>
        <th>Phone</th>
        <th>Suburb</th>
        <th>Recruited from Channel</th>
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
            <td><?php echo $row[7]; ?></td>
            <?php $raw = $row; ?>
        </tr>
    <?php
    endwhile;
    $stmt->closeCursor();
    ?>

</table>
</body>
</html>
