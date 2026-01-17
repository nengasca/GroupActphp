<?php
include 'db.php';

if (isset($_POST['register'])) {
    $name = $_POST['name'];
    $address = $_POST['address'];
    $email = $_POST['email']; 
    $pass = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $sql = "INSERT INTO diary (name, address, email, password) VALUES ('$name', '$address', '$email', '$pass')";

    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('Success! You can now login.'); window.location='login.php';</script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Sign Up</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <form method="POST">
        <h2>Create Account</h2>
        <input type="text" name="name" placeholder="Full Name" required>
        <input type="text" name="address" placeholder="Address" required>
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit" name="register">Sign Up</button>
        <p>Already have an account? <a href="login.php">Login here</a></p>
    </form>
</body>
</html>