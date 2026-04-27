<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header('Location: ../login.php');
    exit;
}
include '../config.php';

$error = $success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = trim($_POST['name']);
    $description = trim($_POST['description']);
    $price = floatval($_POST['price']);
    $original_price = floatval($_POST['original_price']);
    $stock = intval($_POST['stock']);
    $category = trim($_POST['category']);

    // Validate required fields
    if (empty($name) || empty($description) || $price <= 0 || $stock < 0 || empty($category)) {
        $error = "All fields are required. Price must be positive and stock non-negative.";
    } else {
        // Handle image upload
        $image = '';
        if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
            $allowed_types = ['image/jpeg', 'image/png', 'image/gif'];
            if (in_array($_FILES['image']['type'], $allowed_types)) {
                $image = time() . '_' . basename($_FILES['image']['name']);
                $upload_path = "../images/products/$image";
                if (!move_uploaded_file($_FILES['image']['tmp_name'], $upload_path)) {
                    $error = "Failed to upload image.";
                }
            } else {
                $error = "Only JPG, PNG, and GIF images are allowed.";
            }
        } else {
            $error = "Image is required.";
        }

        if (!$error) {
            // Insert product
            $stmt = $pdo->prepare("INSERT INTO products (name, description, price, original_price, image, stock, category, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, NOW())");
            $stmt->execute([$name, $description, $price, $original_price, $image, $stock, $category]);
            $success = "Product added successfully!";
            // Clear form fields after success
            $name = $description = $category = '';
            $price = $original_price = $stock = 0;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Add New Product - Innovex Admin</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    margin:0; padding:0; background:#f5f7fa; color:#333;
}
header {
    display:flex; align-items:center; justify-content:space-between;
    background:#1f2937; padding:15px 30px; box-shadow:0 4px 6px rgba(0,0,0,0.1);
}
header .logo { height:50px; }
header nav a { color:#f5f7fa; text-decoration:none; margin-left:25px; font-weight:500; transition:0.3s; }
header nav a i { margin-right:8px; }
header nav a:hover { color:#38bdf8; }
main { max-width:800px; margin:30px auto; padding:0 20px; }
main h1 { font-size:2em; margin-bottom:20px; color:#111827; text-align:center; }
.success { background:#d1fae5; color:#065f46; padding:10px 20px; border-radius:8px; margin-bottom:20px; text-align:center; font-weight:500; }
.error { background:#fee2e2; color:#991b1b; padding:10px 20px; border-radius:8px; margin-bottom:20px; text-align:center; font-weight:500; }
.form-container { background:#fff; padding:30px; border-radius:12px; box-shadow:0 6px 15px rgba(0,0,0,0.1); }
.form-group { margin-bottom:20px; }
label { display:block; margin-bottom:5px; font-weight:500; }
input[type=text], input[type=number], textarea, input[type=file] {
    width:100%; padding:10px; border:1px solid #ccc; border-radius:6px; font-size:1em;
}
.btn { display:inline-block; background:#3b82f6; color:white; padding:12px 24px; border-radius:8px; text-decoration:none; font-weight:500; transition:0.3s; }
.btn:hover { background:#2563eb; }
.back-link { display:inline-block; margin-top:10px; color:#3b82f6; text-decoration:none; }
.back-link:hover { text-decoration:underline; }
footer { background:#1f2937; color:#f5f7fa; text-align:center; padding:15px 0; margin-top:50px; font-size:0.9em; }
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
<h1>Add New Product</h1>
<?php if ($error) echo "<p class='error'>$error</p>"; ?>
<?php if ($success) echo "<p class='success'>$success</p>"; ?>

<div class="form-container">
    <form method="POST" enctype="multipart/form-data">
        <div class="form-group">
            <label for="name">Product Name *</label>
            <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($name ?? ''); ?>" required>
        </div>
        <div class="form-group">
            <label for="description">Description *</label>
            <textarea id="description" name="description" rows="4" required><?php echo htmlspecialchars($description ?? ''); ?></textarea>
        </div>
        <div class="form-group">
            <label for="price">Price (₹) *</label>
            <input type="number" id="price" name="price" step="0.01" min="0.01" value="<?php echo $price ?? ''; ?>" required>
        </div>
        <div class="form-group">
            <label for="original_price">Original Price (₹) *</label>
            <input type="number" id="original_price" name="original_price" step="0.01" min="0.01" value="<?php echo $original_price ?? ''; ?>" required>
        </div>
        <div class="form-group">
            <label for="stock">Stock Quantity *</label>
            <input type="number" id="stock" name="stock" min="0" value="<?php echo $stock ?? ''; ?>" required>
        </div>
        <div class="form-group">
            <label for="category">Category *</label>
            <input type="text" id="category" name="category" value="<?php echo htmlspecialchars($category ?? ''); ?>" placeholder="e.g., Smartphones, Audio, Accessories" required>
        </div>
        <div class="form-group">
            <label for="image">Product Image * (JPG, PNG, GIF)</label>
            <input type="file" id="image" name="image" accept="image/jpeg,image/png,image/gif" required>
        </div>
        <button type="submit" class="btn">Add Product</button>
        <a href="manage_products.php" class="back-link">← Back to Products</a>
    </form>
</div>
</main>

<footer>
<p>&copy; 2025 Innovex Admin Panel</p>
</footer>
</body>
</html>