<?php
// Database ki details
$host = "localhost";
$user = "root";      // Default username root hota hai
$pass = "";          // Default password khali (empty) hota hai
$dbname = "vpass_db"; // Jo naam aapne database ko diya hai

// Connection banana
$conn = mysqli_connect($host, $user, $pass, $dbname);

// Check karna ki connection hua ya nahi
if (!$conn) {
    die("Bhai, Connection fail ho gaya: " . mysqli_connect_error());
}
?>