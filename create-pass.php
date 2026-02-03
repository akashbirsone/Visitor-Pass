<?php
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // 1. Backend: Form se data capture karna
    $name = mysqli_real_escape_string($conn, $_POST['full_name']);
    $mobile = mysqli_real_escape_string($conn, $_POST['mobile']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $purpose = mysqli_real_escape_string($conn, $_POST['purpose']);
    $person = mysqli_real_escape_string($conn, $_POST['person']);
    $date = mysqli_real_escape_string($conn, $_POST['visit_date']);
    $time = mysqli_real_escape_string($conn, $_POST['visit_time']);
    
    // 2. Unique Pass ID generate karna
    $pass_id = "VP-" . rand(1000, 9999);

    // 3. Database mein entry save karna
    $sql = "INSERT INTO visitors (pass_id, full_name, mobile, email, purpose, person_to_meet, visit_date, visit_time, status) 
            VALUES ('$pass_id', '$name', '$mobile', '$email', '$purpose', '$person', '$date', '$time', 'Pending')";

    if (mysqli_query($conn, $sql)) {
        // Registration success! Ab tera original design dikhega
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Visitor Pass | Digital ID</title>
    <link rel="stylesheet" href="style.css">
    <style>
        /* Tera Original Design & Style */
        body { background: #f8fafc; display: flex; align-items: center; justify-content: center; min-height: 100vh; margin: 0; font-family: sans-serif; }
        .pass-container { background: white; width: 100%; max-width: 400px; border-radius: 24px; box-shadow: 0 20px 40px rgba(0,0,0,0.1); overflow: hidden; text-align: center; }
        .pass-header { background: #2563eb; padding: 30px; color: white; }
        .qr-section { background: white; padding: 15px; width: 170px; height: 170px; margin: -85px auto 20px; border-radius: 20px; box-shadow: 0 10px 25px rgba(0,0,0,0.1); }
        .pass-info { padding: 0 30px 30px; text-align: left; }
        .info-item { display: flex; justify-content: space-between; margin-bottom: 12px; border-bottom: 1px dashed #e2e8f0; padding-bottom: 5px; }
        .info-item span:first-child { color: #64748b; font-size: 0.85rem; }
        .info-item span:last-child { color: #1e293b; font-weight: 700; }
        .btn-download { background: #2563eb; color: white; border: none; padding: 12px; width: 100%; border-radius: 10px; cursor: pointer; font-weight: bold; margin-top: 15px; }
        @media print { .no-print { display: none; } .pass-container { box-shadow: none; border: 1px solid #eee; } }
    </style>
</head>
<body>
    <div class="pass-container fade-in">
        <div class="pass-header">
            <h2 style="margin: 0; letter-spacing: 1px;">Visitor Pass</h2>
            <p style="margin: 5px 0 0; opacity: 0.9;">Digital Entry Card</p>
        </div>

        <div class="qr-section">
            <img src="https://api.qrserver.com/v1/create-qr-code/?size=150x150&data=<?php echo urlencode($pass_id); ?>" alt="QR Code" style="width: 100%;">
        </div>

        <div class="pass-info">
            <h3 style="text-align: center; color: #2563eb; margin-bottom: 25px;"><?php echo $name; ?></h3>
            
            <div class="info-item">
                <span>Pass ID</span>
                <span style="color: #ef4444;"><?php echo $pass_id; ?></span>
            </div>
            <div class="info-item">
                <span>Meeting With</span>
                <span><?php echo $person; ?></span>
            </div>
            <div class="info-item">
                <span>Date & Time</span>
                <span><?php echo $date; ?> | <?php echo $time; ?></span>
            </div>
            <div class="info-item">
                <span>Status</span>
                <span style="color: #f59e0b;">Pending</span>
            </div>

            <button onclick="window.print()" class="btn-download no-print">Download Pass</button>
            <p style="text-align:center; font-size: 0.75rem; color: #94a3b8; margin-top: 15px;" class="no-print">Show this QR code at the security desk.</p>
        </div>
    </div>
</body>
</html>
<?php
    } else {
        echo "Database Error: " . mysqli_error($conn);
    }
}
?>