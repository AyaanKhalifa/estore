<?php
include 'config.php';

// Validate and get product ID
$product_id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$product_id) {
    header('Location: products.php');
    exit;
}

// Fetch product from DB
$stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
$stmt->execute([$product_id]);
$product = $stmt->fetch();

if (!$product) {
    header('Location: products.php');
    exit;
}

// Handle Add to Cart
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_to_cart'])) {
    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }

    // Check stock
    if ($product['stock'] <= 0) {
        $error = "This product is out of stock.";
    } else {
        if (!isset($_SESSION['cart'][$product_id])) {
            $_SESSION['cart'][$product_id] = 0;
        }
        if ($_SESSION['cart'][$product_id] < $product['stock']) {
            $_SESSION['cart'][$product_id]++;
            $success = "Added to cart!";
        } else {
            $error = "Only {$product['stock']} items available in stock.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($product['name']) ?> - Innovex</title>
    <style>
        /* ---------- Global Reset ---------- */
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Poppins', sans-serif; }
        body { background: #f7f7f7; }

        /* ---------- Header ---------- */
        header { display: flex; justify-content: space-between; align-items: center; background: #111; padding: 15px 40px; color: #fff; }
        header .logo { width: 140px; height: auto; }
        header nav { display: flex; gap: 25px; }
        header nav a { color: #fff; text-decoration: none; font-weight: 500; transition: color 0.3s ease; }
        header nav a:hover { color: #00bcd4; }

        /* ---------- Alerts ---------- */
        .alert { padding: 12px 20px; margin: 20px 0; border-radius: 6px; font-weight: 500; text-align: center; }
        .alert.success { background: #d4edda; color: #155724; }
        .alert.error { background: #f8d7da; color: #721c24; }

        /* ---------- Main Container ---------- */
        .product-detail-container { display: flex; flex-wrap: wrap; gap: 40px; padding: 50px 8%; background: #f7f7f7; }
        .product-image { flex: 1 1 400px; text-align: center; }
        .product-image img { max-width: 100%; height: auto; border-radius: 12px; box-shadow: 0 4px 12px rgba(0,0,0,0.1); }

        .product-info { flex: 1 1 400px; background: #fff; padding: 30px; border-radius: 12px; box-shadow: 0 4px 12px rgba(0,0,0,0.08); }
        .product-info h1 { font-size: 28px; margin-bottom: 15px; color: #222; }
        .price { font-size: 24px; font-weight: bold; color: #00bcd4; margin-bottom: 15px; }
        .stock { margin-bottom: 15px; font-weight: 500; }
        .in-stock { color: #28a745; }
        .out-of-stock { color: #dc3545; }
        .description { font-size: 16px; color: #555; line-height: 1.6; margin-bottom: 20px; }

        /* ---------- Buttons ---------- */
        .add-to-cart-form { margin-bottom: 20px; }
        .btn-add-to-cart { background: #00bcd4; color: #fff; padding: 12px 25px; border: none; border-radius: 6px; font-size: 16px; cursor: pointer; transition: background 0.3s ease, transform 0.2s ease; }
        .btn-add-to-cart:hover { background: #0097a7; transform: scale(1.05); }
        .btn-disabled { background: #ccc; color: #666; padding: 12px 25px; border: none; border-radius: 6px; font-size: 16px; cursor: not-allowed; }
        .btn-back { display: inline-block; margin-top: 10px; text-decoration: none; color: #00bcd4; font-weight: 500; transition: color 0.3s ease; }
        .btn-back:hover { color: #0097a7; }

        /* ---------- Footer ---------- */
        footer { background: #111; color: #ccc; text-align: center; padding: 20px; font-size: 14px; letter-spacing: 0.5px; }

        /* ---------- Responsive ---------- */
        @media (max-width: 768px) {
            .product-detail-container { flex-direction: column; padding: 30px 5%; }
        }
    </style>
</head>
<body>
    <header>
        <img src="images/products/LOGO1.png" alt="Innovex Logo" class="logo">
        <nav>
            <a href="index.php">Home</a>
            <a href="products.php">Products</a>
            <a href="cart.php">Cart</a>
            <?php if (isset($_SESSION['user_id'])): ?>
                <a href="account.php">Account</a>
                <a href="logout.php">Logout</a>
            <?php else: ?>
                <a href="login.php">Login</a>
            <?php endif; ?>
        </nav>
    </header>

    <main class="product-detail-container">
        <?php if (isset($success)): ?>
            <div class="alert success"><?= htmlspecialchars($success) ?></div>
        <?php endif; ?>
        <?php if (isset($error)): ?>
            <div class="alert error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <div class="product-image">
            <img src="images/products/<?= htmlspecialchars($product['image']) ?>" 
                 alt="<?= htmlspecialchars($product['name']) ?>" 
                 onerror="this.src='images/products/LOGO1.png'">
        </div>

        <div class="product-info">
            <h1><?= htmlspecialchars($product['name']) ?></h1>
            <p class="price">₹<?= number_format($product['price'], 2) ?></p>
            <p class="stock">
                <?php if ($product['stock'] > 0): ?>
                    <span class="in-stock">✅ In Stock (<?= $product['stock'] ?> available)</span>
                <?php else: ?>
                    <span class="out-of-stock">❌ Out of Stock</span>
                <?php endif; ?>
            </p>
            <div class="description">
                <?= nl2br(htmlspecialchars($product['description'])) ?>
            </div>

            <form method="POST" class="add-to-cart-form">
                <?php if ($product['stock'] > 0): ?>
                    <button type="submit" name="add_to_cart" class="btn-add-to-cart">➕ Add to Cart</button>
                <?php else: ?>
                    <button type="button" disabled class="btn-disabled">Out of Stock</button>
                <?php endif; ?>
            </form>

            <a href="products.php" class="btn-back">← Back to Products</a>
        </div>
    </main>

    <footer>
        <p>&copy; 2025 Innovex. All rights reserved.</p>
    </footer>
</body>
</html>
