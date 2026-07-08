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
    <link rel="stylesheet" href="css/header.css">
    
    <title>Vinyl's Online</title>

</head>


<body>
<?php include 'php/header.php'; ?> <!--This line is us telling it to include the file header.php which is the header for the website -->
<main>

<?php
require_once "php/connvinyls.php"; //This is telling it to use the file "connvinyls" 

//This line below retrieves the 14 most recently added vinyl records from the database and orders them by Date_Added in descending order
$sql = "SELECT ID, Artist, Album, Price, Album_Cover FROM vinyls ORDER BY Date_Added DESC LIMIT 14";
$result = mysqli_query($conn, $sql);

if ($result && mysqli_num_rows($result)) { //This checks that the query executed successfully and returned results
    echo '<div class="vinyl-grid">';

    while ($row = mysqli_fetch_assoc($result)) { //This loops through each vinyl record returned from the database

    //This outputs each vinyl as a clickable card linking to its detail page htmlspecialchars() prevents Cross-Site Scripting
    echo '
    <a href="php/vinyl.php?id=' . $row['ID'] . '" class="vinyl-link">
    <div class="vinyl-card">
    <h3>' . htmlspecialchars($row['Album']) . '</h3>
    <img src="uploads/' . $row['Album_Cover'] . '" alt="' . htmlspecialchars($row['Album']) . '">
    <p class="price">£' . number_format($row['Price'], 2) . '</p>
        </div>
    </a>
        ';
    }

    echo '</div>';
} else {
    echo "<p>No vinyls found.</p>";
}
?>
</main>
<footer id="footer"></footer> <!-- This line here is for the footer, giving us a place within the file for it to be placed -->



<script src="js/footer.js"></script> <!--This is the script line, telling it to include the js file for the footer -->

</body>
</html>

