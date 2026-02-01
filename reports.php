<?php include 'db.php'; ?>
<!DOCTYPE html>
<html>
<head><link rel="stylesheet" href="style.css"></head>
<body>
    <div class="container section-padding">
        <h2>Visitor Reports</h2>
        <div style="background:white; padding:20px; border-radius:10px; margin-top:20px;">
            <table width="100%" cellpadding="10" border="1" style="border-collapse:collapse;">
                <tr style="background:#eee;">
                    <th>Pass ID</th><th>Name</th><th>Entry</th><th>Exit</th>
                </tr>
                <?php
                $res = mysqli_query($conn, "SELECT * FROM visitors");
                while($row = mysqli_fetch_assoc($res)) {
                    echo "<tr><td>{$row['pass_id']}</td><td>{$row['full_name']}</td><td>{$row['check_in']}</td><td>{$row['check_out']}</td></tr>";
                }
                ?>
            </table>
        </div>
    </div>
</body>
</html>