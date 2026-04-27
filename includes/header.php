<?php
if (!isset($pdo)) include 'config.php';

// Cart count
$cart_count = 0;
if (!empty($_SESSION['cart']) && is_array($_SESSION['cart'])) {
    $cart_count = array_sum($_SESSION['cart']);
}
?>
<link rel="stylesheet" href="css/header.css">
<header class="modern-header">
    <div class="top-bar">
        <div class="container">
            <span class="welcome-text">Welcome to Innovex — Your Tech Destination 🚀</span>
            <div class="top-links">
                <?php if (isset($_SESSION['user_id'])): ?>
                    <span>Hello, <?= htmlspecialchars($_SESSION['username']) ?>!</span>
                <?php else: ?>
                    <a href="login.php">Sign In</a> or <a href="register.php">Create Account</a>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="main-bar">
        <div class="container">
            <!-- Logo -->
            <a href="index.php" class="logo">
                <img src="images/products/LOGO1.png" alt="Innovex" loading="lazy">
            </a>

            <!-- Smart Search -->
            <form method="GET" action="search.php" class="smart-search">
                <input type="text" name="q" placeholder="🔍 Search for smartphones, laptops, headphones..." 
                       value="<?= htmlspecialchars($_GET['q'] ?? '') ?>"
                       autocomplete="off">
                <button type="submit">Search</button>
            </form>

            <!-- Actions -->
            <div class="header-actions">
                <!-- Account -->
                <div class="user-menu">
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <div class="user-dropdown">
                            <button class="user-btn">
                                <span class="user-icon">👤</span>
                                <span class="user-name"><?= htmlspecialchars($_SESSION['username']) ?></span>
                            </button>
                            <div class="user-menu-content">
                                <a href="account.php"><i>⚙️</i> My Account</a>
                                <a href="orders.php"><i>📦</i> My Orders</a>
                                <!-- Wishlist removed -->
                                <a href="logout.php"><i>🚪</i> Logout</a>
                            </div>
                        </div>
                    <?php else: ?>
                        <a href="login.php" class="auth-btn">👤 Sign In</a>
                    <?php endif; ?>
                </div>

                <!-- Cart -->
                <a href="cart.php" class="cart-btn">
                    <span class="cart-icon">🛒</span>
                    <?php if ($cart_count > 0): ?>
                        <span class="cart-count"><?= $cart_count ?></span>
                    <?php endif; ?>
                </a>
            </div>

            <!-- Mobile Toggle -->
            <button class="mobile-toggle" aria-label="Toggle menu">☰</button>
        </div>
    </div>

    <!-- Mega Navigation (Simplified) -->
    <nav class="mega-nav">
        <div class="container">
            <ul>
                <li><a href="index.php">Home</a></li>
                <li><a href="products.php">All Products</a></li>
                <li><a href="contact.php">Support</a></li>
            </ul>
        </div>
    </nav>
</header>

<!-- Mobile Menu -->
<div class="mobile-nav" id="mobileNav">
    <a href="index.php">Home</a>
    <a href="products.php">Shop</a>
    <a href="contact.php">Support</a>
    <?php if (isset($_SESSION['user_id'])): ?>
        <a href="account.php">My Account</a>
        <a href="orders.php">My Orders</a>
        <a href="logout.php">Logout</a>
    <?php else: ?>
        <a href="login.php">Sign In</a>
    <?php endif; ?>
    <a href="cart.php">Cart (<?= $cart_count ?>)</a>
</div>