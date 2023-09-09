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
    $query = "SELECT * FROM `project` ORDER BY `project_name`";
    $stmt = $dbh->prepare($query);
    $stmt->execute();
    ?>
    <h1>Projects</h1>
    <a href="add_project.php">Add Project</a><br>
    <table>
        <tr>
            <th>Project</th>
            <th>Action</th>
        </tr>
        <?php while ($row = $stmt->fetchObject()): ?>
            <tr>
                <?php echo '<td><a href="project_details.php?project='.$row->id.'">'.$row->project_name.'</a></td>';?>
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
        echo "Project has been deleted! <br><br><br />";
        echo "<a href='?'>Go back</a>";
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



























<?php
////// Activate the session
////session_start();
//
//include("connection.php");
//global $dbh;
//$stmt = $dbh->prepare("SELECT * FROM `project` ORDER BY `project_name`");
//$stmt->execute();
//?>
<!--<html lang="en_AU">-->
<!--<head>-->
<!--    <title>Projects</title>-->
<!--    <link rel="stylesheet" href="../styles.css">-->
<!--    <style>-->
<!--        table, td, th{-->
<!--            border: black 1px solid;-->
<!--        }-->
<!--    </style>-->
<!---->
<!--</head>-->
<!--<body>-->
<!--<h1>Projects</h1>-->
<!---->
<!--<a href="add_project.php">Add Project</a><br>-->
<!--<a href="delete_project.php">Delete Project</a>-->
<!---->
<!--<table>-->
<!--    <tr>-->
<!--        <th>Project Name</th>-->
<!--        <th>Action</th>-->
<!--    </tr>-->
<!--    --><?php //while ($row = $stmt->fetch()): ?>
<!--        <tr>-->
<!--            --><?php //echo '<td><a href="project_details.php?project='.$row[0].'">'.$row[1].'</a></td>';?>
<!--            --><?php //echo '<td><a href="project_details.php?project='.$row[0].'">Delete</a></td>';?>
<!--            --><?php //$raw = $row; ?>
<!--        </tr>-->
<!--    --><?php
//    endwhile;
//    $stmt->closeCursor();
//    $project=-1
//    ?>
<!--</table>-->
<!---->
<!--</body>-->
<!--</html>-->
<!---->
