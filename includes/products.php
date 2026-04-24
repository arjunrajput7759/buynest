<?php

declare(strict_types=1);

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/db.php';

/** @return list<string> */
function buynest_categories_allowed(): array
{
    return ['tops', 'bottoms', 'outerwear', 'dresses', 'activewear', 'accessories'];
}

/**
 * @return list<array{id:string,name:string,category:string,price:int,image:string,tag:string}>
 */
function buynest_demo_product_rows(): array
{
    $categories = buynest_categories_allowed();
    $prefixes = [
        'Aurora', 'Nocturne', 'Velvet', 'Lumen', 'Drift', 'Signal', 'Echo', 'Pulse', 'Meridian',
        'Solstice', 'Nimbus', 'Cipher', 'Atlas', 'Vapor', 'Prism', 'Halo', 'Ridge', 'Flux', 'Quartz', 'Orbit',
    ];
    $cores = [
        'Knit Hoodie', 'Relaxed Tee', 'Tailored Blazer', 'Cargo Pant', 'Wide-Leg Jean', 'Linen Shirt',
        'Merino Crew', 'Tech Shell', 'Midi Dress', 'Slip Dress', 'Bomber Jacket', 'Trench Lite',
        'Pleated Skirt', 'Overshirt', 'Rib Tank', 'Track Jacket', 'Fleece Zip', 'Wool Coat',
        'Denim Jacket', 'Chino Short', 'Base Layer', 'Quarter Zip', 'Parka Shell', 'Wrap Top',
        'Cropped Cardi', 'Jogger Set', 'Running Short', 'Sports Bra', 'Beanie', 'Scarf Wrap',
        'Leather Belt', 'Tote Canvas', 'Sock Pack', 'Cap Mesh', 'Glove Knit', 'Bandana Set',
    ];
    $images = [
        'https://images.unsplash.com/photo-1523381210434-271e8be1f52b?w=700&q=80',
        'https://images.unsplash.com/photo-1441986300917-64674bd600d8?w=700&q=80',
        'https://images.unsplash.com/photo-1469334031218-e382a71b716b?w=700&q=80',
        'https://images.unsplash.com/photo-1490481651871-ab68de25d43d?w=700&q=80',
        'https://images.unsplash.com/photo-1515886657613-9f3515b0c78f?w=700&q=80',
        'https://images.unsplash.com/photo-1509631179647-0177331693ae?w=700&q=80',
        'https://images.unsplash.com/photo-1434389677669-e08b4cac3105?w=700&q=80',
        'https://images.unsplash.com/photo-1483985988355-763728e1935b?w=700&q=80',
        'https://images.unsplash.com/photo-1487222477894-8943e31ef7b2?w=700&q=80',
        'https://images.unsplash.com/photo-1552374196-c4e7ffc6e126?w=700&q=80',
        'https://images.unsplash.com/photo-1521572163474-6864f9cf17ab?w=700&q=80',
        'https://images.unsplash.com/photo-1542291026-7eec264c27ff?w=700&q=80',
        'https://images.unsplash.com/photo-1591047134889-c5ba2347ea40?w=700&q=80',
        'https://images.unsplash.com/photo-1583743814966-8936f5b7be0a?w=700&q=80',
        'https://images.unsplash.com/photo-1576566588028-4147f3842f27?w=700&q=80',
        'https://images.unsplash.com/photo-1556905055-8f358a7a47b2?w=700&q=80',
        'https://images.unsplash.com/photo-1521572267360-ee0c2909d518?w=700&q=80',
        'https://images.unsplash.com/photo-1541099649105-f69ad21df32e?w=700&q=80',
        'https://images.unsplash.com/photo-1503341504253-dff4815485f1?w=700&q=80',
        'https://images.unsplash.com/photo-1618354691373-d851c43c8e84?w=700&q=80',
        'https://images.unsplash.com/photo-1620799140408-edc6dcb6d633?w=700&q=80',
        'https://images.unsplash.com/photo-1602810318383-e386cc2a3ccf?w=700&q=80',
        'https://images.unsplash.com/photo-1551028719-00167b16eac5?w=700&q=80',
        'https://images.unsplash.com/photo-1556906781-9a412961c28c?w=700&q=80',
        'https://images.unsplash.com/photo-1586790170083-mef9c02b0b20?w=700&q=80',
        'https://images.unsplash.com/photo-1594938298603-c8148c4dae35?w=700&q=80',
        'https://images.unsplash.com/photo-1515378791036-0648a3ef77b2?w=700&q=80',
        'https://images.unsplash.com/photo-1562157873-818bc0726f68?w=700&q=80',
        'https://images.unsplash.com/photo-1582552935807-65ac98c1e215?w=700&q=80',
        'https://images.unsplash.com/photo-1617137968427-85924c800a22?w=700&q=80',
        'https://images.unsplash.com/photo-1601925260368-ae2f83cf8b7f?w=700&q=80',
        'https://images.unsplash.com/photo-1594633312681-425c7b97ccd1?w=700&q=80',
        'https://images.unsplash.com/photo-1523381294911-8d3e40f2d942?w=700&q=80',
        'https://images.unsplash.com/photo-1564859228273-274232fdb516?w=700&q=80',
        'https://images.unsplash.com/photo-1571945153237-4929d783fd4c?w=700&q=80',
        'https://images.unsplash.com/photo-1606107557195-0f29c4fc5b9b?w=700&q=80',
        'https://images.unsplash.com/photo-1549298916-b41d501d3772?w=700&q=80',
        'https://images.unsplash.com/photo-1543163521-1bf539c55dd2?w=700&q=80',
        'https://images.unsplash.com/photo-1595950653106-6c9ebd614d3a?w=700&q=80',
        'https://images.unsplash.com/photo-1608231389762-fa6d592dda59?w=700&q=80',
        'https://images.unsplash.com/photo-1512436991641-6745cdb6363d?w=700&q=80',
        'https://images.unsplash.com/photo-1520903920243-06d02d87199d?w=700&q=80',
        'https://images.unsplash.com/photo-1539533018447-63fcce2678e3?w=700&q=80',
        'https://images.unsplash.com/photo-1558171813-4c0887eeac42?w=700&q=80',
        'https://images.unsplash.com/photo-1556909114-f6e7ad7d3136?w=700&q=80',
        'https://images.unsplash.com/photo-1583744944964-22b59e4a35d1?w=700&q=80',
        'https://images.unsplash.com/photo-1617127365659-c47fa864d8bc?w=700&q=80',
        'https://images.unsplash.com/photo-1604176354204-9268737828e4?w=700&q=80',
        'https://images.unsplash.com/photo-1594633313593-bab3825d0caf?w=700&q=80',
        'https://images.unsplash.com/photo-1622444378572-6ce3355ac6b9?w=700&q=80',
        'https://images.unsplash.com/photo-1618354691438-25b045539971?w=700&q=80',
        'https://images.unsplash.com/photo-1611312449408-f391ce341e99?w=700&q=80',
        'https://images.unsplash.com/photo-1617137968434-76373e0e37cb?w=700&q=80',
    ];

    $products = [];
    $count = 52;
    for ($i = 0; $i < $count; $i++) {
        $name = $prefixes[$i % count($prefixes)] . ' ' . $cores[$i % count($cores)];
        $category = $categories[$i % count($categories)];
        $price = 29 + (($i * 7 + 13) % 170);
        $tag = $category === 'accessories'
            ? 'accent'
            : ($i % 5 === 0 ? 'new' : ($i % 7 === 0 ? 'limited' : 'studio'));
        $products[] = [
            'id' => 'bn-' . (100 + $i),
            'name' => $name,
            'category' => $category,
            'price' => $price,
            'image' => $images[$i % count($images)],
            'tag' => $tag,
        ];
    }

    return $products;
}

