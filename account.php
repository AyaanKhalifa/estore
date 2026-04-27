<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}
include 'config.php';

$user_id = $_SESSION['user_id'];

// Fetch user details
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();

if (!$user) {
    header('Location: login.php');
    exit;
}

// Fetch orders + one product image per order (safe for only_full_group_by)
$stmt = $pdo->prepare("
    SELECT 
        o.id,
        o.total_amount,
        o.status,
        o.created_at,
        (SELECT p.image 
         FROM order_items oi 
         JOIN products p ON oi.product_id = p.id 
         WHERE oi.order_id = o.id 
         LIMIT 1) AS product_image
    FROM orders o
    WHERE o.user_id = ?
    ORDER BY o.created_at DESC
");
$stmt->execute([$user_id]);
$orders = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Account - Innovex</title>
    <link rel="stylesheet" href="css/global.css">
    <link rel="stylesheet" href="css/account.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <main class="container">
        <div class="account-header">
            <h1>Welcome, <?= htmlspecialchars($user['username']) ?>!</h1>
        </div>

        <section class="order-history-section">
            <h2>Order History</h2>
            <?php if (empty($orders)): ?>
                <div class="no-orders">
                    <p>You haven't placed any orders yet.</p>
                    <a href="products.php" class="btn-primary">Start Shopping</a>
                </div>
            <?php else: ?>
                <div class="orders-grid">
                    <?php foreach ($orders as $order): ?>
                        <div class="order-card">
                            <div class="order-header">
                                <h3>Order #<?= htmlspecialchars($order['id']) ?></h3>
                                <span class="order-date"><?= date('j M, Y', strtotime($order['created_at'])) ?></span>
                            </div>

                            <!-- Product Image -->
                            <div class="order-product-image">
                                <?php if (!empty($order['product_image'])): ?>
                                    <img src="images/products/<?= htmlspecialchars($order['product_image']) ?>" 
                                         alt="Product image">
                                <?php else: ?>
                                    <div class="placeholder-image">–</div>
                                <?php endif; ?>
                            </div>

                            <div class="order-details">
                                <p class="order-amount">Total: <strong>₹<?= number_format($order['total_amount'], 2, '.', ',') ?></strong></p>
                                <span class="order-status <?= htmlspecialchars($order['status']) ?>">
                                    <?= ucfirst(htmlspecialchars($order['status'])) ?>
                                </span>
                            </div>
                            <a href="order_details.php?id=<?= $order['id'] ?>" class="view-order-btn">View Details</a>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </section>
    </main>

    <?php include 'includes/footer.php'; ?>
</body>
</html>