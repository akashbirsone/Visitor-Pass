<?php
session_start();
include 'db.php';

if (!isset($_SESSION['admin_user'])) {
    header("Location: admin-login.html");
    exit();
}

// Saara data fetch karna
$query = "SELECT * FROM visitors ORDER BY id DESC";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Visitor Reports | Visitor Pass</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="dashboard-body">

    <nav class="navbar">
        <div class="nav-container">
            <a href="admin-dashboard.php" class="logo">
                <div class="logo-icon">V</div>
                <span>Visitor Pass</span>
            </a>
            <div class="nav-actions">
                <a href="admin-dashboard.php" class="btn-nav">Back to Dashboard</a>
            </div>
        </div>
    </nav>

    <div class="container" style="margin-top: 100px;">
        <div class="glass-container fade-in" style="background: white; padding: 30px; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.05);">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px;">
                <h2>Full Visitor Logs</h2>
                <button onclick="window.print()" class="btn-nav" style="background: #10b981; border:none; cursor:pointer;">Download PDF</button>
            </div>

            <div style="overflow-x: auto;">
                <table style="width: 100%; border-collapse: collapse; min-width: 1000px;">
                    <thead>
                        <tr style="text-align: left; border-bottom: 2px solid #f1f5f9; background: #f8fafc;">
                            <th style="padding: 15px;">Date</th>
                            <th style="padding: 15px;">Pass ID</th>
                            <th style="padding: 15px;">Visitor Name</th>
                            <th style="padding: 15px;">Meeting Person</th>
                            <th style="padding: 15px;">Purpose</th>
                            <th style="padding: 15px;">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($row = mysqli_fetch_assoc($result)) { ?>
                        <tr style="border-bottom: 1px solid #f1f5f9;">
                            <td style="padding: 15px; font-size: 0.9rem;"><?php echo $row['visit_date']; ?></td>
                            <td style="padding: 15px;"><strong><?php echo $row['pass_id']; ?></strong></td>
                            <td style="padding: 15px;"><?php echo $row['full_name']; ?></td>
                            <td style="padding: 15px;"><?php echo $row['person_to_meet']; ?></td>
                            <td style="padding: 15px; font-size: 0.85rem; color: #64748b;"><?php echo $row['purpose']; ?></td>
                            <td style="padding: 15px;">
                                <span style="font-weight:bold; color: <?php echo ($row['status']=='Approved') ? '#10b981' : (($row['status']=='Rejected') ? '#ef4444' : '#f59e0b'); ?>">
                                    <?php echo $row['status']; ?>
                                </span>
                            </td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</body>
</html>