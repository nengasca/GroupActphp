<?php
session_start();
if (!isset($_SESSION['user_name'])) {
    header("Location: login.php"); 
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>My Dashboard</title>
    
    
    <link rel="stylesheet" href="style.css">
    
    
</head>
<body><div class="container">
    <h1>Welcome, <?php echo $_SESSION['user_name']; ?>!</h1>
    <p>Start your day writing your unsolved thoughts!.</p>

    <div class="dashboard-links">
        <a href="logout.php">Logout</a>
    </div>
</div>

</body>
</html>