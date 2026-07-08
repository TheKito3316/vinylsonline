<?php
session_start(); // Start the session so we can store user data (like User_ID) across pages
session_unset(); //This removes all session variables that are currently stored
session_destroy(); //This destroys the session entirely on the server and logs out the user and invalidates the session.
header("Location: /vinylsonline/index.php"); //This redirects the user back to the homepage
exit; //This stops the script from running.
?>