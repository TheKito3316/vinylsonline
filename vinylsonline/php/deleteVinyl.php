<?php
session_start(); // Start the session so we can store user data (like User_ID) across pages
require_once "connvinyls.php"; //This is telling it to use the file "connvinyls" 

if (!isset($_SESSION['User_ID'])) { //This is checking if the user is logged in and verfying it with their User_ID.
    die("Unauthorized."); //If they aren't logged in then it gives them this message to stop anyone trying to delete something they shouldnt
}

$user_id = $_SESSION['User_ID']; // This is getting the User_ID from the session
$id = $_GET['id']; //This is getting the vinyl's id from the html, one of the records is "http://localhost/vinylsonline/php/editVinyl.php?id=11" so it is finding the vinyl with the id 11

$sql = "DELETE FROM vinyls WHERE ID = ? and User_ID = ?"; //This is the sql query to delete the record, checking the ID and User_ID 
$stmt = $conn->prepare($sql); //This is preparing the statement
$stmt->bind_param("ii", $id, $user_id); //This binds the parameters to the prepared statement, the "ii" meaning both are intergers. 
$stmt->execute(); //This is telling it to execute

header("Location: /vinylsonline/profile.php"); //This then redirect the user back to their profile after the process is complete