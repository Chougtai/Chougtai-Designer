<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/product-functions.php';
session_start();
$isAdminLoggedIn = isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true;

$products = loadProducts();
$id = isset($_GET['id']) ? (string) $_GET['id'] : '';
$product = findProductById($products, $id);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Chougtai Designer | Product Details</title>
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
        <li><a href="products.php" class="active">Products</a></li>
        <?php if ($isAdminLoggedIn): ?>
          <li><a href="admin.php">Admin</a></li>
        <?php endif; ?>
      </ul>
    </nav>
  </header>

  <main class="products-page">
    <section class="container">
      <?php if (!$product): ?>
        <div class="notice error">Product not found. Please return to the products page.</div>
        <p style="margin-top: 1rem;"><a class="btn btn-primary" href="products.php">Back to Products</a></p>
      <?php else: ?>
        <article class="detail-card">
          <div class="detail-image-wrap">
            <img src="<?php echo htmlspecialchars((string) $product['image']); ?>" alt="<?php echo htmlspecialchars((string) $product['name']); ?>">
          </div>
          <div class="detail-content">
            <p class="hero-kicker">Premium Suit</p>
            <h1><?php echo htmlspecialchars((string) $product['name']); ?></h1>
            <p class="price detail-price"><?php echo htmlspecialchars(formatPrice((string) $product['price'])); ?></p>
            <p class="detail-description"><?php echo htmlspecialchars((string) ($product['description'] ?? 'Elegant premium suit by Chougtai Designer.')); ?></p>
            <div class="detail-actions">
              <a class="btn btn-wa" href="<?php echo createWhatsAppLink($product); ?>" target="_blank" rel="noopener noreferrer">
                Order on WhatsApp
              </a>
              <a class="btn btn-outline" href="products.php">Back to Collection</a>
            </div>
          </div>
        </article>
      <?php endif; ?>
    </section>
  </main>

  <footer class="site-footer">
    <div class="container">
      <p>&copy; <?php echo date('Y'); ?> Chougtai Designer. All rights reserved.</p>
    </div>
  </footer>
  <a class="floating-wa" href="https://wa.me/<?php echo WHATSAPP_NUMBER; ?>?text=<?php echo urlencode('Hi Chougtai Designer, I need styling assistance.'); ?>" target="_blank" rel="noopener noreferrer" aria-label="Chat on WhatsApp">
    WhatsApp
  </a>
</body>
</html>
