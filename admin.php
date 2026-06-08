<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/product-functions.php';
$status = '';

$products = loadProducts();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_product'])) {
    $name = trim((string) ($_POST['name'] ?? ''));
    $priceValue = preg_replace('/[^0-9.]/', '', (string) ($_POST['price'] ?? '0'));
    $priceValue = $priceValue === '' ? '0' : $priceValue;
    $category = trim((string) ($_POST['category'] ?? ''));
    $image = trim((string) ($_POST['image'] ?? ''));

    if ($name === '' || $image === '' || !isValidCategory($category)) {
        $status = 'Please fill all fields correctly.';
    } else {
        $products[] = [
            'id' => slugify($name . '-' . uniqid()),
            'name' => $name,
            'price' => $priceValue,
            'category' => $category,
            'image' => $image,
            'description' => $category . ' by Chougtai Designer.'
        ];

        if (saveProducts($products)) {
            $status = 'Product added successfully.';
            $products = loadProducts();
        } else {
            $status = 'Failed to save product. Please check file permissions.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Chougtai Designer | Admin Panel</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@500;600;700&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <header class="navbar-wrap">
    <nav class="navbar container">
      <a href="index.php" class="brand">Chougtai <span>Designer</span></a>
      <ul class="nav-links">
        <li><a href="index.php">Home</a></li>
        <li><a href="products.php">Products</a></li>
        <li><a href="admin.php" class="active">Admin</a></li>
      </ul>
    </nav>
  </header>

  <main class="products-page">
    <section class="container section-head">
      <p class="hero-kicker">Store Manager</p>
      <h1>Product Admin Panel</h1>
      <p>Add women collection products from one place.</p>
    </section>

    <section class="container admin-wrap">
      <?php if ($status !== ''): ?>
        <div class="notice"><?php echo htmlspecialchars($status); ?></div>
      <?php endif; ?>

      <form method="post" class="admin-add-form">
        <article class="admin-card">
          <h3>Add Product</h3>
          <label>Product Name</label>
          <input type="text" name="name" required>

          <label>Price</label>
          <input type="text" name="price" placeholder="149" required>

          <label>Category</label>
          <select name="category" required>
            <?php foreach (PRODUCT_CATEGORIES as $category): ?>
              <option value="<?php echo htmlspecialchars($category); ?>"><?php echo htmlspecialchars($category); ?></option>
            <?php endforeach; ?>
          </select>

          <label>Image URL</label>
          <input type="url" name="image" required>
        </article>
        <div class="admin-actions">
          <button type="submit" name="add_product" class="btn btn-primary">Add Product</button>
        </div>
      </form>

      <div class="admin-list">
        <h3>Current Products</h3>
        <div class="products-grid">
          <?php foreach ($products as $product): ?>
            <?php $categoryLabel = str_replace(' Suit', '', (string) ($product['category'] ?? PRODUCT_CATEGORIES[0])); ?>
            <article class="product-card">
              <img src="<?php echo htmlspecialchars((string) $product['image']); ?>" alt="<?php echo htmlspecialchars((string) $product['name']); ?>">
              <div class="product-content">
                <h3><?php echo htmlspecialchars((string) $product['name']); ?></h3>
                <p class="category-tag"><?php echo htmlspecialchars($categoryLabel); ?></p>
                <p class="price"><?php echo htmlspecialchars(formatPrice((string) $product['price'])); ?></p>
              </div>
            </article>
          <?php endforeach; ?>
        </div>
      </div>
    </section>
  </main>

  <footer class="site-footer">
    <div class="container">
      <p>&copy; <?php echo date('Y'); ?> Chougtai Designer. All rights reserved.</p>
    </div>
  </footer>
  <a class="floating-wa" href="https://wa.me/<?php echo WHATSAPP_NUMBER; ?>?text=<?php echo urlencode('Hi Chougtai Designer, I need support.'); ?>" target="_blank" rel="noopener noreferrer" aria-label="Chat on WhatsApp">
    WhatsApp
  </a>
</body>
</html>
