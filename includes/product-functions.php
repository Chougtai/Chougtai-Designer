<?php
declare(strict_types=1);

const PRODUCTS_FILE = __DIR__ . '/../data/products.json';
const WHATSAPP_NUMBER = '923491211266';
const ADMIN_USERNAME = 'admin';
const ADMIN_PASSWORD = 'admin123';
const PRODUCT_CATEGORIES = ['Embroidery Suit', 'Printed Suit'];

function loadProducts(): array
{
    if (!file_exists(PRODUCTS_FILE)) {
        return [];
    }

    $content = file_get_contents(PRODUCTS_FILE);
    if ($content === false) {
        return [];
    }

    $decoded = json_decode($content, true);
    if (!is_array($decoded)) {
        return [];
    }

    // Keep storage structure consistent even if older products are missing new keys.
    foreach ($decoded as &$product) {
        if (!isset($product['category']) || !in_array($product['category'], PRODUCT_CATEGORIES, true)) {
            $product['category'] = PRODUCT_CATEGORIES[0];
        }
    }

    return $decoded;
}

function saveProducts(array $products): bool
{
    $json = json_encode($products, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
    if ($json === false) {
        return false;
    }

    return file_put_contents(PRODUCTS_FILE, $json . PHP_EOL) !== false;
}

function formatPrice(string $price): string
{
    $value = is_numeric($price) ? (float) $price : 0;
    return 'Rs.' . number_format($value, 0);
}

function createWhatsAppLink(array $product): string
{
    $message = urlencode(
        'Hi Chougtai Designer, I want to order: ' . $product['name'] . ' (' . formatPrice((string) $product['price']) . ')'
    );

    return 'https://wa.me/' . WHATSAPP_NUMBER . '?text=' . $message;
}

function findProductById(array $products, string $id): ?array
{
    foreach ($products as $product) {
        if (($product['id'] ?? '') === $id) {
            return $product;
        }
    }

    return null;
}

function slugify(string $value): string
{
    $value = strtolower(trim($value));
    $value = preg_replace('/[^a-z0-9]+/', '-', $value) ?? '';
    return trim($value, '-') ?: 'product-' . time();
}

function isValidCategory(string $category): bool
{
    return in_array($category, PRODUCT_CATEGORIES, true);
}
function deleteProduct(string $id): bool {
    $products = loadProducts();
    $initialCount = count($products);
    
    // Sirf woh products rakhein jin ki ID match nahi karti
    $products = array_filter($products, function($p) use ($id) {
        return $p['id'] !== $id;
    });

    if (count($products) < $initialCount) {
        return saveProducts(array_values($products));
    }
    return false;
}