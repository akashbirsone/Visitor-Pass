<?php 
include 'db.php'; 
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Gate Control | Visitor Pass</title>
    <link rel="stylesheet" href="style.css">
    <style>
        /* Aapki design se match karta hua style */
        body { background: #f1f5f9; font-family: sans-serif; display: flex; align-items: center; justify-content: center; min-height: 100vh; margin: 0; }
        .gate-card { background: white; padding: 40px; border-radius: 20px; box-shadow: 0 10px 25px rgba(0,0,0,0.05); width: 100%; max-width: 400px; text-align: center; }
        .status-msg { margin-top: 20px; padding: 10px; border-radius: 8px; font-weight: bold; }
        .success { background: #dcfce7; color: #166534; }
        .error { background: #fee2e2; color: #991b1b; }
    </style>
</head>
<body>
    <div class="gate-card">
        <h2 style="color: #1e293b; margin-bottom: 10px;">Gate Control</h2>
        <p style="color: #64748b; margin-bottom: 30px;">Mark Visitor Entry or Exit</p>

        <form method="POST" action="">
            <div class="form-group" style="text-align: left; margin-bottom: 20px;">
                <label style="display:block; margin-bottom: 8px; color: #475569;">Pass ID</label>
                <input type="text" name="pid" placeholder="Enter Pass ID (e.g. VP-1234)" required 
                       style="width:100%; padding:12px; border: 1px solid #e2e8f0; border-radius: 10px; box-sizing: border-box;">
            </div>

            <div style="display:flex; gap:10px;">
                <button type="submit" name="in" class="btn btn-main" style="flex:1; background: #2563eb; color: white; border: none; padding: 12px; border-radius: 10px; cursor: pointer; font-weight: 600;">Mark Entry</button>
                <button type="submit" name="out" class="btn btn-alt" style="flex:1; background: #f8fafc; color: #1e293b; border: 1px solid #e2e8f0; padding: 12px; border-radius: 10px; cursor: pointer; font-weight: 600;">Mark Exit</button>
            </div>
        </form>

        <?php
        if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['pid'])) {
            $id = mysqli_real_escape_string($conn, $_POST['pid']);
            $time = date('Y-m-d H:i:s'); // Current time capture karna
            
            // Check karna ki ID database mein hai ya nahi
            $check = mysqli_query($conn, "SELECT id FROM visitors WHERE pass_id='$id'");
            
            if(mysqli_num_rows($check) > 0) {
                if(isset($_POST['in'])) {
                    // Entry time update karna
                    mysqli_query($conn, "UPDATE visitors SET check_in='$time', status='Inside' WHERE pass_id='$id'");
                    echo "<div class='status-msg success'>✅ Entry Marked at $time</div>";
                } else if(isset($_POST['out'])) {
                    // Exit time update karna
                    mysqli_query($conn, "UPDATE visitors SET check_out='$time', status='Completed' WHERE pass_id='$id'");
                    echo "<div class='status-msg success'>🚀 Exit Marked at $time</div>";
                }
            } else {
                echo "<div class='status-msg error'>❌ Galat Pass ID! Check karo.</div>";
            }
        }
        ?>
    </div>
</body>
</html>