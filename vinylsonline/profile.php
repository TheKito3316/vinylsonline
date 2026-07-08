<?php
session_start(); // Start the session so we can store user data (like User_ID) across pages
require_once "php/connvinyls.php"; //This is telling it to use the file "connvinyls" 

if (!isset($_SESSION['User_ID'])) { //This ensures the user is logged in before allowing access to the profile, if not it redirects them back to the login page
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['User_ID']; //This stores the logged-in user's ID for database queries


//This retrieves the logged-in user's details from the database, prepared statement prevents SQL injection
$sql = "Select * FROM public_users WHERE User_ID = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
//This fetchs user data as an associative array
$user_result = $stmt->get_result();
$user = $user_result->fetch_assoc();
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

    <link rel="stylesheet" href="css/main.css">
    <link rel="stylesheet" href="css/header.css">
    <link rel="stylesheet" href="/vinylsonline/css/profile-edit.css">

    
    <title>Profile Page</title>

</head>


<body>
<?php include 'php/header.php'; ?> <!--This line is us telling it to include the file header.php which is the header for the website -->
<main>
<main>
<div class="profile-container">

<div class="profile-card">
    <h1>My Profile</h1>
    <p><strong>Name:</strong> <?= htmlspecialchars($user['First_Name'] . " " . $user['Surname']); ?></p>
    <p><strong>Email:</strong> <?= htmlspecialchars($user['Email']); ?></p>
    <p><strong>Phone Number:</strong> <?= htmlspecialchars($user['Phone_No']); ?></p>
</div>

<div class="upload-card">
    <h2>Upload New Vinyl</h2>
    <form action="php/uploadVinyls.php" method="POST" enctype="multipart/form-data">
        <input type="text" name="artist" placeholder="Artist" required>
        <input type="text" name="album" placeholder="Album" required>
        <input type="number" name="year" placeholder="Year" required>
        <input type="text" name="genre" placeholder="Genre" required>
        <input type="number" step="0.01" name="price" placeholder="Price" required>
        <input type="file" name="album_cover" required>
        <button type="submit">Upload</button>
    </form>
</div>
<hr>
<h1>My Vinyls for Sale</h1>

<?php
$sql = "SELECT * FROM vinyls WHERE User_ID = ?"; //This retrieves all vinyl records uploaded by the logged in user and prepares the statement to ensure secure database interaction
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$vinyls = $stmt->get_result();


if ($vinyls->num_rows > 0) { //This checks if the user has any vinyl records for sale
    echo '<div class="vinyl-grid">';

    while ($row = $vinyls->fetch_assoc()) {  //This loops through each vinyl record and display it as a card
     // This outputs the vinyl card with edit and delete options htmlspecialchars prevents Cross-Site Scripting
        echo '
        <div class="vinyl-card">
            <h3>' . htmlspecialchars($row['Album']) . '</h3>
            <img src="uploads/' . htmlspecialchars($row['Album_Cover']) . '" 
                 alt="' . htmlspecialchars($row['Album']) . '">
            <p class="price">£' . number_format($row['Price'], 2) . '</p>
            <div class="vinyl-actions">
                <a href="php/editVinyl.php?id=' . $row['ID'] . '">Edit</a> |
                <a href="php/deleteVinyl.php?id=' . $row['ID'] . '">Delete</a>
            </div>
        </div>';
    }

    echo '</div>';
} else {
    echo "<p>You haven't uploaded any vinyls for sale yet.</p>";
}
?>

</main>

<footer id="footer"></footer> <!-- This line here is for the footer, giving us a place within the file for it to be placed -->



<script src="js/footer.js"></script> <!--This is the script line, telling it to include the js file for the footer -->

</body>
</html>