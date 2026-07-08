<?php
require_once "connvinyls.php"; //This is telling it to use the file "connvinyls" 
session_start(); // Start the session so we can store user data (like User_ID) across pages

if ($_SERVER['REQUEST_METHOD'] === 'POST') { //This checks if the form was submitted using POST and ensures the login code only runs when the form is actually submitted

    $Email = trim($_POST['Email'] ?? ''); //This gets the email and trims any whitespace out of it, the ?? and '' prevents errors if the field doesn't exist.
    $Password = $_POST['Password'] ?? '';//This gets the password and trims any whitespace out of it, the ?? and '' prevents errors if the field doesn't exist.

    //These two lines here will check that an Email and Password have been provided, query the database for them and only continue if they exist.
    if ($Email && $Password) {
        $query = "SELECT User_ID, Email, Password, First_Name FROM public_users WHERE Email = ?";


    $stmt = mysqli_prepare($conn, $query); //This prepares the sql statement and prevents sql injection
    mysqli_stmt_bind_param($stmt, "s", $Email); //This binds the email parameter to the prepared statement, the "s" meaing the value is a string
    mysqli_stmt_execute($stmt); //This executes the query
    $result = mysqli_stmt_get_result($stmt); //This gets the result of the query

    if ($user = mysqli_fetch_assoc($result)) { //This fetches the user record as an associative array

    
    if ($user && password_verify($Password, $user['Password'])){ //This is verifying the password, comparing it to that in the database.

    //This section here stores the user details into the session variables for login persistence.
    $_SESSION['User_ID'] = $user['User_ID']; 
    $_SESSION['Email'] = $user['Email'];
    $_SESSION['First_Name'] = $user['First_Name'];

            header("Location: loginSuccess.php"); //This redirects you to loginSuccess if everything goes well.
            exit;

        } else {
            echo "Invalid Username or Password"; //If the username or password doesn't match it shows this but doesn't tell you which to prevent security attacks
        }

    } else {
        echo "Please enter both Email and Password."; //If either field is left empty it shows this
    }
}
}
?>