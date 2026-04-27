<?php
include 'config.php';

$query = trim($_GET['q'] ?? '');
$products = [];

if ($query) {
    $stmt = $pdo->prepare("SELECT * FROM products WHERE name LIKE ? OR description LIKE ?");
    $searchTerm = "%$query%";
    $stmt->execute([$searchTerm, $searchTerm]);
    $products = $stmt->fetchAll();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Search Results - Innovex</title>
    <style>
        /* ---------- Global Reset ---------- */
        * {
          margin: 0;
          padding: 0;
          box-sizing: border-box;
          font-family: 'Poppins', sans-serif;
        }

        /* ---------- Header ---------- */
        header {
          display: flex;
          justify-content: space-between;
          align-items: center;
          background: #111;
          padding: 15px 40px;
          color: #fff;
        }

        header .logo {
          width: 140px;
          height: auto;
        }

        header nav {
          display: flex;
          gap: 25px;
        }

        header nav a {
          color: #fff;
          text-decoration: none;
          font-weight: 500;
          transition: color 0.3s ease;
        }

        header nav a:hover {
          color: #00bcd4;
        }

        /* ---------- Main ---------- */
        main {
          padding: 50px 8%;
          background: #f7f7f7;
          min-height: 80vh;
        }

        main h1 {
          font-size: 28px;
          margin-bottom: 25px;
          color: #222;
          text-align: center;
        }

        /* ---------- No Results Message ---------- */
        main p {
          text-align: center;
          color: #555;
          font-size: 18px;
          margin-top: 20px;
        }

        /* ---------- Product Grid ---------- */
        .products-grid {
          display: grid;
          grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
          gap: 25px;
          margin-top: 30px;
        }

        /* ---------- Product Item ---------- */
        .product-item {
          background: #fff;
          border-radius: 12px;
          box-shadow: 0 4px 10px rgba(0, 0, 0, 0.08);
          padding: 15px;
          text-align: center;
          transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .product-item:hover {
          transform: translateY(-6px);
          box-shadow: 0 8px 18px rgba(0, 0, 0, 0.15);
        }

        .product-item img {
          width: 100%;
          height: 220px;
          object-fit: contain;
          margin-bottom: 12px;
        }

        .product-item h3 {
          font-size: 18px;
          color: #222;
          margin-bottom: 8px;
          font-weight: 600;
        }

        .price {
          color: #00bcd4;
          font-size: 17px;
          font-weight: bold;
          margin-bottom: 12px;
        }

        /* ---------- Buttons ---------- */
        .btn-view {
          display: inline-block;
          background: #00bcd4;
          color: #fff;
          padding: 10px 20px;
          border-radius: 6px;
          text-decoration: none;
          font-weight: 500;
          transition: background 0.3s ease, transform 0.2s ease;
        }

        .btn-view:hover {
          background: #0097a7;
          transform: scale(1.05);
        }

        /* ---------- Footer ---------- */
        footer {
          background: #111;
          color: #ccc;
          text-align: center;
          padding: 20px;
          font-size: 14px;
          letter-spacing: 0.5px;
        }

        /* ---------- Responsive Design ---------- */
        @media (max-width: 768px) {
          header {
            flex-direction: column;
            align-items: flex-start;
            padding: 20px;
          }

          header nav {
            flex-wrap: wrap;
            gap: 15px;
            margin-top: 10px;
          }

          main {
            padding: 30px 5%;
          }

          .product-item img {
            height: 180px;
          }
        }
    </style>
</head>
<body>
 <?php include 'includes/header.php'; ?>

    <main>
        <h1>Search Results for "<?= htmlspecialchars($query) ?>"</h1>
        <?php if (empty($products)): ?>
            <p>No products found. Try another keyword.</p>
        <?php else: ?>
            <div class="products-grid">
                <?php foreach ($products as $product): ?>
                    <div class="product-item">
                        <img src="images/products/<?= htmlspecialchars($product['image']) ?>" alt="<?= htmlspecialchars($product['name']) ?>">
                        <h3><?= htmlspecialchars($product['name']) ?></h3>
                        <p class="price">₹<?= number_format($product['price'], 2) ?></p>
                        <a href="product_details.php?id=<?= $product['id'] ?>" class="btn-view">View Details</a>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </main>

    <footer>
        <p>&copy; 2025 Innovex. All rights reserved.</p>
    </footer>
</body>
</html>
