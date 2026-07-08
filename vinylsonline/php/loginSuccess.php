<?php
session_start(); // Start the session so we can store user data (like User_ID) across pages

if (!isset($_SESSION['Email'])) { //This is us checking if the user is logged in
    header('Location: login.php'); //This redirects you to the login.php if you arent an authorised user.
    exit();
}

$Email = $_SESSION['Email']; //This stores the logged in users email from the session into a local variable. This means it can be used within the page to display user inforation.
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Montserrat:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="icon" type="image/x-icon" href="images/sitelogo.png">

    <link rel="stylesheet" href="/vinylsonline/css/main.css">    
    <link rel="stylesheet" href="/vinylsonline/css/header.css">
    <link rel="stylesheet" href="/vinylsonline/css/login-register.css">

    <title>Vinyl's Online</title>

</head>


<body>
<?php include 'header.php'; ?> <!--This line is us telling it to include the file header.php which is the header for the website -->
<main>
    <div class="success-box">
        <h2>Login Successful!</h2>
        <p>You have successfully logged in.</p>
        <a href="/vinylsonline/profile.php" class="btn">Your Profile</a>
    </div>
</main>
<footer id="footer"></footer> <!-- This line here is for the footer, giving us a place within the file for it to be placed -->




</body>
<script src="/vinylsonline/js/footer.js"></script> <!--This is the script line, telling it to include the js file for the footer -->
</html>