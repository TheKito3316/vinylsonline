<?php
session_start(); // Start the session so we can store user data (like User_ID) across pages
require_once "connvinyls.php"; //This is telling it to use the file "connvinyls" 

if (!isset($_SESSION['User_ID'])) { //This is us checking if the user is logged in
    die("Unauthorized Access"); //If the user isn't logged in, it gives them this message
}

$user_id = $_SESSION['User_ID']; //This is us getting the User_ID from whomever is logged in
$id = $_GET['id'] ?? null; //This is us getting the id of the vinyl, the ?? is us saying if the id doesn't exist, set it to null

if (!$id) { //This part here is saying if no id is found, stop the script and show the message below
    die("No Vinyl Selected");
}

$sql = "SELECT * FROM vinyls WHERE ID = ? AND User_ID = ?"; //This is the sql query we are using 
$stmt = $conn->prepare($sql); //This prepares the statement and prevents sql injection
$stmt->bind_param("ii", $id, $user_id); //This binds the parameters to the prepared statement, the "ii" meaning both are intergers. 
$stmt->execute(); //This is us executing the query
$result = $stmt->get_result(); //This is us getting the result of the query
$vinyl = $result->fetch_assoc(); //This part is us fetching the record as an associative array

//This section below is if no record is found or doesn't exist to show this.
if (!$vinyl) {
    die("Vinyl hasn't been found or doesn't belong to you.");
}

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
    <link rel="stylesheet" href="/vinylsonline/css/profile-edit.css">
    <title>Profile Page</title>
</head>


<body>
<?php include 'header.php'; ?>     <!--This line is us telling it to include the file header.php which is the header for the website -->
<main>
    <div class="profile-container">
        <div class="upload-card">
        <h2>Edit Vinyl Record</h2>

    <form action="updateVinyl.php" method="POST" enctype="multipart/form-data"> <!--This part is telling it where to send the information entered in the form -->
        <input type="hidden" name="id" value="<?php echo $vinyl['ID']; ?>"> <!-- This hides the input from the user but ensures the correct record is updated, Not showing the user would help prevent security breaches -->

        <!-- This section below is loading up the form but pulling in information about the vinyl and displaying it in the fields so the user can see what needs to be changed -->
    <input type="text" name="artist" value="<?php echo htmlspecialchars($vinyl['Artist']); ?>" required><br>
    <input type="text" name="album" value="<?php echo htmlspecialchars($vinyl['Album']); ?>" required><br>
    <input type="number" name="year" value="<?php echo htmlspecialchars($vinyl['Year']); ?>" required><br>
    <input type="text" name="genre" value="<?php echo htmlspecialchars($vinyl['Genre']); ?>" required><br>
    <input type="number" step="0.01" name="price" value="<?php echo htmlspecialchars($vinyl['Price']); ?>" required><br>

    <p>Current Album Cover</p>
<img src="../uploads/<?php echo htmlspecialchars($vinyl['Album_Cover']); ?>" class="edit-cover">

    <label>New Album Cover(Optional):</label>
    <input type="file" name="album_cover"><br>
    <button type="submit">Update Vinyl</button>
    </form>
    </div>
</div>
</main>

<footer id="footer"></footer> <!-- This line here is for the footer, giving us a place within the file for it to be placed -->



<script src="/vinylsonline/js/footer.js"></script> <!--This is the script line, telling it to include the js file for the footer -->

</body>
</html>