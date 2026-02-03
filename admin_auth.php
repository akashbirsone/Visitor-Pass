<?php
session_start();
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user = mysqli_real_escape_string($conn, $_POST['username']);
    $pass = mysqli_real_escape_string($conn, $_POST['password']);

    // Backend check - Inspect element yahan tak nahi pahunch sakta
    $query = "SELECT * FROM admin_table WHERE username='$user' AND password='$pass'";
    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) == 1) {
        $_SESSION['admin_user'] = $user;
        header("Location: admin-dashboard.php");
    } else {
        echo "<script>alert('Galat hai bhai!'); window.location.href='admin-login.html';</script>";
    }
}
?>