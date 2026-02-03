<?php
session_start();
include 'db.php';

// Agar admin login nahi hai toh login page par bhejo
if (!isset($_SESSION['admin_user'])) {
    header("Location: admin-login.html");
    exit();
}

// 1. Total Visitors Count
$total_v_query = mysqli_query($conn, "SELECT COUNT(*) as total FROM visitors");
$total_v_data = mysqli_fetch_assoc($total_v_query);
$total_visitors = $total_v_data['total'];

// 2. Today's Visitors Count
$today_date = date('Y-m-d');
$today_v_query = mysqli_query($conn, "SELECT COUNT(*) as today FROM visitors WHERE visit_date = '$today_date'");
$today_v_data = mysqli_fetch_assoc($today_v_query);
$today_visitors = $today_v_data['today'];

// 3. Pending Requests Count
$pending_v_query = mysqli_query($conn, "SELECT COUNT(*) as pending FROM visitors WHERE status = 'Pending'");
$pending_v_data = mysqli_fetch_assoc($pending_v_query);
$pending_requests = $pending_v_data['pending'];

// 4. Fetch All Visitors for Table
$visitors_list = mysqli_query($conn, "SELECT * FROM visitors ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | V-PASS PRO</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="dashboard-body">

    <nav class="navbar">
        <div class="nav-container">
            <a href="index.html" class="logo">
                <div class="logo-icon">V</div>
                <span>V-PASS PRO</span>
            </a>
            <div class="nav-actions">
                <span style="color:#1e293b; font-weight:600; margin-right:15px;">Admin Panel</span>
                <a href="logout.php" class="btn-nav" style="background:#ef4444;">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container" style="margin-top: 120px;">
        
        <div class="feature-grid">
            <div class="feature-card" style="background: linear-gradient(135deg, #6366f1, #8b5cf6);">
                <h3>Total Visitors</h3>
                <h1 style="font-size: 3.5rem; margin: 10px 0;"><?php echo $total_visitors; ?></h1>
                <p>Lifetime Records</p>
            </div>
            <div class="feature-card" style="background: linear-gradient(135deg, #10b981, #059669);">
                <h3>Today's Entry</h3>
                <h1 style="font-size: 3.5rem; margin: 10px 0;"><?php echo $today_visitors; ?></h1>
                <p><?php echo date('d M, Y'); ?></p>
            </div>
            <div class="feature-card" style="background: linear-gradient(135deg, #f59e0b, #d97706);">
                <h3>Pending</h3>
                <h1 style="font-size: 3.5rem; margin: 10px 0;"><?php echo $pending_requests; ?></h1>
                <p>Waiting for Approval</p>
            </div>
        </div>

        <div class="glass-container fade-in" style="background: white; padding: 30px; border-radius: 20px; margin-top: 40px; box-shadow: 0 10px 30px rgba(0,0,0,0.05);">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px;">
                <h2 style="color: #0f172a;">Recent Applications</h2>
                <a href="reports.php" class="btn-nav" style="background: #1e293b;">View Full Report</a>
            </div>

            <div style="overflow-x: auto;">
                <table style="width: 100%; border-collapse: collapse; min-width: 800px;">
                    <thead>
                        <tr style="text-align: left; border-bottom: 2px solid #f1f5f9;">
                            <th style="padding: 15px; color: #64748b;">Pass ID</th>
                            <th style="padding: 15px; color: #64748b;">Visitor</th>
                            <th style="padding: 15px; color: #64748b;">Host</th>
                            <th style="padding: 15px; color: #64748b;">Status</th>
                            <th style="padding: 15px; color: #64748b;">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($row = mysqli_fetch_assoc($visitors_list)) { ?>
                        <tr style="border-bottom: 1px solid #f8fafc; transition: 0.3s;" onmouseover="this.style.background='#fcfcfc'" onmouseout="this.style.background='transparent'">
                            <td style="padding: 15px;"><strong>#<?php echo $row['pass_id']; ?></strong></td>
                            <td style="padding: 15px;">
                                <div style="font-weight: 600;"><?php echo $row['full_name']; ?></div>
                                <div style="font-size: 0.8rem; color: #94a3b8;"><?php echo $row['mobile']; ?></div>
                            </td>
                            <td style="padding: 15px;"><?php echo $row['person_to_meet']; ?></td>
                            <td style="padding: 15px;">
                                <span class="status-badge <?php echo strtolower($row['status']); ?>">
                                    <?php echo $row['status']; ?>
                                </span>
                            </td>
                            <td style="padding: 15px;">
                                <?php if($row['status'] == 'Pending'): ?>
                                    <a href="update_status.php?id=<?php echo $row['id']; ?>&action=Approved" style="color: #10b981; text-decoration: none; font-weight: 700; margin-right: 15px;">Approve</a>
                                    <a href="update_status.php?id=<?php echo $row['id']; ?>&action=Rejected" style="color: #ef4444; text-decoration: none; font-weight: 700;">Reject</a>
                                <?php else: ?>
                                    <span style="color: #cbd5e1;">Completed</span>
                                <?php endif; ?>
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