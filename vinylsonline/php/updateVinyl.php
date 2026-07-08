<?php
require_once "connvinyls.php"; //This is telling it to use the file "connvinyls" 
session_start(); // Start the session so we can store user data (like User_ID) across pages

if (!isset($_SESSION['User_ID'])) { //This ensures the user is logged in before starting the script
    die("Unauthorized Access Detected"); //If not they get this message
}

$user_id = $_SESSION['User_ID']; //This stores the logged in users id for ownership verification

//This section here retrives the form data that was submitted via post, these values will be used to update the selected record
$id = $_POST['id'];
$artist = $_POST['artist'];
$album = $_POST['album'];
$year = $_POST['year'];
$genre = $_POST['genre'];
$price = $_POST['price'];

$sql = "SELECT Album_Cover FROM vinyls WHERE ID = ? AND User_ID = ?"; //This is the sql query for getting the right album cover for this record and the code below that ensures the record belongs to the logged in user
$stmt = $conn->prepare($sql);
$stmt->bind_param("ii", $id, $user_id);
$stmt->execute();
$result = $stmt->get_result();
$vinyl = $result->fetch_assoc();

if (!$vinyl) { //If no record is found or doesn't exist, this message will show.
    die("Vinyl hasn't been found or doesn't belong to you.");
}

$album_cover = $vinyl['Album_Cover']; //This stores the exisiting album covers filename

if (!empty($_FILES['album_cover']['name'])) { // Check if a new album cover file has been uploaded
$allowed_types = ['jpg', 'jpeg', 'png', 'webp', 'gif']; // Define allowed file extensions to restrict upload types
// These three extracts the file information from the uploaded file
$file_name = $_FILES['album_cover']['name'];
$file_tmp = $_FILES['album_cover']['tmp_name'];
$file_size = $_FILES['album_cover']['size'];
$file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION)); //This line here extracts and normalises the file extension

//This section here enforces a maximum file size of 5MB, if not the message is shown to remind the user
if ($file_size > 5 * 1024 * 1024) {
    die("File is too large. Maximum size is set at 5MB.");
}
//This ensures the file extension is within the allowed list
if (!in_array($file_ext, $allowed_types)) {
    die("Invaild File Format. Only JPG, JPEG, PNG, WEBP, GIF Are Allowed!");
}

$new_file_name = uniqid() . "." . $file_ext; //Generate a unique filename to prevent overwriting existing files
$upload_path = "../uploads/" . $new_file_name; //This defines the upload directory path

if (move_uploaded_file($file_tmp, $upload_path)) {  //This moves the uploaded file from temporary storage to the uploads folder
    $album_cover = $new_file_name; // This updates the album cover variable with the new filename
    }
}

$sql = "UPDATE vinyls SET Artist=?, Album=?, Year=?, Genre=?, Album_Cover=?, Price=? WHERE ID=? AND User_ID=?"; // Update the vinyl record using a prepared statement the WHERE clause ensures only the owner can modify their record
$stmt = $conn->prepare($sql);
$stmt->bind_param("ssissdii", $artist, $album, $year, $genre, $album_cover, $price, $id, $user_id);

if ($stmt->execute()) { //This executes the update and check if it was successful
    header("Location: /vinylsonline/profile.php"); //This redirects them back to their profile upon success
    exit();
} else {
    echo "File Update Failed"; //This appears if the update has failed
}
?>