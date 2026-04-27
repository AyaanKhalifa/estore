<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header('Location: ../login.php');
    exit;
}
include '../config.php';

if (!isset($_GET['id'])) {
    header('Location: manage_orders.php');
    exit;
}

$order_id = intval($_GET['id']);
$stmt = $pdo->prepare("
    SELECT o.*, u.username, u.email 
    FROM orders o 
    JOIN users u ON o.user_id = u.id 
    WHERE o.id = ?
");
$stmt->execute([$order_id]);
$order = $stmt->fetch();

if (!$order) {
    die("Order not found.");
}

$stmt = $pdo->prepare("
    SELECT oi.*, p.name AS product_name, p.image AS product_image 
    FROM order_items oi 
    JOIN products p ON oi.product_id = p.id 
    WHERE oi.order_id = ?
");
$stmt->execute([$order_id]);
$items = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order #<?php echo $order_id; ?> - Innovex Admin</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* ===== Embedded Admin CSS ===== */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f5f7fa;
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
            max-width: 900px;
            margin: 30px auto;
            padding: 0 20px;
        }
        h1 {
            font-size: 1.8em;
            margin-bottom: 20px;
            color: #111827;
            text-align: center;
        }
        .order-info {
            background: #fff;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.08);
            margin-bottom: 30px;
        }
        .order-info p {
            margin: 10px 0;
            font-size: 1.05em;
        }
        .order-info strong {
            color: #1f2937;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            background: #fff;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.08);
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
        table img {
            width: 50px;
            height: 50px;
            object-fit: cover;
            border-radius: 6px;
            margin-right: 10px;
            vertical-align: middle;
        }
        .product-cell {
            display: flex;
            align-items: center;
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
            .product-cell {
                display: block;
                margin-bottom: 8px;
            }
            table img {
                width: 40px;
                height: 40px;
                margin-right: 8px;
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
        <h1>Order Details #<?php echo $order_id; ?></h1>
        <div class="order-info">
            <p><strong>User:</strong> <?php echo htmlspecialchars($order['username']); ?> (<?php echo htmlspecialchars($order['email']); ?>)</p>
            <p><strong>Total:</strong> ₹<?php echo number_format($order['total_amount'], 2); ?></p>
            <p><strong>Status:</strong> <?php echo htmlspecialchars(ucfirst($order['status'])); ?></p>
            <p><strong>Placed:</strong> <?php echo date('F j, Y g:i A', strtotime($order['created_at'])); ?></p>
        </div>

        <h2>Items</h2>
        <table>
            <thead>
                <tr>
                    <th>Product</th>
                    <th>Price</th>
                    <th>Qty</th>
                    <th>Subtotal</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($items as $item): ?>
                <tr>
                    <td data-label="Product">
                        <div class="product-cell">
                            <img src="<?php echo !empty($item['product_image']) ? '../images/products/' . htmlspecialchars($item['product_image']) : '../images/products/no-image.png'; ?>" 
                                 alt="<?php echo htmlspecialchars($item['product_name']); ?>"
                                 onerror="this.src='../images/products/no-image.png';">
                            <span><?php echo htmlspecialchars($item['product_name']); ?></span>
                        </div>
                    </td>
                    <td data-label="Price">₹<?php echo number_format($item['price'], 2); ?></td>
                    <td data-label="Qty"><?php echo $item['quantity']; ?></td>
                    <td data-label="Subtotal">₹<?php echo number_format($item['price'] * $item['quantity'], 2); ?></td>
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