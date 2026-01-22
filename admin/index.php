<?php
session_start();
include '../includes/db.php';

// Check if user is admin.
if(!isset($_SESSION['user_id']) || $_SESSION['user_type'] != 'admin') {
    header("Location: ../login.php");
    exit();
}

// Get statistics.
$total_products_sql = "SELECT COUNT(*) as total FROM products";
$total_products = $conn->query($total_products_sql)->fetch_assoc()['total'];

$total_users_sql = "SELECT COUNT(*) as total FROM users WHERE user_type = 'customer'";
$total_users = $conn->query($total_users_sql)->fetch_assoc()['total'];

$total_orders_sql = "SELECT COUNT(*) as total FROM orders";
$total_orders = $conn->query($total_orders_sql)->fetch_assoc()['total'];

$total_revenue_sql = "SELECT SUM(total_amount) as total FROM orders WHERE status != 'cancelled'";
$total_revenue = $conn->query($total_revenue_sql)->fetch_assoc()['total'];

// Get recent orders.
$recent_orders_sql = "SELECT o.*, u.username FROM orders o 
                      JOIN users u ON o.user_id = u.id 
                      ORDER BY o.order_date DESC LIMIT 10";
$recent_orders = $conn->query($recent_orders_sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - VelvetVogue Web</title>
    <link rel="stylesheet" href="../css/style.css">
    <style>
        .admin-container {
            display: flex;
            min-height: 100vh;
        }
        
        .admin-sidebar {
            width: 250px;
            background-color: var(--forest-green);
            color: white;
            padding: 2rem 0;
        }
        
        .admin-sidebar h2 {
            padding: 0 1.5rem;
            margin-bottom: 2rem;
            color: var(--light-green);
        }
        
        .admin-sidebar ul {
            list-style: none;
        }
        
        .admin-sidebar a {
            display: block;
            padding: 1rem 1.5rem;
            color: white;
            text-decoration: none;
            transition: background 0.3s;
        }
        
        .admin-sidebar a:hover,
        .admin-sidebar a.active {
            background-color: rgba(255,255,255,0.1);
            border-left: 4px solid var(--light-green);
        }
        
        .admin-content {
            flex: 1;
            padding: 2rem;
            background-color: #f5f5f5;
        }
        
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }
        
        .stat-card {
            background: white;
            padding: 1.5rem;
            border-radius: 10px;
            border-left: 4px solid var(--forest-green);
        }
        
        .stat-card h3 {
            color: #666;
            font-size: 0.9rem;
            margin-bottom: 0.5rem;
        }
        
        .stat-card .stat-value {
            font-size: 2rem;
            color: var(--forest-green);
            font-weight: bold;
        }
        
        .orders-table {
            width: 100%;
            background: white;
            border-radius: 10px;
            overflow: hidden;
            border-collapse: collapse;
        }
        
        .orders-table th {
            background-color: var(--forest-green);
            color: white;
            padding: 1rem;
            text-align: left;
        }
        
        .orders-table td {
            padding: 1rem;
            border-bottom: 1px solid #eee;
        }
    </style>
</head>
<body>
    <div class="admin-container">
        <div class="admin-sidebar">
            <h2>Admin Panel</h2>
            <ul>
                <li><a href="index.php" class="active">Dashboard</a></li>
                <li><a href="products.php">Products</a></li>
                <li><a href="add-product.php">Add Product</a></li>
                <li><a href="orders.php">Orders</a></li>
                <li><a href="users.php">Users</a></li>
                <li><a href="../index.php">View Site</a></li>
                <li><a href="../logout.php">Logout</a></li>
            </ul>
        </div>
        
        <div class="admin-content">
            <h1>Dashboard</h1>
            <p>Welcome, <?php echo $_SESSION['username']; ?>!</p>
            
            <div class="stats-grid">
                <div class="stat-card">
                    <h3>Total Products</h3>
                    <div class="stat-value"><?php echo $total_products; ?></div>
                </div>
                
                <div class="stat-card">
                    <h3>Total Customers</h3>
                    <div class="stat-value"><?php echo $total_users; ?></div>
                </div>
                
                <div class="stat-card">
                    <h3>Total Orders</h3>
                    <div class="stat-value"><?php echo $total_orders; ?></div>
                </div>
                
                <div class="stat-card">
                    <h3>Total Revenue</h3>
                    <div class="stat-value">$<?php echo number_format($total_revenue, 2); ?></div>
                </div>
            </div>
            
            <h2>Recent Orders</h2>
            <table class="orders-table">
                <thead>
                    <tr>
                        <th>Order ID</th>
                        <th>Customer</th>
                        <th>Date</th>
                        <th>Total</th>
                        <th>Payment</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($order = $recent_orders->fetch_assoc()): ?>
                        <tr>
                            <td>#<?php echo $order['id']; ?></td>
                            <td><?php echo htmlspecialchars($order['username']); ?></td>
                            <td><?php echo date('M d, Y', strtotime($order['order_date'])); ?></td>
                            <td>$<?php echo number_format($order['total_amount'], 2); ?></td>
                            <td><?php echo $order['payment_method']; ?></td>
                            <td><?php echo ucfirst($order['status']); ?></td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>

<?php $conn->close(); ?>