<?php
include 'db.php'; // Aapki database connection file

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Modal se data lena
    $new_pass = $_POST['new_pass'];
    $confirm_pass = $_POST['confirm_pass'];

    // Security check: Dono password match hone chahiye
    if ($new_pass !== $confirm_pass) {
        echo "<script>alert('Passwords do not match!'); window.history.back();</script>";
        exit();
    }

    /* Yahan hum password update karenge. 
       Maan lijiye aapka admin 'admin' username se save hai.
    */
    $sql = "UPDATE admin_table SET password = '$new_pass' WHERE username = 'admin'";

    if (mysqli_query($conn, $sql)) {
        echo "<script>
                alert('Mubarak ho! Password successfully update ho gaya.');
                window.location.href='admin-login.html';
              </script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>