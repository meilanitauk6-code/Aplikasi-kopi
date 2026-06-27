<?php
require_once $_SERVER['DOCUMENT_ROOT'] . '/Aplikasi_kopi/config/database.php';

echo "<h2>Updating to Mey Coffee - Kopi Manggarai Flores NTT</h2>";

// Update categories to Manggarai Flores focus
$conn->query("DELETE FROM categories");
$categories = [
    ['Kopi Arabika Manggarai', 'arabika-manggarai', 'Kopi Arabika premium dari dataran tinggi Manggarai, Flores NTT'],
    ['Kopi Robusta Manggarai', 'robusta-manggarai', 'Kopi Robusta kuat dari wilayah Manggarai, Flores NTT'],
    ['Kopi Biji (Whole Bean)', 'kopi-biji', 'Kopi biji utuh pilihan untuk penyeduh manual'],
    ['Kopi Bubuk (Ground)', 'kopi-bubuk', 'Kopi bubuk siap seduh dengan kualitas terbaik'],
];

foreach ($categories as [$name, $slug, $desc]) {
    $sql = "INSERT INTO categories (name, slug, description) VALUES ('$name', '$slug', '$desc')";
    if ($conn->query($sql)) {
        echo "✅ Category: $name<br>";
    } else {
        echo "❌ Failed category $name: " . $conn->error . "<br>";
    }
}

// Get category IDs
$catIds = [];
$r = $conn->query("SELECT id, slug FROM categories");
while ($c = $r->fetch_assoc())
    $catIds[$c['slug']] = $c['id'];

// Update store
$sellerRow = $conn->query("SELECT id FROM users WHERE role='seller' LIMIT 1")->fetch_assoc();
$sellerId = $sellerRow['id'] ?? 2;

$conn->query(
    "UPDATE stores SET 
    name = 'Mey Coffee - Kopi Manggarai',
    description = 'Spesialis kopi Manggarai Flores Nusa Tenggara Timur. Menyediakan kopi Arabika dan Robusta berkualitas premium langsung dari petani lokal.',
    address = 'Manggarai, Flores Timur, Nusa Tenggara Timur',
    phone = '081246547850'
    WHERE seller_id = $sellerId"
);
echo "✅ Store updated<br>";

// Delete old products
$conn->query("DELETE FROM products");

