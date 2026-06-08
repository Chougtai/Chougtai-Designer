<?php
session_start();

if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header("Location: login.php");
    exit;
}

require_once __DIR__ . '/../includes/product-functions.php';

$status = '';

// --- DELETE LOGIC ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_id'])) {
    if (deleteProduct($_POST['delete_id'])) {
        $status = 'Product deleted successfully.';
    } else {
        $status = 'Failed to delete product.';
    }
}

// --- ADD PRODUCT LOGIC ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_product'])) {
    $name = trim((string)$_POST['name']);
    $priceValue = preg_replace('/[^0-9.]/', '', (string)$_POST['price']);
    $category = $_POST['category'];
    $products = loadProducts();

    if (isset($_FILES['product_image']) && $_FILES['product_image']['error'] === 0) {
        $targetDir = "../public/images/";
        $fileName = time() . "_" . basename($_FILES["product_image"]["name"]); 
        $targetFilePath = $targetDir . $fileName;
        $dbPath = "public/images/" . $fileName;

        if (!is_dir($targetDir)) mkdir($targetDir, 0777, true);

        if (move_uploaded_file($_FILES["product_image"]["tmp_name"], $targetFilePath)) {
            $products[] = [
                'id' => slugify($name . '-' . uniqid()),
                'name' => $name,
                'price' => $priceValue,
                'category' => $category,
                'image' => $dbPath,
                'description' => $category . ' by Chougtai Designer.'
            ];

            if (saveProducts($products)) {
                $status = 'Product added successfully!';
            }
        } else {
            $status = 'Image upload failed.';
        }
    }
}

$products = loadProducts(); // Refresh list
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Chougtai Designer | Admin Panel</title>
  <link rel="stylesheet" href="../style.css">
</head>
<body>
  <header class="navbar-wrap">
    <nav class="navbar container">
      <a href="../index.php" class="brand">Chougtai <span>Designer</span></a>
      <ul class="nav-links">
        <li><a href="../index.php">Home</a></li>
        <li><a href="../products.php">Products</a></li>
        <li><a href="admin.php" class="active">Admin</a></li>
        <li><a href="logout.php" style="color: #c44545;">Logout</a></li>
      </ul>
    </nav>
  </header>

  <main class="container" style="padding-top: 40px;">
    <?php if ($status !== ''): ?>
        <div style="background: #fdf5e6; padding: 15px; border-left: 5px solid #d4a373; margin-bottom: 20px;">
            <?php echo htmlspecialchars($status); ?>
        </div>
    <?php endif; ?>

    <!-- ADD FORM -->
    <section class="admin-card" style="max-width: 600px; margin: 0 auto 50px; background: white; padding: 30px; border-radius: 8px; box-shadow: 0 4px 10px rgba(0,0,0,0.1);">
        <h2 style="margin-bottom: 20px;">Add New Suit</h2>
        <form method="post" enctype="multipart/form-data">
            <label>Suit Name</label>
            <input type="text" name="name" required style="width: 100%; margin-bottom: 15px; padding: 8px;">
            
            <label>Price ($)</label>
            <input type="number" name="price" required style="width: 100%; margin-bottom: 15px; padding: 8px;">

            <label>Category</label>
            <select name="category" style="width: 100%; margin-bottom: 15px; padding: 8px;">
                <?php foreach(PRODUCT_CATEGORIES as $cat): ?>
                    <option value="<?php echo $cat; ?>"><?php echo $cat; ?></option>
                <?php endforeach; ?>
            </select>

            <label>Select Image</label>
            <input type="file" name="product_image" accept="image/*" required style="width: 100%; margin-bottom: 20px;">

            <button type="submit" name="add_product" class="btn btn-primary" style="width: 100%;">Upload Suit</button>
        </form>
    </section>

    <!-- INVENTORY LIST -->
    <section>
        <h2 style="margin-bottom: 20px;">Current Inventory</h2>
        <div class="products-grid">
            <?php foreach ($products as $product): ?>
                <article class="product-card" style="border: 1px solid #eee; padding: 10px; border-radius: 5px; background: #fff;">
                    <img src="../<?php echo htmlspecialchars((string)$product['image']); ?>" alt="Suit" style="width: 100%; height: 250px; object-fit: cover;">
                    <div style="padding: 10px 0;">
                        <h4 style="margin: 0;"><?php echo htmlspecialchars((string)$product['name']); ?></h4>
                        <p style="color: #d4a373; font-weight: bold;">$<?php echo htmlspecialchars((string)$product['price']); ?></p>
                        
                        <!-- Delete Form -->
                        <form method="post" onsubmit="return confirm('Delete this suit?');">
                            <input type="hidden" name="delete_id" value="<?php echo $product['id']; ?>">
                            <button type="submit" style="background: #e63946; color: white; border: none; padding: 8px; cursor: pointer; width: 100%; border-radius: 4px; margin-top: 10px;">
                                Delete Product
                            </button>
                        </form>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </section>
  </main>
</body>
</html>