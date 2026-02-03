<?php
include 'db.php';

// Apna manpasand username aur password yahan likho
$admin_user = "admin";
$admin_pass = "admin123"; // Ye password database mein jayega

// Pehle purana data saaf karo aur naya admin dalo
$sql = "TRUNCATE TABLE admin_table; 
        INSERT INTO admin_table (username, password) VALUES ('$admin_user', '$admin_pass')";

if (mysqli_multi_query($conn, $sql)) {
    echo "<h1>Mubarak ho! Admin set ho gaya.</h1>";
    echo "<p>Username: $admin_user <br> Password: $admin_pass</p>";
    echo "<b>Ab is file (setup.php) ko delete kar do security ke liye.</b>";
} else {
    echo "Error: " . mysqli_error($conn);
}
?>