// New Manggarai Flores products with proper images
$products = [
    // Arabika Biji
    [
        $sellerId,
        $catIds['arabika-manggarai'] ?? 1,
        'Kopi Arabika Manggarai Biji',
        'arabika-manggarai-biji',
        'biji',
        'Kopi Arabika premium dari dataran tinggi Manggarai, Flores NTT. Dipetik secara selektif dan diproses dengan metode semi-wash untuk menghasilkan cita rasa yang kaya dengan aroma floral, body medium, dan aftertaste yang lingering. Cocok untuk pour-over, V60, dan espresso manual brew.',
        95000,
        50,
        250,
        4.8,
        'https://5.imimg.com/data5/RN/AC/IB/SELLER-5882261/arabica-green-coffee-beans-1000x1000.jpg'
    ],
    // Arabika Bubuk
    [
        $sellerId,
        $catIds['arabika-manggarai'] ?? 1,
        'Kopi Arabika Manggarai Bubuk',
        'arabika-manggarai-bubuk',
        'bubuk',
        'Kopi Arabika Manggarai yang sudah digiling halus dengan tingkat kehalusan medium. Siap seduh untuk metode French Press, pour-over, atau espresso machine. Aroma floral yang kuat dengan rasa asam yang seimbang dan body yang smooth.',
        85000,
        75,
        500,
        4.7,
        'https://down-my.img.susercontent.com/file/id-11134207-7r98y-lonqyxh07sqv94'
    ],
    // Robusta Biji
    [
        $sellerId,
        $catIds['robusta-manggarai'] ?? 2,
        'Kopi Robusta Manggarai Biji',
        'robusta-manggarai-biji',
        'biji',
        'Kopi Robusta asli dari Manggarai, Flores NTT dengan karakteristik rasa yang kuat, body yang penuh, dan kandungan kafein yang tinggi. Memiliki aroma earthy dengan hints cokelat dan kayu. Ideal untuk espresso, Vietnamese drip, atau campuran dengan Arabika.',
        70000,
        60,
        500,
        4.6,
        'https://down-id.img.shopee.co.id/file/0d7c012721631d672d476f6aaa685323'
    ],
    // Robusta Bubuk
    [
        $sellerId,
        $catIds['robusta-manggarai'] ?? 2,
        'Kopi Robusta Manggarai Bubuk',
        'robusta-manggarai-bubuk',
        'bubuk',
        'Kopi Robusta Manggarai yang digiling dengan presisi untuk menghasilkan bubuk dengan konsistensi yang sempurna. Rasa kuat dan pahit khas Robusta dengan aroma earthy yang khas. Cocok untuk espresso, kopi susu, atau kopi tubruk.',
        60000,
        100,
        500,
        4.5,
        'https://down-id.img.shopee.co.id/file/0d7c012721631d672d476f6aaa685323'
    ],
    // Arabica Manggarai Specialty
    [
        $sellerId,
        $catIds['arabika-manggarai'] ?? 1,
        'Arabica Manggarai Single Origin',
        'arabica-manggarai-single-origin',
        'biji',
        'Single origin kopi Arabika dari kebun-kebun pilihan di Manggarai, Flores. Diproses dengan full-wash untuk menghasilkan keasaman yang bright, body yang clean, dan notes buah-buahan tropis. Grade specialty dengan skor cupping 84+. Limited edition.',
        125000,
        30,
        200,
        4.9,
        'https://5.imimg.com/data5/RN/AC/IB/SELLER-5882261/arabica-green-coffee-beans-1000x1000.jpg'
    ],
    // Robusta Manggarai Premium
    [
        $sellerId,
        $catIds['robusta-manggarai'] ?? 2,
        'Robusta Manggarai Premium Grade',
        'robusta-manggarai-premium',
        'bubuk',
        'Robusta premium grade dari Manggarai dengan kualitas ekspor. Diproses dengan careful drying untuk menjaga kualitas biji. Rasa kuat dengan low acidity, body thick, dan aftertaste cokelat yang panjang. Grade 1 dengan defect rate < 5%.',
        75000,
        80,
        500,
        4.7,
        'https://down-id.img.shopee.co.id/file/0d7c012721631d672d476f6aaa685323'
    ],
];

foreach ($products as $p) {
    $stmt = $conn->prepare("INSERT INTO products (seller_id, category_id, name, slug, type, description, price, stock, weight, rating, image) VALUES (?,?,?,?,?,?,?,?,?,?,?)");
    $stmt->bind_param("iiisssdiids", $p[0], $p[1], $p[2], $p[3], $p[4], $p[5], $p[6], $p[7], $p[8], $p[9], $p[10]);
    if ($stmt->execute()) {
        echo "✅ Product: {$p[2]}<br>";
    } else {
        echo "❌ Failed product {$p[2]}: " . $conn->error . "<br>";
    }
}

// Update settings
$conn->query("DELETE FROM settings");
$settings = [
    'site_name' => 'Mey Coffee - Kopi Manggarai Flores',
    'site_tagline' => 'Kopi Asli Manggarai Flores Nusa Tenggara Timur',
    'site_email' => 'meilanitauk@gmail.com',
    'site_phone' => '081246547850',
    'site_address' => 'Manggarai, Flores Timur, NTT',
    'bank_name' => 'Bank BCA',
    'bank_account' => '1234567890',
    'bank_holder' => 'Mey Coffee',
    'shipping_cost' => '20000',
    'currency' => 'IDR',
];
foreach ($settings as $key => $value) {
    $conn->query("INSERT INTO settings (`key`, `value`) VALUES ('$key', '$value')");
}
echo "✅ Settings updated<br>";

echo "<br><strong style='color:green;'>✅ Update completed successfully!</strong>";
echo "<br><br><a href='/Aplikasi_kopi/' style='background:#c8703a;color:white;padding:12px 24px;border-radius:8px;text-decoration:none;'>← Kembali ke Beranda</a>";
$conn->close();
?>