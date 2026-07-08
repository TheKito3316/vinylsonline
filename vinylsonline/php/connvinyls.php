<?php 


 //This is me creating a connection to the database called "vinylsonline" localhost being my local machine, root being the user, the blank is the password and the
 //  last part the database I wish to connect to

// Create Connection 
$conn = mysqli_connect("localhost", "root", "", "vinylsonline"); 

//This section below is checking if the connection failed and if show to stop the script and show the error message.
//Check Connection 
if (!$conn) {
        die("Connection failed: " . mysqli_connect_error());
    
    }
        ?>
