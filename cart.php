<?php
session_start();
include 'config.php';

// Initialize cart if not exists
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Add to cart
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'add') {
    $product_id = filter_input(INPUT_POST, 'product_id', FILTER_VALIDATE_INT);
    if ($product_id) {
        $stmt = $pdo->prepare("SELECT id, stock FROM products WHERE id = ?");
        $stmt->execute([$product_id]);
        $product = $stmt->fetch();

        if ($product) {
            if (!isset($_SESSION['cart'][$product_id])) {
                $_SESSION['cart'][$product_id] = 0;
            }
            if ($_SESSION['cart'][$product_id] < $product['stock']) {
                $_SESSION['cart'][$product_id]++;
                $success = "Product added to cart!";
            } else {
                $error = "Only {$product['stock']} items available in stock.";
            }
        }
    }
}

// Update quantity
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'update') {
    $product_id = filter_input(INPUT_POST, 'product_id', FILTER_VALIDATE_INT);
    $quantity = max(0, filter_input(INPUT_POST, 'quantity', FILTER_VALIDATE_INT));
    
    if ($quantity == 0) {
        unset($_SESSION['cart'][$product_id]);
    } else {
        $stmt = $pdo->prepare("SELECT stock FROM products WHERE id = ?");
        $stmt->execute([$product_id]);
        $product = $stmt->fetch();
        
        if ($product && $quantity <= $product['stock']) {
            $_SESSION['cart'][$product_id] = $quantity;
        } else {
            $error = "Not enough stock available.";
        }
    }
}

// Remove item
if (isset($_GET['remove'])) {
    $id = filter_input(INPUT_GET, 'remove', FILTER_VALIDATE_INT);
    if ($id && isset($_SESSION['cart'][$id])) {
        unset($_SESSION['cart'][$id]);
        $success = "Item removed from cart.";
    }
}

// Calculate totals
$cart_items = [];
$subtotal = 0;
$shipping = 0;
$total = 0;

