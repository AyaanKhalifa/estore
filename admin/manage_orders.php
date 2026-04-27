<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header('Location: ../login.php');
    exit;
}
include '../config.php';

$stmt = $pdo->query("
    SELECT o.*, u.username 
    FROM orders o 
    JOIN users u ON o.user_id = u.id 
    ORDER BY o.created_at DESC
");
$orders = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Orders - Innovex Admin</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* ===== Admin Panel CSS ===== */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f5f7fa;
            color: #333;
            line-height: 1.6;
        }
        header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: #1f2937;
            padding: 15px 30px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        .logo {
            height: 50px;
        }
        header nav a {
            color: #f5f7fa;
            text-decoration: none;
            margin-left: 25px;
            font-weight: 500;
            transition: 0.3s;
        }
        header nav a:hover {
            color: #38bdf8;
        }
        header nav a i {
            margin-right: 8px;
        }
        main {
            max-width: 1100px;
            margin: 30px auto;
            padding: 0 20px;
        }
        h1 {
            font-size: 2em;
            margin-bottom: 25px;
            color: #111827;
            text-align: center;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            background: #fff;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 6px 15px rgba(0, 0, 0, 0.1);
        }
        table th,
        table td {
            padding: 14px 16px;
            text-align: left;
        }
        table thead {
            background: #1f2937;
            color: #f5f7fa;
        }
        table tbody tr:nth-child(even) {
            background: #f9fafb;
        }
        table tbody tr:hover {
            background: #f0f9ff;
        }
        .btn-view {
            display: inline-block;
            background: #3b82f6;
            color: white;
            padding: 8px 14px;
            border-radius: 6px;
            text-decoration: none;
            font-size: 0.95em;
            transition: 0.2s;
        }
        .btn-view:hover {
            background: #2563eb;
        }
        footer {
            background: #1f2937;
            color: #f5f7fa;
            text-align: center;
            padding: 15px 0;
            margin-top: 50px;
            font-size: 0.9em;
        }

        /* Responsive */
        @media (max-width: 768px) {
            header {
                flex-direction: column;
                align-items: flex-start;
            }
            header nav {
                margin-top: 12px;
            }
            header nav a {
                margin-left: 0;
                margin-right: 15px;
            }
            main {
                padding: 0 15px;
            }
            table,
            thead,
            tbody,
            th,
            td,
            tr {
                display: block;
            }
            thead {
                display: none;
            }
            tbody tr {
                margin-bottom: 20px;
                padding: 15px;
                border: 1px solid #eee;
                border-radius: 10px;
                background: #fff;
            }
            tbody td {
                text-align: right;
                padding-left: 50%;
                position: relative;
                border-bottom: 1px solid #eee;
                padding-top: 10px;
                padding-bottom: 10px;
            }
            tbody td::before {
                content: attr(data-label);
                position: absolute;
                left: 15px;
                width: 45%;
                font-weight: bold;
                text-align: left;
                color: #1f2937;
            }
            .btn-view {
                margin-top: 10px;
                display: inline-block !important;
            }
        }
    </style>
</head>
<body>
    <header>
        <img src="../images/products/LOGO1.png" alt="Innovex Logo" class="logo">
        <nav>
            <a href="dashboard.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
            <a href="manage_products.php"><i class="fas fa-boxes"></i> Manage Products</a>
            <a href="manage_users.php"><i class="fas fa-users"></i> Manage Users</a>
            <a href="manage_orders.php"><i class="fas fa-shopping-cart"></i> Manage Orders</a>
            <a href="../logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </nav>
    </header>

    <main>
        <h1>Manage Orders</h1>

        <table>
            <thead>
                <tr>
                    <th>Order ID</th>
                    <th>User</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Date</th>
                    <th>Details</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($orders as $order): ?>
                <tr>
                    <td data-label="Order ID"><?php echo $order['id']; ?></td>
                    <td data-label="User"><?php echo htmlspecialchars($order['username']); ?></td>
                    <td data-label="Total">₹<?php echo number_format($order['total_amount'], 2); ?></td>
                    <td data-label="Status"><?php echo htmlspecialchars(ucfirst($order['status'])); ?></td>
                    <td data-label="Date"><?php echo date('M j, Y', strtotime($order['created_at'])); ?></td>
                    <td data-label="Details">
                        <a href="order_details.php?id=<?php echo $order['id']; ?>" class="btn-view">
                            <i class="fas fa-eye"></i> View
                        </a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </main>

    <footer>
        <p>&copy; 2025 Innovex Admin Panel</p>
    </footer>
</body>
</html>