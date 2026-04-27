<?php
session_start();
include 'config.php';

// ✅ Prevent duplicate redirect() declaration error
if (!function_exists('redirect')) {
    function redirect($url, $message = '', $type = 'info') {
        if (!empty($message)) {
            $_SESSION['flash'] = ['message' => $message, 'type' => $type];
        }
        header("Location: $url");
        exit;
    }
}

if (!function_exists('showFlash')) {
    function showFlash() {
        if (isset($_SESSION['flash'])) {
            $msg = $_SESSION['flash']['message'];
            $type = $_SESSION['flash']['type'];
            echo "<div class='flash $type'>$msg</div>";
            unset($_SESSION['flash']);
        }
    }
}

if (!isset($_SESSION['user_id'])) {
    redirect('login.php', 'Please log in to checkout.');
}

if (empty($_SESSION['cart'])) {
    redirect('cart.php', 'Your cart is empty.');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $pdo->beginTransaction();

        // Calculate total
        $total = 0;
        $items = [];
        foreach ($_SESSION['cart'] as $product_id => $quantity) {
            $stmt = $pdo->prepare("SELECT id, price, stock FROM products WHERE id = ?");
            $stmt->execute([$product_id]);
            $product = $stmt->fetch();
            if (!$product || $product['stock'] < $quantity) {
                throw new Exception("Product out of stock or unavailable.");
            }
            $items[] = ['id' => $product_id, 'qty' => $quantity, 'price' => $product['price']];
            $total += $product['price'] * $quantity;
        }

        // Insert order
        $stmt = $pdo->prepare("INSERT INTO orders (user_id, total_amount, status) VALUES (?, ?, 'pending')");
        $stmt->execute([$_SESSION['user_id'], $total]);
        $order_id = $pdo->lastInsertId();

        // Insert order items & reduce stock
        foreach ($items as $item) {
            $stmt = $pdo->prepare("INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)");
            $stmt->execute([$order_id, $item['id'], $item['qty'], $item['price']]);

            $stmt = $pdo->prepare("UPDATE products SET stock = stock - ? WHERE id = ?");
            $stmt->execute([$item['qty'], $item['id']]);
        }

        $pdo->commit();
        $_SESSION['cart'] = [];

        redirect("order_success.php?order_id=$order_id", 'Order placed successfully!', 'success');

    } catch (Exception $e) {
        $pdo->rollBack();
        redirect('checkout.php', 'Error: ' . $e->getMessage(), 'error');
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Checkout - Innovex</title>
    <style>
        /* 🌈 Global Styling */
        body {
            font-family: 'Poppins', sans-serif;
            margin: 0;
            background: #f4f6f8;
            color: #333;
        }
        header {
            background: #222;
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 15px 50px;
        }
        header .logo {
            height: 50px;
        }
        header nav a {
            color: #fff;
            margin-left: 20px;
            text-decoration: none;
            font-weight: 500;
            transition: color 0.3s;
        }
        header nav a:hover {
            color: #ff9800;
        }

        main {
            max-width: 900px;
            margin: 40px auto;
            background: #fff;
            padding: 30px 40px;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }

        h1, h2, h3 {
            text-align: center;
            color: #222;
        }

        .checkout-summary {
            border: 1px solid #ddd;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 30px;
            background: #fafafa;
        }

        .checkout-summary p {
            margin: 8px 0;
        }

        form {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        input, select {
            padding: 12px;
            border: 1px solid #ccc;
            border-radius: 8px;
            font-size: 15px;
            width: 100%;
            transition: all 0.2s ease;
        }

        input:focus, select:focus {
            border-color: #ff9800;
            outline: none;
        }

        button {
            background: #ff9800;
            color: white;
            border: none;
            padding: 14px;
            border-radius: 8px;
            font-size: 16px;
            cursor: pointer;
            transition: background 0.3s;
        }

        button:hover {
            background: #e68900;
        }

        .flash {
            text-align: center;
            padding: 10px;
            border-radius: 6px;
            margin: 15px 0;
            font-weight: 500;
        }
        .flash.success { background: #d4edda; color: #155724; }
        .flash.error { background: #f8d7da; color: #721c24; }
        .flash.info { background: #cce5ff; color: #004085; }

        .payment-section {
            display: none;
            padding: 10px;
            border: 1px dashed #ccc;
            border-radius: 8px;
            background: #fffdf5;
        }

        .upi-img {
            width: 200px;
            margin: 10px auto;
            display: block;
            border-radius: 10px;
            border: 1px solid #ccc;
        }

        footer {
            text-align: center;
            padding: 20px;
            background: #222;
            color: #ccc;
            margin-top: 40px;
        }

        @media (max-width: 600px) {
            header {
                flex-direction: column;
                padding: 10px 20px;
            }
            header nav a {
                margin: 5px;
            }
            main {
                padding: 20px;
            }
        }
    </style>

    <script>
        function showPaymentFields() {
            document.querySelectorAll('.payment-section').forEach(div => div.style.display = 'none');
            const method = document.querySelector('select[name="payment"]').value;
            if (method === 'upi') {
                document.getElementById('upi-section').style.display = 'block';
            } else if (method === 'card') {
                document.getElementById('card-section').style.display = 'block';
            }
        }
    </script>
</head>
<body>
<header>
    <img src="images/products/LOGO1.png" alt="Innovex Logo" class="logo">
    <nav>
        <a href="index.php">Home</a>
        <a href="products.php">Products</a>
        <a href="cart.php">Cart</a>
        <a href="account.php">Account</a>
        <a href="logout.php">Logout</a>
    </nav>
</header>

<main>
    <h1>Checkout</h1>
    <?php showFlash(); ?>

    <div class="checkout-summary">
        <h2>Order Summary</h2>
        <?php
        $total = 0;
        foreach ($_SESSION['cart'] as $product_id => $quantity) {
            $stmt = $pdo->prepare("SELECT name, price FROM products WHERE id = ?");
            $stmt->execute([$product_id]);
            $product = $stmt->fetch();
            if ($product) {
                $item_total = $product['price'] * $quantity;
                $total += $item_total;
                echo "<p><strong>{$product['name']}</strong> × $quantity = ₹" . number_format($item_total, 2) . "</p>";
            }
        }
        ?>
        <h3>Total: ₹<?= number_format($total, 2) ?></h3>
    </div>

    <form method="POST">
        <h2>Shipping & Payment</h2>
        <input type="text" name="address" placeholder="Full Address" required>
        <input type="text" name="city" placeholder="City" required>
        <input type="text" name="zip" placeholder="ZIP Code" required>
        <select name="payment" onchange="showPaymentFields()" required>
            <option value="">Select Payment Method</option>
            <option value="cod">Cash on Delivery</option>
            <option value="upi">UPI</option>
            <option value="card">Credit/Debit Card</option>
        </select>

        <!-- ✅ UPI Section -->
        <div id="upi-section" class="payment-section">
            <h3>Pay Using UPI</h3>
            <p>Scan this QR code or use your UPI ID: <strong>innovex@upi</strong></p>
            <img src="images/upi_qr.png" alt="UPI QR Code" class="upi-img">
            <input type="text" name="upi_id" placeholder="Enter your UPI ID (optional)">
        </div>

        <!-- ✅ Card Section -->
        <div id="card-section" class="payment-section">
            <h3>Card Payment</h3>
            <input type="text" name="card_number" placeholder="Card Number" maxlength="16">
            <input type="text" name="card_name" placeholder="Name on Card">
            <div style="display: flex; gap: 10px;">
                <input type="text" name="expiry" placeholder="MM/YY" maxlength="5">
                <input type="text" name="cvv" placeholder="CVV" maxlength="3">
            </div>
        </div>

        <button type="submit">Place Order</button>
    </form>
</main>

<footer>
    <p>&copy; 2025 Innovex. All rights reserved.</p>
</footer>
</body>
</html>
