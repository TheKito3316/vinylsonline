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

$search = ""; //This initialises the search variable as an empty string, preventing undefined variable errors later on in the script

if (isset($_GET['search'])) { //This checks if the search parameter exists in the URL
    $search = mysqli_real_escape_string($conn, $_GET['search']); //This retrieves the search term from the url, mysqli_real_escape_string helps reduce SQL injection risk by escaping special characters before using it in a query
}

if (!empty($search)) { // Only perform the search if the input is not empty

$sql = "SELECT ID, Artist, Album FROM vinyls WHERE Artist LIKE '%$search%' OR Album LIKE '%$search%' OR Genre LIKE '%$search%'";     // SQL query to find records where Artist, Album, or Genre partially matches the search term using LIKE and wildcards (%)

$result = mysqli_query($conn, $sql); //Executes the query
if ($result && mysqli_num_rows($result) > 0) { //This checks that the query ran successfull and returned the results of the query

echo "<h2>Search Results: " . htmlspecialchars($search) . "</h2>"; //This displays the search term safely using htmlspecialchars and prevent Cross-Site Scripting
echo "<ul class='search-results'>"; // This starts an unordered list to display the results
while ($row = mysqli_fetch_assoc($result)) { //This loops through each row that has been returned from the database
//This section below puts out each result and makes them into a clickable link, the id is passed into the url to view the specific vinyl record
    echo '
    <li>
        <a href="vinyl.php?id=' . $row['ID'] . '"> ' . htmlspecialchars($row['Artist']) . ' - ' . htmlspecialchars($row['Album']) . ' 
        </a>
        </li>
        ';
}
echo "</ul>"; //This closes the unordered list

} else {
    echo "<p>No Results</p>";
    }
}
?>
</main>
<footer id="footer"></footer> <!-- This line here is for the footer, giving us a place within the file for it to be placed -->



<script src="/vinylsonline/js/footer.js"></script> <!--This is the script line, telling it to include the js file for the footer -->

</body>
</html>


