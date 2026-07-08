<?php
if (session_status() === PHP_SESSION_NONE){ //This is checking the session state, PHP_SESSION_NONE meaning no session exists yet. 
session_start(); // Start the session so we can store user data (like User_ID) across pages
}

?>
<header class="site-header">
  <div class="site-banner">
        <img src="/vinylsonline/images/sitebanner.png" alt="Site Banner" class="picture-banner">
    </div>

    <nav class="site-navbar">
        <div class="navbar-container">

            <div class="navbar-left">
                <img src="/vinylsonline/images/sitelogo.png" alt="Site Logo" class="site-logo">
                <a href="/vinylsonline/index.php">Home</a>
                <a href="/vinylsonline/about.php">About</a>
            </div>

            <div class="navbar-search">
                <form action="/vinylsonline/php/search.php" method="GET">
                    <input type="text" name="search" placeholder="Search Albums, Artists, Genres..." required>
                    <button type="submit" class="search-btn">
                        <i class="fa fa-search"></i>
                    </button>
                </form>
            </div>

            <div class="navbar-right">
                <?php if (isset($_SESSION['First_Name'])): ?> <!-- This checks if the user is logged in, storing the First_Name in the session -->
                    <div class="user-info">
                        <div class="avatar-box">
                            <img src="/vinylsonline/images/avatarpicture.jpg" alt="User Avatar">
                        </div>
                        <a href="/vinylsonline/profile.php" class="user-name">
                            <?php echo htmlspecialchars($_SESSION['First_Name']); ?> <!-- This displays the users First_Name if it detects they are logged in -->
                                </a>
                        <a href="/vinylsonline/php/logout.php" class="logout-btn">Logout</a>
                    </div>  
                <?php else: ?> <!-- If the user is not logged in, this part is telling it to display this instead of what came above -->
                <a href="/vinylsonline/login.php">Login</a>
                <a href="/vinylsonline/register.php">Register</a>
                <?php endif; ?>
            </div>

        </div>
    </nav>
</header>