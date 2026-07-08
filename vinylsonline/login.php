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

    <link rel="stylesheet" href="css/main.css">
    <link rel="stylesheet" href="css/login-register.css">
    <link rel="stylesheet" href="css/header.css">



    <title>Vinyl's Online</title>
</head>


<body>
<?php include 'php/header.php'; ?> <!--This line is us telling it to include the file header.php which is the header for the website -->

<main>

    <div class="form-login">
    <h4>Enter your Credentials</h4>
    <form class="loginForm" action="/vinylsonline/php/loginCheck.php" method="post">
    <input type="text" name="Email" placeholder="Username or Email" required />
    <input type="password" name="Password" placeholder="Password" required />
    <button type="submit">Login</button>
  </form>
</div>
</main>

<footer id="footer"></footer> <!-- This line here is for the footer, giving us a place within the file for it to be placed -->



<script src="js/footer.js"></script> <!--This is the script line, telling it to include the js file for the footer -->
</body>


</html>