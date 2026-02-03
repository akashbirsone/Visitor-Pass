<?php 
include 'db.php'; // Database connection
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gate Control | Visitor Pass</title>
    <link rel="stylesheet" href="style.css">
    <style>
        body { background: #f1f5f9; display: flex; align-items: center; justify-content: center; min-height: 100vh; margin: 0; font-family: 'Segoe UI', sans-serif; }
        .gate-card { background: white; padding: 40px; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); width: 100%; max-width: 400px; text-align: center; border-top: 5px solid #2563eb; }
        .logo-text { font-size: 1.5rem; font-weight: bold; color: #2563eb; margin-bottom: 20px; display: block; }
        .status-msg { margin-top: 20px; padding: 12px; border-radius: 10px; font-weight: 600; font-size: 0.9rem; }
        .success { background: #dcfce7; color: #166534; border: 1px solid #bbf7d0; }
        .error { background: #fee2e2; color: #991b1b; border: 1px solid #fecaca; }
        .input-box { width: 100%; padding: 14px; border: 1px solid #e2e8f0; border-radius: 10px; box-sizing: border-box; font-size: 1rem; margin-bottom: 20px; outline: none; transition: 0.3s; }
        .input-box:focus { border-color: #2563eb; box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1); }
    </style>
</head>
<body>
    <div class="gate-card">
        <span class="logo-text">Visitor Pass</span>
        <h3 style="color: #1e293b; margin: 0 0 10px;">Security Gate</h3>
        <p style="color: #64748b; margin-bottom: 30px; font-size: 0.9rem;">Enter Pass ID to record timing</p>

        <form method="POST" action="">
            <input type="text" name="pid" class="input-box" placeholder="Ex: VP-1234" required>
            
            <div style="display:flex; gap:12px;">
                <button type="submit" name="in" class="btn btn-main" style="flex:1; background: #2563eb; color: white; border: none; padding: 14px; border-radius: 10px; cursor: pointer; font-weight: 700;">Entry</button>
                <button type="submit" name="out" class="btn btn-alt" style="flex:1; background: #f8fafc; color: #1e293b; border: 1px solid #e2e8f0; padding: 14px; border-radius: 10px; cursor: pointer; font-weight: 700;">Exit</button>
            </div>
        </form>

        <?php
        if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['pid'])) {
            $id = mysqli_real_escape_string($conn, $_POST['pid']);
            $current_time = date('Y-m-d H:i:s'); // System time capture
            
            // Database mein Pass ID check karna
            $check_visitor = mysqli_query($conn, "SELECT full_name FROM visitors WHERE pass_id='$id'");
            
            if(mysqli_num_rows($check_visitor) > 0) {
                $visitor = mysqli_fetch_assoc($check_visitor);
                $name = $visitor['full_name'];

                if(isset($_POST['in'])) {
                    // Entry time mark karna
                    mysqli_query($conn, "UPDATE visitors SET check_in='$current_time', status='Inside' WHERE pass_id='$id'");
                    echo "<div class='status-msg success'>✅ Entry: $name <br> <small>$current_time</small></div>";
                } else if(isset($_POST['out'])) {
                    // Exit time mark karna
                    mysqli_query($conn, "UPDATE visitors SET check_out='$current_time', status='Completed' WHERE pass_id='$id'");
                    echo "<div class='status-msg success'>🚀 Exit: $name <br> <small>$current_time</small></div>";
                }
            } else {
                echo "<div class='status-msg error'>❌ Error: Pass ID nahi mila!</div>";
            }
        }
        ?>
    </div>
</body>
</html>