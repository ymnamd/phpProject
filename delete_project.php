<!DOCTYPE html>
<html lang="en">
<head>
    <title>POST - Form to SQL DELETE</title>
    <style>
        table, th, td {
            border: black 1px solid;
        }
    </style>
</head>
<body style="background-color: wheat">
<?php
//Connect to the database
include("connection.php");
global $dbh;

if (empty($_GET["id"])) {
    //When listing records in DB
    $query = "SELECT * FROM `project`";
    $stmt = $dbh->prepare($query);
    $stmt->execute();
    ?>
    <table>
        <tr>
            <th>Surname</th>
            <th>Action</th>
        </tr>
        <?php while ($row = $stmt->fetchObject()): ?>
            <tr>
                <td><?php echo $row->project_name; ?></td>
                <td><a href="?id=<?php echo $row->id; ?>">Delete</a></td>
            </tr>
        <?php endwhile; ?>
    </table>
<?php } else {
    // When actually deleting record with primary key
    $query = "DELETE FROM `project` WHERE `id` = :id";
    $stmt = $dbh->prepare($query);
    $stmt->bindParam(':id', $_GET['id']);

    try {
        // Execute the query
        $stmt->execute();

        // If there's no error, the program should continue to work
        echo "The following query has been executed: <br />";
        echo "<pre>$query</pre>";
        echo "<a href='?'>Go Back!</a>";
    } catch (PDOException $e) {
        // Handle the exception when execution is failed
        $err = $stmt->errorInfo();
        echo "Error deleting record from database – contact System Administrator <br>";
        echo "Error is: <b>" . $err[2] . "</b>";
    }
}

$stmt->closeCursor();
?>
</body>
</html>