function buynest_products_seed_if_empty(): void
{
    $pdo = buynest_pdo();
    $n = (int) $pdo->query('SELECT COUNT(*) FROM products')->fetchColumn();
    if ($n > 0) {
        return;
    }
    $stmt = $pdo->prepare(
        'INSERT INTO products (id, name, category, price, image, tag, sort_order) VALUES (?,?,?,?,?,?,?)'
    );
    foreach (buynest_demo_product_rows() as $order => $r) {
        $stmt->execute([
            $r['id'],
            $r['name'],
            $r['category'],
            $r['price'],
            $r['image'],
            $r['tag'],
            $order,
        ]);
    }
}

/**
 * @return list<array{id:string,name:string,category:string,price:int,image:string,tag:string}>
 */
function buynest_all_products(): array
{
    buynest_products_seed_if_empty();
    $stmt = buynest_pdo()->query(
        'SELECT id, name, category, price, image, tag FROM products ORDER BY sort_order ASC, id ASC'
    );
    $out = [];
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $out[] = [
            'id' => (string) $row['id'],
            'name' => (string) $row['name'],
            'category' => (string) $row['category'],
            'price' => (int) $row['price'],
            'image' => (string) $row['image'],
            'tag' => (string) $row['tag'],
        ];
    }

    return $out;
}

