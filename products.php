<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/product-functions.php';
session_start();
$isAdminLoggedIn = isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true;
$products = loadProducts();
$selectedFilter = isset($_GET['category']) ? strtolower((string) $_GET['category']) : 'all';
$filterMap = [
    'all' => null,
    'embroidery' => 'Embroidery Suit',
    'printed' => 'Printed Suit'
];
$filterLabels = [
    'all' => 'All',
    'embroidery' => 'Embroidery',
    'printed' => 'Printed'
];
if (!array_key_exists($selectedFilter, $filterMap)) {
    $selectedFilter = 'all';
}

$filteredProducts = $products;
if ($filterMap[$selectedFilter] !== null) {
    $filteredProducts = array_values(array_filter(
        $products,
        static fn(array $product): bool => ($product['category'] ?? '') === $filterMap[$selectedFilter]
    ));
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Chougtai Designer | Products</title>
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
    <section class="container section-head">
      <p class="hero-kicker">Elegant Women Collection 2026</p>
      <h1>Chougtai Designer Women Wear</h1>
      <p>Choose your favorite style and place an instant order through WhatsApp.</p>
    </section>

    <section class="container filter-wrap">
      <?php foreach ($filterLabels as $filterKey => $filterLabel): ?>
        <a
          class="btn filter-btn <?php echo $selectedFilter === $filterKey ? 'active' : ''; ?>"
          href="products.php?category=<?php echo urlencode($filterKey); ?>"
        >
          <?php echo htmlspecialchars($filterLabel); ?>
        </a>
      <?php endforeach; ?>
    </section>

    <section class="container">
      <div class="products-grid">
        <?php if (count($filteredProducts) === 0): ?>
          <div class="notice">No products found in this category.</div>
        <?php endif; ?>
        <?php foreach ($filteredProducts as $product): ?>
          <?php $waLink = createWhatsAppLink($product); ?>
          <?php $categoryLabel = str_replace(' Suit', '', (string) ($product['category'] ?? PRODUCT_CATEGORIES[0])); ?>
          <article class="product-card">
            <a href="product.php?id=<?php echo urlencode((string) $product['id']); ?>" class="product-image-link">
              <img src="<?php echo htmlspecialchars((string) $product['image']); ?>" alt="<?php echo htmlspecialchars((string) $product['name']); ?>">
            </a>
            <div class="product-content">
              <h3>
                <a href="product.php?id=<?php echo urlencode((string) $product['id']); ?>" class="product-title-link">
                  <?php echo htmlspecialchars((string) $product['name']); ?>
                </a>
              </h3>
              <p class="category-tag"><?php echo htmlspecialchars($categoryLabel); ?></p>
              <p class="price"><?php echo htmlspecialchars(formatPrice((string) $product['price'])); ?></p>
              <a class="btn btn-outline" href="product.php?id=<?php echo urlencode((string) $product['id']); ?>">
                View Details
              </a>
              <a class="btn btn-wa" href="<?php echo $waLink; ?>" target="_blank" rel="noopener noreferrer">
                Order on WhatsApp
              </a>
            </div>
          </article>
        <?php endforeach; ?>
      </div>
    </section>
  </main>

  <footer class="site-footer">
    <div class="container">
      <p>&copy; <?php echo date('Y'); ?> Chougtai Designer. All rights reserved.</p>
    </div>
  </footer>
  <a class="floating-wa" href="https://wa.me/<?php echo WHATSAPP_NUMBER; ?>?text=<?php echo urlencode('Hi Chougtai Designer, I would like to know more about your collection.'); ?>" target="_blank" rel="noopener noreferrer" aria-label="Chat on WhatsApp">
    WhatsApp
  </a>
</body>
</html>
