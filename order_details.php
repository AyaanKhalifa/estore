<?php
session_start();
include 'config.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$order_id = $_GET['id'] ?? null;
if (!$order_id) {
    header('Location: orders.php');
    exit;
}

$stmt = $pdo->prepare("
    SELECT o.*, u.username 
    FROM orders o 
    JOIN users u ON o.user_id = u.id 
    WHERE o.id = ? AND o.user_id = ?
");
$stmt->execute([$order_id, $_SESSION['user_id']]);
$order = $stmt->fetch();

if (!$order) {
    die("Order not found.");
}

$items = $pdo->prepare("
    SELECT oi.quantity, oi.price, p.name, p.image 
    FROM order_items oi 
    JOIN products p ON oi.product_id = p.id 
    WHERE oi.order_id = ?
");
$items->execute([$order_id]);
$order_items = $items->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order #<?= $order_id ?> - Innovex</title>
    <link rel="stylesheet" href="css/orders.css">
    <link rel="stylesheet" href="css/global.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <main class="container">
        <div class="account-header">
            <h1>Order Details</h1>
            <a href="orders.php" class="back-link">← Back to Orders</a>
        </div>

        <div class="order-details-card">
            <!-- Order Summary -->
            <div class="order-summary-section">
                <h2>Order Summary</h2>
                <div class="summary-grid">
                    <div>
                        <p><strong>Order ID:</strong> #<?= $order_id ?></p>
                        <p><strong>Date:</strong> <?= date('j M, Y \a\t g:i A', strtotime($order['created_at'])) ?></p>
                        <p><strong>Status:</strong> 
                            <span class="status-badge <?= $order['status'] ?>"><?= ucfirst($order['status']) ?></span>
                        </p>
                    </div>
                    <div>
                        <p><strong>Payment Method:</strong> Cash on Delivery</p>
                        <p><strong>Total Amount:</strong> <span class="total-amount">₹<?= number_format($order['total_amount'], 2, '.', ',') ?></span></p>
                    </div>
                </div>
            </div>

            <!-- Order Items -->
            <div class="order-items-section">
                <h2>Items (<?= count($order_items) ?>)</h2>
                <div class="items-grid">
                    <?php foreach ($order_items as $item): ?>
                        <div class="item-card">
                            <img src="images/products/<?= htmlspecialchars($item['image']) ?>" 
                                 alt="<?= htmlspecialchars($item['name']) ?>"
                                 onerror="this.src='https://via.placeholder.com/100x100?text=Product'">
                            <div class="item-details">
                                <h3><?= htmlspecialchars($item['name']) ?></h3>
                                <p>Qty: <?= $item['quantity'] ?></p>
                                <p class="item-price">₹<?= number_format($item['price'], 2, '.', ',') ?> each</p>
                                <p class="item-total">Total: ₹<?= number_format($item['quantity'] * $item['price'], 2, '.', ',') ?></p>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Order Timeline -->
            <!-- <div class="order-timeline">
                <h2>Order Status</h2>
                <div class="timeline">
                    <?php
                    $statuses = ['pending', 'processing', 'shipped', 'delivered'];
                    $current_status = array_search($order['status'], $statuses);
                    ?>
                    <?php foreach ($statuses as $i => $status): ?>
                        <div class="timeline-item <?= $i <= $current_status ? 'active' : '' ?>">
                            <div class="timeline-dot"></div>
                            <div class="timeline-content">
                                <h4><?= ucfirst($status) ?></h4>
                                <?php if ($i <= $current_status): ?>
                                    <p><?= $i === 0 ? 'Order confirmed' : ($i === 1 ? 'Processing your order' : ($i === 2 ? 'Shipped' : 'Delivered successfully')) ?></p>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div> -->
        </div>
    </main>

    <?php include 'includes/footer.php'; ?>
</body>
</html>