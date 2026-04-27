<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header('Location: ../login.php');
    exit;
}
include '../config.php';

// Handle Delete
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'delete') {
    $product_id = intval($_POST['product_id']);
    $stmt = $pdo->prepare("DELETE FROM products WHERE id = ?");
    $stmt->execute([$product_id]);
    $success = "Product deleted.";
}

// Handle Edit
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'edit') {
    $product_id = intval($_POST['product_id']);
    $name = $_POST['name'];
    $price = floatval($_POST['price']);
    $stock = intval($_POST['stock']);

    // Handle image upload
    $image = $_POST['old_image'];
    if (isset($_FILES['image']) && $_FILES['image']['name'] != '') {
        $image = time() . '_' . $_FILES['image']['name'];
        move_uploaded_file($_FILES['image']['tmp_name'], "../images/products/$image");
    }

    $stmt = $pdo->prepare("UPDATE products SET name=?, price=?, stock=?, image=? WHERE id=?");
    $stmt->execute([$name, $price, $stock, $image, $product_id]);
    $success = "Product updated.";
}

// Fetch products
$stmt = $pdo->query("SELECT * FROM products ORDER BY created_at DESC");
$products = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Manage Products - Innovex Admin</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
/* ===== CSS START ===== */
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
main { max-width:1200px; margin:30px auto; padding:0 20px; }
main h1 { font-size:2em; margin-bottom:20px; color:#111827; text-align:center; }
.success { background:#d1fae5; color:#065f46; padding:10px 20px; border-radius:8px; margin-bottom:20px; text-align:center; font-weight:500; }
.btn { display:inline-block; background:#3b82f6; color:white; padding:10px 20px; border-radius:8px; text-decoration:none; margin-bottom:20px; transition:0.3s; }
.btn:hover { background:#2563eb; }
table { width:100%; border-collapse:collapse; background:#fff; border-radius:12px; overflow:hidden; box-shadow:0 6px 15px rgba(0,0,0,0.1); }
table th, table td { padding:12px 15px; text-align:left; }
table thead { background:#1f2937; color:#f5f7fa; }
table tbody tr:nth-child(even) { background:#f3f4f6; }
table img { border-radius:8px; }
table button { background:#ef4444; color:white; border:none; padding:6px 12px; border-radius:6px; cursor:pointer; transition:0.3s; }
table button:hover { background:#b91c1c; }
footer { background:#1f2937; color:#f5f7fa; text-align:center; padding:15px 0; margin-top:50px; font-size:0.9em; }

/* Modal */
.modal {
    display:none; position:fixed; z-index:1000; left:0; top:0;
    width:100%; height:100%; overflow:auto;
    background-color: rgba(0,0,0,0.5);
}
.modal-content {
    background:#fff; margin:10% auto; padding:20px; border-radius:12px;
    width:90%; max-width:500px; position:relative;
}
.modal-content h2 { margin-top:0; }
.close { position:absolute; top:10px; right:15px; font-size:1.5em; cursor:pointer; color:#333; }
input[type=text], input[type=number], input[type=file] { width:100%; padding:8px; margin:8px 0 15px 0; border:1px solid #ccc; border-radius:6px; }

/* Responsive */
@media(max-width:768px){
header { flex-direction:column; align-items:flex-start; }
header nav { margin-top:10px; }
header nav a { margin-left:0; margin-right:15px; }
table, thead, tbody, th, td, tr { display:block; }
table thead { display:none; }
table tbody tr { margin-bottom:20px; border:1px solid #ddd; padding:10px; border-radius:8px; background:#fff; }
table tbody td { padding:8px; text-align:right; position:relative; }
table tbody td::before { content: attr(data-label); position:absolute; left:15px; width:120px; font-weight:bold; text-align:left; }
table img { width:80px; }
}
/* ===== CSS END ===== */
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
<h1>Manage Products</h1>
<?php if(isset($success)) echo "<p class='success'>$success</p>"; ?>
<a href="add_product.php" class="btn"><i class="fas fa-plus"></i> Add New Product</a>

<table>
<thead>
<tr>
<th>ID</th><th>Name</th><th>Price</th><th>Stock</th><th>Image</th><th>Actions</th>
</tr>
</thead>
<tbody>
<?php foreach($products as $product): ?>
<tr>
<td data-label="ID"><?php echo $product['id']; ?></td>
<td data-label="Name"><?php echo htmlspecialchars($product['name']); ?></td>
<td data-label="Price">₹<?php echo number_format($product['price'], 2); ?></td> <!-- Changed to ₹ -->
<td data-label="Stock"><?php echo $product['stock']; ?></td>
<td data-label="Image"><img src="../images/products/<?php echo $product['image']; ?>" width="50"></td>
<td data-label="Actions">
<button onclick="openEditModal(<?php echo $product['id']; ?>,'<?php echo htmlspecialchars($product['name']); ?>',<?php echo $product['price']; ?>,<?php echo $product['stock']; ?>,'<?php echo $product['image']; ?>')">Edit</button>
<form method="POST" style="display:inline;">
<input type="hidden" name="action" value="delete">
<input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
<button type="submit" onclick="return confirm('Delete this product?')">Delete</button>
</form>
</td>
</tr>
<?php endforeach; ?>
</tbody>
</table>
</main>

<!-- Edit Modal -->
<div id="editModal" class="modal">
<div class="modal-content">
<span class="close" onclick="closeEditModal()">&times;</span>
<h2>Edit Product</h2>
<form method="POST" enctype="multipart/form-data">
<input type="hidden" name="action" value="edit">
<input type="hidden" name="product_id" id="edit_id">
<input type="hidden" name="old_image" id="old_image">
<label>Name</label>
<input type="text" name="name" id="edit_name" required>
<label>Price</label>
<input type="number" step="0.01" name="price" id="edit_price" required>
<label>Stock</label>
<input type="number" name="stock" id="edit_stock" required>
<label>Image (optional)</label>
<input type="file" name="image">
<br><br>
<button type="submit" class="btn">Update Product</button>
</form>
</div>
</div>

<footer>
<p>&copy; 2025 Innovex Admin Panel</p>
</footer>

<script>
function openEditModal(id,name,price,stock,image){
    document.getElementById('edit_id').value = id;
    document.getElementById('edit_name').value = name;
    document.getElementById('edit_price').value = price;
    document.getElementById('edit_stock').value = stock;
    document.getElementById('old_image').value = image;
    document.getElementById('editModal').style.display = 'block';
}
function closeEditModal(){
    document.getElementById('editModal').style.display = 'none';
}
window.onclick = function(event){
    if(event.target == document.getElementById('editModal')){
        closeEditModal();
    }
}
</script>
</body>
</html>