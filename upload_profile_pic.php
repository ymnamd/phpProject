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
</head>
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
<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    echo "<h1>Please Login or Register first!</h1>";
    echo "<a href='login.php'>Click here to login</a>";
} else {
// Process the form to upload the file
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    echo "<pre>";
//    var_dump($_POST);
//    var_dump($_FILES);
//    var_dump($_POST);
    echo "</pre>";
    echo "<hr>";
    if (isset($_FILES['file']) && $_FILES['file']['error'] == 0) {
        // Allowed file types
        $allowed_types = [
            'image/jpeg'
        ];
        // Check file's MIME type
        if (in_array($_FILES['file']['type'], $allowed_types)) {
            /*
             * We're hard-coding uploads folder for destination, but in reality you might want to check if
             * the user given file name contains directory separator, or '..' (parent directory) symbols
             * because just like SQL, file upload can be injected as well!
             * In this specific instance, I use basename() to filter any given file name to ensure any given
             * path is removed from the final filename.
             */
            $fileDestination = "client_profiles" . DIRECTORY_SEPARATOR . ($_POST['client_id'] . ".jpeg");
//            var_dump($fileDestination);
            if (move_uploaded_file($_FILES['file']['tmp_name'], $fileDestination)) {
                echo "<h1>File is uploaded and stored successfully!</h1>";
            } else {
                echo "<h1>File cannot be stored to the final destination!</h1>";
            }
        } else {
            echo "<h1 style='color:red'>You must upload a text file or JPG image!</h1>";
        }
    } else {
        // You don't really need this in your code. They're coming from https://www.php.net/manual/en/features.file-upload.errors.php
        $phpFileUploadErrors = array(
            0 => 'There is no error, the file uploaded with success',
            1 => 'The uploaded file exceeds the upload_max_filesize directive in php.ini',
            2 => 'The uploaded file exceeds the MAX_FILE_SIZE directive that was specified in the HTML form',
            3 => 'The uploaded file was only partially uploaded',
            4 => 'No file was uploaded',
            6 => 'Missing a temporary folder',
            7 => 'Failed to write file to disk.',
            8 => 'A PHP extension stopped the file upload.',
        );
        echo "<h1>Uploaded file cannot be processed!</h1>";
        $errorMessage = (isset($_FILES['file']['error'])) ? $phpFileUploadErrors[$_FILES['file']['error']] : "Unknown error";
        echo "<p>Error message: " . $errorMessage . "</p>";
    }
    echo "<hr>";
}

echo "<h1>Existing files in the folder: </h1>";

$dir_iterator = new FilesystemIterator(__DIR__ . DIRECTORY_SEPARATOR . 'client_profiles', FilesystemIterator::SKIP_DOTS);
if (iterator_count($dir_iterator) == 0) {
    echo "<h3>There's no file in the folder. </h3>";
} else {
    echo "<ul>";
    foreach ($dir_iterator as $file) {
        if ($file->isDir()) {
            echo "<li><b>" . $file->getFilename() . "</b> - This is a directory</li>";
        } else {
            echo "<li>" . $file->getFilename() . "</li>";
        }
    }
    echo "</ul>";
}
?>
<hr>
<h1>Upload a file</h1>
<form method="post" enctype="multipart/form-data">
    <label for="file">Select a file to upload:</label>
    <input type="file" id="file" name="file"/><br><br>
    <label for="client_id">Client ID: </label>
    <input type="text" id="client_id" name="client_id" placeholder="Client ID"/><br><br>
    <input type="submit" value="Upload!">
</form>
<?php } ?>