<?php
session_start();

// Check if admin is logged in
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: login.html");
    exit();
}

// Database connection
$conn = mysqli_connect("localhost", "root", "root123", "hotel_management");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Get all orders (most recent first)
$orders_sql = "SELECT * FROM orders ORDER BY created_at DESC";
$orders_result = mysqli_query($conn, $orders_sql);

// Get all contact messages (most recent first)
$contacts_sql = "SELECT * FROM contacts ORDER BY created_at DESC";
$contacts_result = mysqli_query($conn, $contacts_sql);

// Count total orders and messages
$total_orders = mysqli_num_rows($orders_result);
$total_messages = mysqli_num_rows($contacts_result);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Grand Hotel</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .dashboard-stats {
            display: flex;
            gap: 20px;
            margin-bottom: 30px;
        }
        .stat-box {
            flex: 1;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 20px;
            border-radius: 10px;
            text-align: center;
        }
        .stat-box.orders {
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
        }
        .stat-box.messages {
            background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
        }
        .stat-box h3 {
            font-size: 14px;
            margin-bottom: 10px;
            opacity: 0.9;
        }
        .stat-box .number {
            font-size: 36px;
            font-weight: bold;
        }
        .section-title {
            margin: 30px 0 20px 0;
            padding-bottom: 10px;
            border-bottom: 2px solid #e67e22;
        }
        .dashboard-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            overflow-x: auto;
            display: block;
        }
        .dashboard-table th {
            background-color: #2c3e50;
            color: white;
            padding: 12px;
            text-align: left;
            font-size: 14px;
        }
        .dashboard-table td {
            padding: 12px;
            border-bottom: 1px solid #ddd;
            font-size: 14px;
        }
        .dashboard-table tr:hover {
            background-color: #f5f5f5;
        }
        .no-data {
            text-align: center;
            padding: 40px;
            color: #999;
            font-style: italic;
        }
        .logout-btn {
            background-color: #e74c3c;
            color: white;
            padding: 10px 20px;
            text-decoration: none;
            border-radius: 5px;
            margin-left: 20px;
        }
        .logout-btn:hover {
            background-color: #c0392b;
        }
        @media (max-width: 768px) {
            .dashboard-table {
                font-size: 12px;
            }
            .dashboard-table th,
            .dashboard-table td {
                padding: 8px;
            }
            .stat-box .number {
                font-size: 24px;
            }
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Grand Hotel</h1>
        <p>Admin Dashboard</p>
    </div>
    
    <div class="navbar">
        <a href="admin-dashboard.php" class="active">🏠 Dashboard</a>
        <a href="logout.php" style="float: right;">🚪 Logout</a>
    </div>
    
    <div class="container">
        <h2>Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?>!</h2>
        <p>Here's what's happening with your hotel today.</p>
        
        <!-- Statistics Boxes -->
        <div class="dashboard-stats">
            <div class="stat-box orders">
                <h3>Total Orders</h3>
                <div class="number"><?php echo $total_orders; ?></div>
            </div>
            <div class="stat-box messages">
                <h3>Total Messages</h3>
                <div class="number"><?php echo $total_messages; ?></div>
            </div>
        </div>
        
        <!-- Orders Section -->
        <div class="section-title">
            <h2>📋 Customer Orders</h2>
        </div>
        
        <?php if($total_orders > 0): ?>
        <table class="dashboard-table">
            <thead>
                <tr>
                    <th>Order ID</th>
                    <th>Full Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Menu Item</th>
                    <th>Delivery Address</th>
                    <th>Delivery Date</th>
                    <th>Order Date</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = mysqli_fetch_assoc($orders_result)): ?>
                <tr>
                    <td>#<?php echo $row['order_id']; ?></td>
                    <td><?php echo htmlspecialchars($row['full_name']); ?></td>
                    <td><?php echo htmlspecialchars($row['email']); ?></td>
                    <td><?php echo htmlspecialchars($row['phone']); ?></td>
                    <td><?php echo htmlspecialchars($row['menu_item']); ?></td>
                    <td><?php echo htmlspecialchars($row['address']); ?></td>
                    <td><?php echo date('F j, Y', strtotime($row['order_date'])); ?></td>
                    <td><?php echo date('M j, Y g:i A', strtotime($row['created_at'])); ?></td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
        <?php else: ?>
        <div class="no-data">
            <p>No orders have been placed yet.</p>
        </div>
        <?php endif; ?>
        
        <!-- Contact Messages Section -->
        <div class="section-title">
            <h2>💬 Contact Messages</h2>
        </div>
        
        <?php if($total_messages > 0): ?>
        <table class="dashboard-table">
            <thead>
                <tr>
                    <th>Message ID</th>
                    <th>Full Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Location</th>
                    <th>Message</th>
                    <th>Date Received</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                // Reset the result pointer for contacts
                mysqli_data_seek($contacts_result, 0);
                while($row = mysqli_fetch_assoc($contacts_result)): 
                ?>
                <tr>
                    <td>#<?php echo $row['contact_id']; ?></td>
                    <td><?php echo htmlspecialchars($row['full_name']); ?></td>
                    <td><?php echo htmlspecialchars($row['email']); ?></td>
                    <td><?php echo htmlspecialchars($row['phone']); ?></td>
                    <td><?php echo htmlspecialchars($row['location']); ?></td>
                    <td style="max-width: 300px;"><?php echo nl2br(htmlspecialchars($row['message'])); ?></td>
                    <td><?php echo date('M j, Y g:i A', strtotime($row['created_at'])); ?></td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
        <?php else: ?>
        <div class="no-data">
            <p>No contact messages have been received yet.</p>
        </div>
        <?php endif; ?>
    </div>
    
    <div class="footer">
        <p>&copy; 2024 Grand Hotel. All rights reserved. | Admin Dashboard</p>
    </div>
</body>
</html>

<?php 
// Close database connection
mysqli_close($conn); 
?>