if (!empty($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $product_id => $quantity) {
        $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
        $stmt->execute([$product_id]);
        $product = $stmt->fetch();
        
        if ($product) {
            $item_total = $product['price'] * $quantity;
            $subtotal += $item_total;
            $cart_items[] = [
                'id' => $product_id,
                'name' => $product['name'],
                'price' => $product['price'],
                'quantity' => $quantity,
                'total' => $item_total,
                'image' => $product['image'],
                'stock' => $product['stock']
            ];
        }
    }
    
    // Free shipping over ₹499
    $shipping = ($subtotal >= 499) ? 0 : 40;
    $total = $subtotal + $shipping;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shopping Cart - Innovex</title>
    <style>
        /* ================================
           INNOVEX CART PAGE STYLE
           ================================ */

        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f8f9fc;
            color: #222;
            margin: 0;
            padding: 0;
        }

        .container {
            width: 90%;
            max-width: 1200px;
            margin: 40px auto;
        }

        /* Header */
        .cart-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            margin-bottom: 20px;
        }

        .cart-header h1 {
            font-size: 2rem;
            color: #222;
        }

        .continue-shopping {
            color: #007bff;
            text-decoration: none;
            font-weight: 500;
        }

        .continue-shopping:hover {
            text-decoration: underline;
        }

        /* Alerts */
        .alert {
            padding: 12px 20px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-weight: 500;
        }

        .alert.success {
            background-color: #e7f8ed;
            border: 1px solid #b5e3c3;
            color: #0b9444;
        }

        .alert.error {
            background-color: #fdecea;
            border: 1px solid #f5c6cb;
            color: #b71c1c;
        }

        /* Empty Cart */
        .empty-cart {
            text-align: center;
            padding: 60px 20px;
            background: #fff;
            border-radius: 16px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }

        .empty-cart .empty-icon {
            font-size: 4rem;
        }

        .empty-cart h2 {
            font-size: 1.8rem;
            margin-top: 10px;
        }

        .empty-cart p {
            color: #555;
            margin: 10px 0 20px;
        }

        .btn-primary {
            background-color: #007bff;
            color: white;
            padding: 10px 24px;
            border-radius: 8px;
            text-decoration: none;
            transition: 0.3s;
        }

        .btn-primary:hover {
            background-color: #0056d2;
        }

        /* Cart Layout */
        .cart-layout {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 30px;
            align-items: start;
        }

        .cart-table {
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
            overflow: hidden;
        }

        .cart-header-row,
        .cart-item-row {
            display: grid;
            grid-template-columns: 2.2fr 1fr 1fr 1fr 1fr;
            padding: 15px 20px;
            align-items: center;
        }

        .cart-header-row {
            background: #f1f3f8;
            font-weight: 600;
            border-bottom: 1px solid #ddd;
        }

        .cart-item-row:not(:last-child) {
            border-bottom: 1px solid #eee;
        }

        .product-info {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .product-info img {
            width: 60px;
            height: 60px;
            border-radius: 8px;
            object-fit: cover;
            border: 1px solid #eee;
        }

        .product-info h3 {
            font-size: 1rem;
            margin: 0;
            color: #333;
        }

        .stock-status {
            font-size: 0.85rem;
            color: #d32f2f;
        }

        .price, .total {
            font-weight: 600;
            color: #111;
        }

        .quantity-form {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .quantity-input {
            width: 60px;
            padding: 5px;
            text-align: center;
            border: 1px solid #ccc;
            border-radius: 6px;
            outline: none;
            font-weight: 500;
        }

        .quantity-input:focus {
            border-color: #007bff;
        }

        .update-btn {
            background: #007bff;
            color: white;
            padding: 5px 10px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            transition: 0.3s;
            font-size: 0.9rem;
        }

        .update-btn:hover {
            background: #0056d2;
        }

        .remove-btn {
            color: #ff4d4d;
            text-decoration: none;
            font-weight: 500;
            transition: 0.3s;
        }

        .remove-btn:hover {
            color: #d32f2f;
            text-decoration: underline;
        }

        /* Order Summary */
        .order-summary {
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
            padding: 20px 25px;
            position: sticky;
            top: 20px;
        }

        .order-summary h2 {
            font-size: 1.4rem;
            margin-bottom: 15px;
        }

        .summary-item {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
            color: #555;
        }

        .summary-divider {
            height: 1px;
            background: #eee;
            margin: 15px 0;
        }

        .summary-total {
            display: flex;
            justify-content: space-between;
            font-weight: 700;
            font-size: 1.1rem;
            color: #111;
        }

        .checkout-btn {
            display: block;
            background-color: #28a745;
            color: white;
            text-align: center;
            padding: 12px 0;
            border-radius: 8px;
            text-decoration: none;
            margin-top: 20px;
            transition: 0.3s;
            font-weight: 600;
        }

        .checkout-btn:hover {
            background-color: #1e7e34;
        }

        .secure-checkout {
            margin-top: 15px;
            font-size: 0.9rem;
            text-align: center;
            color: #777;
        }

        /* Responsive */
        @media (max-width: 900px) {
            .cart-layout {
                grid-template-columns: 1fr;
            }
            .cart-header-row, .cart-item-row {
                grid-template-columns: 1.8fr 1fr 1fr;
            }
            .order-summary {
                position: relative;
                top: 0;
            }
        }

        @media (max-width: 600px) {
            .product-info img {
                width: 50px;
                height: 50px;
            }
            .cart-header h1 {
                font-size: 1.5rem;
            }
            .checkout-btn {
                padding: 10px;
            }
        }
    </style>
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <main class="container">
        <div class="cart-header">
            <h1>Shopping Cart</h1>
            <a href="products.php" class="continue-shopping">← Continue Shopping</a>
        </div>

        <?php if (isset($success)): ?>
            <div class="alert success"><?= htmlspecialchars($success) ?></div>
        <?php endif; ?>
        <?php if (isset($error)): ?>
            <div class="alert error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <?php if (empty($cart_items)): ?>
            <div class="empty-cart">
                <div class="empty-icon">🛒</div>
                <h2>Your cart is empty</h2>
                <p>Add some products to your cart!</p>
                <a href="products.php" class="btn-primary">Shop Now</a>
            </div>
        <?php else: ?>
            <div class="cart-layout">
                <div class="cart-items">
                    <div class="cart-table">
                        <div class="cart-header-row">
                            <div class="cart-col">Product</div>
                            <div class="cart-col">Price</div>
                            <div class="cart-col">Quantity</div>
                            <div class="cart-col">Total</div>
                            <div class="cart-col">Action</div>
                        </div>
                        <?php foreach ($cart_items as $item): ?>
                            <div class="cart-item-row">
                                <div class="cart-col product-info">
                                    <img src="images/products/<?= htmlspecialchars($item['image']) ?>" alt="<?= htmlspecialchars($item['name']) ?>" onerror="this.src='https://via.placeholder.com/60x60?text=Product'">
                                    <div>
                                        <h3><?= htmlspecialchars($item['name']) ?></h3>
                                        <p class="stock-status">
                                            <?php if ($item['quantity'] >= $item['stock']): ?>
                                                <span class="low-stock">Only <?= $item['stock'] ?> left!</span>
                                            <?php endif; ?>
                                        </p>
                                    </div>
                                </div>
                                <div class="cart-col price">₹<?= number_format($item['price'], 2, '.', ',') ?></div>
                                <div class="cart-col quantity">
                                    <form method="POST" class="quantity-form">
                                        <input type="hidden" name="action" value="update">
                                        <input type="hidden" name="product_id" value="<?= $item['id'] ?>">
                                        <input type="number" name="quantity" value="<?= $item['quantity'] ?>" min="1" max="<?= $item['stock'] ?>" class="quantity-input">
                                        <button type="submit" class="update-btn">Update</button>
                                    </form>
                                </div>
                                <div class="cart-col total">₹<?= number_format($item['total'], 2, '.', ',') ?></div>
                                <div class="cart-col action">
                                    <a href="?remove=<?= $item['id'] ?>" class="remove-btn" onclick="return confirm('Remove this item?')">Remove</a>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div class="order-summary">
                    <h2>Order Summary</h2>
                    <div class="summary-item">
                        <span>Subtotal</span>
                        <span>₹<?= number_format($subtotal, 2, '.', ',') ?></span>
                    </div>
                    <div class="summary-item">
                        <span>Shipping</span>
                        <span>
                            <?php if ($shipping == 0): ?>
                                FREE (Order over ₹499)
                            <?php else: ?>
                                ₹<?= number_format($shipping, 2, '.', ',') ?>
                            <?php endif; ?>
                        </span>
                    </div>
                    <div class="summary-divider"></div>
                    <div class="summary-total">
                        <span>Total</span>
                        <span class="total-amount">₹<?= number_format($total, 2, '.', ',') ?></span>
                    </div>

                    <?php if (isset($_SESSION['user_id'])): ?>
                        <a href="checkout.php" class="checkout-btn">Proceed to Checkout</a>
                    <?php else: ?>
                        <a href="login.php" class="checkout-btn">Login to Checkout</a>
                    <?php endif; ?>

                    <div class="secure-checkout">
                        <span>🔒 Secure Checkout</span>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </main>

    <?php include 'includes/footer.php'; ?>
</body>
</html>
