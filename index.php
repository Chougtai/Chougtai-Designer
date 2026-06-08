<?php
declare(strict_types=1);
session_start();
require_once __DIR__ . '/includes/product-functions.php';
$isAdminLoggedIn = isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true;
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Chougtai Designer | Premium Menswear</title>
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
        <li><a href="index.php" class="active">Home</a></li>
        <li><a href="products.php">Products</a></li>
        <?php if ($isAdminLoggedIn): ?>
          <li><a href="admin.php">Admin</a></li>
        <?php endif; ?>
      </ul>
    </nav>
  </header>

  <main>
    <section class="hero">
      <div class="hero-overlay"></div>
      <div class="hero-content container">
        <p class="hero-kicker">Elegant Women Collection 2026</p>
        <h1>Premium Women Fashion by Chougtai Designer</h1>
        <p class="hero-text">
          Discover graceful embroidery and printed suits crafted with soft luxury fabrics, elegant tones, and premium finishing.
        </p>
        <a href="products.php" class="btn btn-primary">Shop Now</a>
      </div>
    </section>
  </main>

  <footer class="site-footer">
    <div class="container">
      <p>&copy; <?php echo date('Y'); ?> Chougtai Designer. All rights reserved.</p>
    </div>
  </footer>
  <a class="floating-wa" href="https://wa.me/923491211266?text=<?php echo urlencode('Hi Chougtai Designer, I would like help choosing a suit.'); ?>" target="_blank" rel="noopener noreferrer" aria-label="Chat on WhatsApp">
    WhatsApp
  </a>
</body>
</html>
