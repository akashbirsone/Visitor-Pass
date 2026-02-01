<?php include 'db.php'; ?>
<!DOCTYPE html>
<html>
<head><link rel="stylesheet" href="style.css"></head>
<body>
    <div class="container">
        <div class="form-container">
            <h2>Mark Entry / Exit</h2>
            <form method="POST">
                <input type="text" name="pid" placeholder="Enter Pass ID" required style="width:100%; padding:12px; margin-bottom:20px;">
                <div style="display:flex; gap:10px;">
                    <button name="in" class="btn btn-main" style="flex:1">Mark Entry</button>
                    <button name="out" class="btn btn-alt" style="flex:1; border:1px solid #ddd;">Mark Exit</button>
                </div>
            </form>
            <?php
            if(isset($_POST['pid'])) {
                $id = $_POST['pid'];
                $time = date('Y-m-d H:i:s');
                if(isset($_POST['in'])) {
                    mysqli_query($conn, "UPDATE visitors SET check_in='$time' WHERE pass_id='$id'");
                    echo "Entry Marked!";
                } else {
                    mysqli_query($conn, "UPDATE visitors SET check_out='$time' WHERE pass_id='$id'");
                    echo "Exit Marked!";
                }
            }
            ?>
        </div>
    </div>
</body>
</html>