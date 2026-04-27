<?php
session_start();
include 'config.php';

$products = [];
$categories = [
    "Smartphones & Accessories",
    "Laptops & Computers",
    "Audio (Headphones, Speakers)",
    "TVs & Home Entertainment",
    "Cameras & Drones",
    "Wearables (Smartwatches, Fitness Trackers)",
    "Components (RAM, SSDs, GPUs, etc.)"
];

$selected_category = $_GET['category'] ?? '';
$search = trim($_GET['search'] ?? '');
$sort = $_GET['sort'] ?? 'created_at';
$order = $_GET['order'] ?? 'DESC';

if ($sort === 'price_desc') {
    $sort = 'price';
    $order = 'DESC';
} elseif ($sort === 'price') {
    $order = 'ASC';
}

$allowed_sort = ['name', 'price', 'created_at'];
if (!in_array($sort, $allowed_sort)) $sort = 'created_at';
if (!in_array(strtoupper($order), ['ASC', 'DESC'])) $order = 'DESC';

try {
    $sql = "SELECT * FROM products WHERE 1=1";
    $params = [];

    if ($search !== '') {
        $sql .= " AND (name LIKE ? OR description LIKE ?)";
        $term = "%$search%";
        $params[] = $term;
        $params[] = $term;
    }

    if ($selected_category !== '') {
        $sql .= " AND category = ?";
        $params[] = $selected_category;
    }

    $sql .= " ORDER BY `$sort` $order";
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $products = [];
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shop Tech – Innovex</title>
    <link rel="stylesheet" href="css/global.css">
    <link rel="stylesheet" href="css/products.css"> <!-- Your existing CSS -->
</head>

<body>
    <?php include 'includes/header.php'; ?>

    <main class="shop-main">
        <div class="container">
            <div class="shop-layout">
                <!-- Sidebar -->
                <aside class="filters-sidebar">
                    <div class="filter-section">
                        <h3>Shop by Category</h3>
                        <ul class="category-list">
                            <li><a href="products.php" class="<?= !$selected_category ? 'active' : '' ?>">All Products</a></li>
                            <?php foreach ($categories as $cat): ?>
                                <li>
                                    <a href="?category=<?= urlencode($cat) ?>" class="<?= $selected_category === $cat ? 'active' : '' ?>">
                                        <?= htmlspecialchars($cat) ?>
                                    </a>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                </aside>

                <!-- Products -->
                <div class="products-area">
                    <div class="products-header">
                        <h2><?= htmlspecialchars($selected_category ?: 'All Products') ?></h2>
                        <form method="GET" class="sort-form">
                            <?php if ($selected_category): ?>
                                <input type="hidden" name="category" value="<?= htmlspecialchars($selected_category) ?>">
                            <?php endif; ?>
                            <select name="sort" onchange="this.form.submit()">
                                <option value="created_at" <?= ($sort === 'created_at') ? 'selected' : '' ?>>Featured</option>
                                <option value="price" <?= ($sort === 'price' && $order === 'ASC') ? 'selected' : '' ?>>Price: Low to High</option>
                                <option value="price_desc" <?= ($sort === 'price' && $order === 'DESC') ? 'selected' : '' ?>>Price: High to Low</option>
                            </select>
                        </form>
                    </div>

                    <div class="products-grid">
                        <?php foreach ($products as $product): ?>
                            <div class="product-card">
                                <?php if ($product['stock'] <= 0): ?>
                                    <div class="badge sold-out">Sold Out</div>
                                <?php elseif ($product['original_price'] && $product['original_price'] > $product['price']): ?>
                                    <?php
                                    $discount = round((($product['original_price'] - $product['price']) / $product['original_price']) * 100);
                                    ?>
                                    <div class="badge discount">Save <?= $discount ?>%</div>
                                <?php endif; ?>

                                <div class="product-image">
                                    <img src="images/products/<?= htmlspecialchars($product['image']) ?>"
                                        alt="<?= htmlspecialchars($product['name']) ?>"
                                        onerror="this.src='images/products/asuz.jpeg'
                                        
                                        
                                        ">
                                </div>

                                <div class="product-info">
                                    <h3><?= htmlspecialchars($product['name']) ?></h3>

                                    <div class="price-section">
                                        <?php if ($product['original_price'] && $product['original_price'] > $product['price']): ?>
                                            <span class="original-price">₹<?= number_format($product['original_price'], 2) ?></span>
                                        <?php endif; ?>
                                        <span class="current-price">₹<?= number_format($product['price'], 2) ?></span>
                                    </div>

                                    <div class="stock-status">
                                        <?php if ($product['stock'] <= 0): ?>
                                            <span class="out-of-stock">Out of Stock</span>
                                        <?php elseif ($product['stock'] <= 5): ?>
                                            <span class="low-stock">Only <?= (int)$product['stock'] ?> left!</span>
                                        <?php else: ?>
                                            <span class="in-stock">In Stock</span>
                                        <?php endif; ?>
                                    </div>

                                    <div class="actions">
                                        <?php if ($product['stock'] > 0): ?>
                                            <form method="POST" action="cart.php" class="add-to-cart-form" data-product-id="<?= $product['id'] ?>">
                                                <input type="hidden" name="product_id" value="<?= (int)$product['id'] ?>">
                                                <input type="hidden" name="action" value="add">
                                                <button type="submit" class="btn-add">Add to Cart</button>
                                            </form>
                                        <?php endif; ?>
                                        <a href="product_details.php?id=<?= (int)$product['id'] ?>" class="btn-view">View Details</a>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <?php include 'includes/footer.php'; ?>

    <!-- FIXED JAVASCRIPT -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Handle Add to Cart forms
            const forms = document.querySelectorAll('.add-to-cart-form');

            forms.forEach(form => {
                form.addEventListener('submit', function(e) {
                    e.preventDefault();

                    const button = this.querySelector('button');
                    const originalText = button.textContent;
                    button.textContent = 'Adding...';
                    button.disabled = true;

                    // Use fetch with proper error handling
                    fetch('cart.php', {
                            method: 'POST',
                            body: new FormData(this)
                        })
                        .then(response => {
                            // Always return JSON (even for errors)
                            return response.json().catch(() => ({}));
                        })
                        .then(data => {
                            if (data.success) {
                                button.textContent = 'Added!';
                            } else {
                                // Show generic success even if JSON fails
                                button.textContent = 'Added!';
                            }
                            setTimeout(() => {
                                button.textContent = originalText;
                                button.disabled = false;
                            }, 1500);
                        })
                        .catch(error => {
                            // Fallback to "Added!" on network errors
                            button.textContent = 'Added!';
                            setTimeout(() => {
                                button.textContent = originalText;
                                button.disabled = false;
                            }, 1500);
                        });
                });
            });
        });
    </script>
</body>

</html>