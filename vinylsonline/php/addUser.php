<?php //This is the opening statement for php that lets it know its php

include 'connvinyls.php'; //This telling it to include the database connection file so it can interact with Mysql 

if (isset($_POST['add'])) { //This is me telling it when the button "add" is pressed to run the following bellow

//This section below is each section of the form on the register.php page. Letting it match things up and the trim makes sure it cuts out any empty spaces.
    $First_Name = trim($_POST['First_Name']);
    $Surname = trim($_POST['Surname']);
    $Email = trim($_POST['Email']);
    $Phone_No = trim($_POST['Phone_No']);
    $Password = $_POST['Password'];

//This part below is checking that all fields have been filled out, if not the message "All fields are required" will show.
if (empty($First_Name) OR empty($Surname) OR empty($Email) OR empty($Phone_No) OR empty($Password)) {
    die("All fields are required.");
}

//This is checking that the email is in a valid fomfat for entry
if (!filter_var($Email, FILTER_VALIDATE_EMAIL)) {
    die("Invalid Email Format");
}


$check = $conn->prepare("SELECT User_ID FROM public_users WHERE Email = ?"); //This is the query used to check the database if the email is already in use
$check->bind_param("s", $Email); //This binds the email parameter to the prepared statement and prevents any sql injection
$check->execute(); // This executes the query
$check->store_result(); //This is storing the results 

//This section here is telling it that if the email is already in use to stop the process
if ($check->num_rows > 0) {
    die("Email Already In Use");
}

$check->close(); //This line is closing the statment here so that resources aren't being wasted

$hash = password_hash($Password, PASSWORD_ARGON2ID); //This is us telling it to protect the password with Argon2, making sure no one can see the password.

$sql="INSERT INTO public_users (First_Name, Surname, Email, Phone_No, Password) VALUES (?, ?, ?, ?, ?)"; //This is the sql for inserting the information into the database so it is stored.

$stmt = $conn->prepare($sql); //This is us telling it to prepare the sql statement so it can stop sql injection
$stmt->bind_param("sssss", $First_Name, $Surname, $Email, $Phone_No, $hash); //This part here is us binding the statement, turning the form values into an sql statement.

if ($stmt->execute()) { // This is us executing the statement and making sure that it works, if it does they go onto register-success and if not the error message appears
    header("Location: /vinylsonline/php/register-success.php");
    exit();
} else {
    error_log($stmt->error);
    die('Error: Something Went Wrong.');
    }
}

//Below is the closing statement for php
?>