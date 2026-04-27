<?php
include 'config.php';

$order_id = filter_input(INPUT_GET, 'order_id', FILTER_VALIDATE_INT);
if (!$order_id) {
    redirect('index.php', 'Invalid order.');
}

$stmt = $pdo->prepare("SELECT * FROM orders WHERE id = ?");
$stmt->execute([$order_id]);
$order = $stmt->fetch();

if (!$order) {
    redirect('index.php', 'Order not found.');
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Order Confirmed - Innovex</title>
    <style>
        /* ===== Global Reset ===== */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: "Poppins", sans-serif;
        }

        body {
            background: #f9fafc;
            color: #333;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        /* ===== Header ===== */
        header {
            background: #ffffff;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 12px 50px;
        }

        .logo {
            height: 50px;
        }

        nav a {
            text-decoration: none;
            color: #333;
            font-weight: 500;
            margin: 0 15px;
            transition: color 0.3s;
        }

        nav a:hover {
            color: #0078ff;
        }

        /* ===== Success Section ===== */
        .success-page {
            flex: 1;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 40px 15px;
        }

        .success-box {
            background: #ffffff;
            padding: 40px 60px;
            border-radius: 16px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
            text-align: center;
            max-width: 500px;
            width: 100%;
            animation: fadeIn 0.8s ease-in-out;
        }

        .success-box h1 {
            color: #28a745;
            font-size: 2rem;
            margin-bottom: 20px;
        }

        .success-box p {
            margin: 10px 0;
            font-size: 1rem;
        }

        .btn, .btn-outline {
            display: inline-block;
            text-decoration: none;
            padding: 12px 25px;
            border-radius: 8px;
            margin: 15px 8px 0;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .btn {
            background-color: #0078ff;
            color: #fff;
            border: none;
        }

        .btn:hover {
            background-color: #005ec9;
        }

        .btn-outline {
            border: 2px solid #0078ff;
            color: #0078ff;
            background: transparent;
        }

        .btn-outline:hover {
            background-color: #0078ff;
            color: #fff;
        }

        /* ===== Footer ===== */
        footer {
            text-align: center;
            padding: 15px;
            background: #f1f3f5;
            font-size: 0.9rem;
            color: #555;
        }

        /* ===== Animation ===== */
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* ===== Responsive ===== */
        @media (max-width: 600px) {
            header {
                flex-direction: column;
                text-align: center;
                padding: 15px;
            }

            nav {
                margin-top: 10px;
            }

            .success-box {
                padding: 25px;
            }

            .success-box h1 {
                font-size: 1.6rem;
            }

            .btn, .btn-outline {
                display: block;
                width: 100%;
                margin: 10px 0;
            }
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
            <a href="account.php">Account</a>
        </nav>
    </header>

    <main class="success-page">
        <div class="success-box">
            <h1>🎉 Order Confirmed!</h1>
            <p><strong>Order ID:</strong> #<?= htmlspecialchars($order_id) ?></p>
            <p><strong>Total Amount:</strong> ₹<?= number_format($order['total_amount'], 2) ?></p>
            <p><strong>Status:</strong> <?= ucfirst(htmlspecialchars($order['status'])) ?></p>
            <p>We’ll notify you once your order is shipped.</p>
            <a href="products.php" class="btn">Continue Shopping</a>
            <a href="account.php" class="btn-outline">View Order History</a>
        </div>
    </main>

    <footer>
        <p>&copy; 2025 Innovex. All rights reserved.</p>
    </footer>
</body>
</html>
