<?php
// Uses the gatekeeper we just created
include("session_check.php"); 

// Default page for barangay is dashboard
$page = isset($_GET['page']) ? $_GET['page'] : 'brgy_dashboard'; 
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PWD System - Barangay Portal</title>
    
    <link rel="stylesheet" href="../style.css">
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <script src="../script.js" defer></script>
</head>
<body>

    <?php 
    // Always include the sidebar to match your main system's behavior
    include("includes/brgy_sidebar.php"); 
    ?> 

    <div class="content">
        <?php
        // Standard page routing
        if (file_exists("$page.php")) {
            include "$page.php";
        } 
        elseif ($page === 'view_search_pwd' && file_exists("brgy_view_search.php")) {
            include "brgy_view_search.php";
        }
        else {
            echo "<div style='padding:50px; text-align:center;'><h2>404 - Barangay Page Not Found</h2></div>";
        }
        ?>
    </div>

</body>
</html>