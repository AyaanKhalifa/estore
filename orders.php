<?php
session_start();
include 'config.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$user_id = $_SESSION['user_id'];
$stmt = $pdo->prepare("SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC");
$stmt->execute([$user_id]);
$orders = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Orders - Innovex</title>
    <link rel="stylesheet" href="css/orders.css">
    <link rel="stylesheet" href="css/global.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <main class="container">
        <div class="account-header">
            <h1>My Orders</h1>
            <a href="account.php" class="back-link">← Back to Account</a>
        </div>

        <?php if (empty($orders)): ?>
            <div class="empty-state">
                <div class="empty-icon">📦</div>
                <h2>No orders yet</h2>
                <p>Start shopping to see your order history here!</p>
                <a href="products.php" class="btn-primary">Shop Now</a>
            </div>
        <?php else: ?>
            <div class="orders-list">
                <?php foreach ($orders as $order): ?>
                    <div class="order-card">
                        <div class="order-header">
                            <div>
                                <h3>Order #<?= $order['id'] ?></h3>
                                <p class="order-date"><?= date('j M, Y', strtotime($order['created_at'])) ?></p>
                            </div>
                            <div class="order-status <?= $order['status'] ?>">
                                <?= ucfirst($order['status']) ?>
                            </div>
                        </div>
                        
                        <div class="order-summary">
                            <?php
                            $items = $pdo->prepare("
                                SELECT oi.quantity, p.name, p.image, (oi.quantity * oi.price) as subtotal 
                                FROM order_items oi 
                                JOIN products p ON oi.product_id = p.id 
                                WHERE oi.order_id = ?
                            ");
                            $items->execute([$order['id']]);
                            $order_items = $items->fetchAll();
                            ?>
                            
                            <div class="order-items">
                                <?php foreach (array_slice($order_items, 0, 2) as $item): ?>
                                    <div class="order-item">
                                        <img src="images/products/<?= htmlspecialchars($item['image']) ?>" 
                                             alt="<?= htmlspecialchars($item['name']) ?>"
                                             onerror="this.src='https://via.placeholder.com/60x60?text=Product'">
                                        <div>
                                            <h4><?= htmlspecialchars($item['name']) ?></h4>
                                            <p>Qty: <?= $item['quantity'] ?></p>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                                
                                <?php if (count($order_items) > 2): ?>
                                    <p class="more-items">+<?= count($order_items) - 2 ?> more items</p>
                                <?php endif; ?>
                            </div>
                            
                            <div class="order-total">
                                <p>Total: <strong>₹<?= number_format($order['total_amount'], 2, '.', ',') ?></strong></p>
                                <a href="order_details.php?id=<?= $order['id'] ?>" class="view-details">View Details</a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </main>

    <?php include 'includes/footer.php'; ?>
</body>
</html>