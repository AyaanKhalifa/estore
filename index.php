<?php include 'config.php'; ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Innovex - Home</title>
    <link rel="stylesheet" href="css/global.css">
    <link rel="stylesheet" href="css/index.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <main class="container">
        <section class="hero">
            <h1>Welcome to Innovex</h1>
            <p>Discover the latest in tech, gadgets, and electronics.</p>
            <a href="products.php" class="btn">Shop Now</a>
        </section>

        <h2>Featured Products</h2>
        <div class="products-grid">
            <?php
            try {
                $stmt = $pdo->query("SELECT id, name, price, image FROM products ORDER BY created_at DESC LIMIT 4");
                $products = $stmt->fetchAll();

                if (empty($products)) {
                    echo '<p class="no-products">No products available at the moment.</p>';
                } else {
                    foreach ($products as $product):
                        $imgSrc = !empty($product['image']) ? htmlspecialchars($product['image']) : 'LOGO1.png';
                        $imgAlt = htmlspecialchars($product['name'] ?? 'Product');
                        $price = number_format((float)($product['price'] ?? 0), 2, '.', ',');
                        ?>
                        <div class="product-item">
                            <img src="images/products/<?= $imgSrc ?>" 
                                 alt="<?= $imgAlt ?>"
                                 onerror="this.onerror=null; this.src='images/products/LOGO1.png';">
                            <h3><?= $imgAlt ?></h3>
                            <p class="price">₹<?= $price ?></p>
                            <a href="product_details.php?id=<?= (int)$product['id'] ?>" class="btn-view">View Details</a>
                        </div>
                    <?php endforeach;
                }
            } catch (Exception $e) {
                echo '<p class="error">Unable to load featured products. Please try again later.</p>';
                // Log error in production: error_log($e->getMessage());
            }
            ?>
        </div>
    </main>

    <?php include 'includes/footer.php'; ?>
</body>
</html>