/**
 * @return array{id:string,name:string,category:string,price:int,image:string,tag:string}|null
 */
function buynest_product_get(string $id): ?array
{
    buynest_products_seed_if_empty();
    $stmt = buynest_pdo()->prepare(
        'SELECT id, name, category, price, image, tag FROM products WHERE id = ? LIMIT 1'
    );
    $stmt->execute([$id]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($row === false) {
        return null;
    }

    return [
        'id' => (string) $row['id'],
        'name' => (string) $row['name'],
        'category' => (string) $row['category'],
        'price' => (int) $row['price'],
        'image' => (string) $row['image'],
        'tag' => (string) $row['tag'],
    ];
}

function buynest_new_product_id(): string
{
    return 'bn-' . bin2hex(random_bytes(5));
}

function buynest_product_next_sort_order(): int
{
    $v = buynest_pdo()->query('SELECT COALESCE(MAX(sort_order), -1) + 1 FROM products')->fetchColumn();

    return (int) $v;
}

/**
 * @param array{name:string,category:string,price:int,image:string,tag:string} $data
 */
function buynest_product_insert(string $id, array $data): void
{
    $sort = buynest_product_next_sort_order();
    $stmt = buynest_pdo()->prepare(
        'INSERT INTO products (id, name, category, price, image, tag, sort_order) VALUES (?,?,?,?,?,?,?)'
    );
    $stmt->execute([
        $id,
        $data['name'],
        $data['category'],
        $data['price'],
        $data['image'],
        $data['tag'],
        $sort,
    ]);
}

/**
 * @param array{name:string,category:string,price:int,image:string,tag:string} $data
 */
function buynest_product_update(string $id, array $data): void
{
    $stmt = buynest_pdo()->prepare(
        'UPDATE products SET name = ?, category = ?, price = ?, image = ?, tag = ? WHERE id = ?'
    );
    $stmt->execute([
        $data['name'],
        $data['category'],
        $data['price'],
        $data['image'],
        $data['tag'],
        $id,
    ]);
}

function buynest_product_delete(string $id): void
{
    $stmt = buynest_pdo()->prepare('DELETE FROM products WHERE id = ?');
    $stmt->execute([$id]);
}

/**
 * @param array{name:string,category:string,price:string|int,image:string,tag:string} $raw
 * @return array{ok:bool,errors:list<string>,data?:array{name:string,category:string,price:int,image:string,tag:string}}
 */
function buynest_product_validate(array $raw): array
{
    $errors = [];
    $name = trim((string) ($raw['name'] ?? ''));
    if ($name === '' || strlen($name) > 200) {
        $errors[] = 'Name is required (max 200 characters).';
    }
    $category = (string) ($raw['category'] ?? '');
    if (!in_array($category, buynest_categories_allowed(), true)) {
        $errors[] = 'Pick a valid category.';
    }
    $priceRaw = $raw['price'] ?? '';
    if ($priceRaw === '' || !is_numeric($priceRaw)) {
        $errors[] = 'Price must be a number.';
    }
    $price = (int) round((float) $priceRaw);
    if ($price < 0 || $price > 99999999) {
        $errors[] = 'Price is out of range.';
    }
    $image = trim((string) ($raw['image'] ?? ''));
    if ($image === '' || strlen($image) > 2000) {
        $errors[] = 'Image URL or path is required (max 2000 characters).';
    }
    if ($image !== '' && !preg_match('#^(https?://|/)#i', $image)) {
        $errors[] = 'Image must start with http://, https://, or /';
    }
    $tag = trim((string) ($raw['tag'] ?? ''));
    if ($tag === '' || strlen($tag) > 64) {
        $errors[] = 'Tag is required (max 64 characters).';
    }
    if ($errors !== []) {
        return ['ok' => false, 'errors' => $errors];
    }

    return [
        'ok' => true,
        'errors' => [],
        'data' => [
            'name' => $name,
            'category' => $category,
            'price' => $price,
            'image' => $image,
            'tag' => $tag,
        ],
    ];
}
