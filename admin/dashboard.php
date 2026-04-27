<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header('Location: ../login.php');
    exit;
}
include '../config.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard - Innovex</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* ====== CSS Start ====== */
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f5f7fa;
            color: #333;
        }

        header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            background-color: #1f2937;
            padding: 15px 30px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }

        header .logo {
            height: 50px;
        }

        header nav a {
            color: #f5f7fa;
            text-decoration: none;
            margin-left: 25px;
            font-weight: 500;
            transition: color 0.3s ease;
        }

        header nav a i {
            margin-right: 8px;
        }

        header nav a:hover {
            color: #38bdf8;
        }

        main {
            max-width: 1200px;
            margin: 30px auto;
            padding: 0 20px;
        }

        main h1 {
            font-size: 2.2em;
            margin-bottom: 30px;
            color: #111827;
            text-align: center;
        }

        .stats {
            display: flex;
            justify-content: space-around;
            flex-wrap: wrap;
            gap: 20px;
        }

        .stat-box {
            background: linear-gradient(135deg, #ffffff, #e0f2fe);
            flex: 1 1 250px;
            min-width: 200px;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 6px 15px rgba(0,0,0,0.1);
            text-align: center;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .stat-box:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 25px rgba(0,0,0,0.15);
        }

        .stat-box h3 {
            font-size: 1.3em;
            margin-bottom: 10px;
            color: #111827;
        }

        .stat-box p {
            font-size: 2em;
            font-weight: bold;
            color: #3b82f6;
            margin: 0;
        }

        footer {
            background-color: #1f2937;
            color: #f5f7fa;
            text-align: center;
            padding: 15px 0;
            margin-top: 50px;
            font-size: 0.9em;
        }

        @media (max-width: 768px) {
            .stats {
                flex-direction: column;
                align-items: center;
            }

            header {
                flex-direction: column;
                align-items: flex-start;
            }

            header nav {
                margin-top: 10px;
            }

            header nav a {
                margin-left: 0;
                margin-right: 15px;
            }
        }
        /* ====== CSS End ====== */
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
        <h1>Admin Dashboard</h1>
        <div class="stats">
            <div class="stat-box">
                <h3><i class="fas fa-boxes"></i> Products</h3>
                <?php
                $stmt = $pdo->query("SELECT COUNT(*) FROM products");
                echo "<p>" . $stmt->fetchColumn() . "</p>";
                ?>
            </div>
            <div class="stat-box">
                <h3><i class="fas fa-users"></i> Users</h3>
                <?php
                $stmt = $pdo->query("SELECT COUNT(*) FROM users");
                echo "<p>" . $stmt->fetchColumn() . "</p>";
                ?>
            </div>
            <div class="stat-box">
                <h3><i class="fas fa-shopping-cart"></i> Orders</h3>
                <?php
                $stmt = $pdo->query("SELECT COUNT(*) FROM orders");
                echo "<p>" . $stmt->fetchColumn() . "</p>";
                ?>
            </div>
        </div>
    </main>

    <footer>
        <p>&copy; 2025 Innovex Admin Panel</p>
    </footer>
</body>
</html>
