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

    
    <title>Vinyl's Online</title>

</head>


<body>
    
<?php
require_once "connvinyls.php"; //This is telling it to use the file "connvinyls" 
include "header.php"; //This line is us telling it to include the file header.php which is the header for the website
?>
<main>
<?php

if (isset($_GET['id'])) { //This checks that an id has been passed through the url
    $id = intval($_GET['id']); //This converts the id to an interger to prevent any malicious input

    $sql = "SELECT * FROM vinyls WHERE ID = $id"; //This retrieves the vinyl record that matchs the selected ID
    $result = mysqli_query($conn, $sql);

    if ($result && mysqli_num_rows($result) > 0) { //This ensures the record was found and the query was successful
        $row = mysqli_fetch_assoc($result); //This fetches the vinyl details as an associative array

        //This section below outputs the vinyl details dynamically into the page htmlspecialchars() is used to prevent Cross-Site Scripting
        echo '
    <button class="back-button" onclick="history.back()">← Back</button>
    <div class="vinyl-details">
            <img src="/vinylsonline/uploads/' . $row['Album_Cover'] . '" alt="' . htmlspecialchars($row['Album']) . '">

        <div class="vinyl-info">
            <h2>' . htmlspecialchars($row['Artist']) . ' - ' . htmlspecialchars($row['Album']) . '</h2>
            <p><strong>Year:</strong> ' . htmlspecialchars($row['Year']) . '</p>
            <p><strong>Genre:</strong> ' . htmlspecialchars($row['Genre']) . '</p>
            <p class="price">£' . number_format($row['Price'], 2) . '</p>
            <p><strong>Date Added:</strong> ' . htmlspecialchars($row['Date_Added']) . '</p>
        </div>
    </div>
        ';
    } else {
        echo "<p>Vinyl Not Found</p>";
    }
} else {
    echo "<p>No Vinyl Selected.</p>";
}
?>

</main>

<footer id="footer"></footer> <!-- This line here is for the footer, giving us a place within the file for it to be placed -->
<script src="/vinylsonline/js/footer.js"></script> <!--This is the script line, telling it to include the js file for the footer -->

</body>
</html>