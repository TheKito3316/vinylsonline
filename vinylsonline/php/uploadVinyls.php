<?php
session_start(); // Start the session so we can store user data (like User_ID) across pages
require_once "connvinyls.php"; //This is telling it to use the file "connvinyls" 

if (!isset($_SESSION['User_ID'])) { //This ensures only logged-in users can upload vinyl records
    die("Unauthorized Access Detected");
}

$user_id = $_SESSION['User_ID'];  //This stores the logged-in user's ID for linking the vinyl to their account

//This retrieves form data submitted via POST these values will be inserted into the database
$artist = $_POST['artist'];
$album = $_POST['album'];
$year = $_POST['year'];
$genre = $_POST['genre'];
$price = $_POST['price'];

$allowed_types = ['jpg', 'jpeg', 'png', 'webp', 'gif']; // Define allowed file extensions to restrict upload types

// Extract file information from the uploaded image
$file_name = $_FILES['album_cover']['name'];
$file_tmp = $_FILES['album_cover']['tmp_name'];
$file_size = $_FILES['album_cover']['size'];
$file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));

//This section here enforces a maximum file size of 5MB, if not the message is shown to remind the user
if ($file_size > 5 * 1024 * 1024) {
    die("File is too large. Maximum size is set at 5MB.");
}
//This ensures the file extension is within the allowed list
if(!in_array($file_ext, $allowed_types)) {
    die("Invaild File Format. Only JPG, JPEG, PNG, WEBP, GIF Are Allowed!");
}

$new_file_name = uniqid() . "." . $file_ext; //Generate a unique filename to prevent overwriting existing files
$upload_path = "../uploads/" . $new_file_name; //This defines the upload directory path

if (move_uploaded_file($file_tmp, $upload_path)) { //This moves the uploaded file from temporary storage to the uploads folder

//This inserts the new vinyl record into the database NOW() automatically records the current date and time
$sql = "INSERT INTO vinyls (Artist, Album, Year, Genre, Album_Cover, Date_Added, Price, User_ID) VALUES (?, ?, ?, ?, ?, NOW(), ?, ?)";

$stmt = $conn->prepare($sql); //This prepares the SQL statement to prevent SQL injection
$stmt->bind_param("ssissdi", $artist, $album, $year, $genre, $new_file_name, $price, $user_id); //This binds the form values securely to the prepared statement
$stmt->execute(); //This executes the insert operation

header("Location: /vinylsonline/profile.php"); //This redirects the user back to their own profile

} else {
    echo "Upload Failed."; //This informs the user if the upload failed
}