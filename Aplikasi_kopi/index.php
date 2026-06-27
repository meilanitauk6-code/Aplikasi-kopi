<?php
require_once $_SERVER['DOCUMENT_ROOT'] . '/Aplikasi_kopi/config/database.php';

$pageTitle = 'Mey Coffee - Kopi Manggarai';
$pageDesc = 'Belanja Kopi Manggarai berkualitas. Tersedia Kopi Biji Arabika, Kopi Biji Robusta, Bubuk Kopi Arabika, Bubuk Kopi Robusta, Bubuk Kopi NCT, dan Bubuk Kopi Wuetan.';

// Fetch featured products
$featuredProducts = $conn->query("
    SELECT p.*, c.name as category_name
    FROM products p
    LEFT JOIN categories c ON p.category_id = c.id
    WHERE p.status = 'active' AND p.stock > 0
    ORDER BY p.rating DESC, p.total_sold DESC
    LIMIT 8
");

// Fetch categories
$categories = $conn->query("SELECT * FROM categories ORDER BY name");

// Fetch stats
$totalProducts = $conn->query("SELECT COUNT(*) as c FROM products WHERE status='active'")->fetch_assoc()['c'];
$totalSellers = $conn->query("SELECT COUNT(*) as c FROM users WHERE role='seller' AND status='active'")->fetch_assoc()['c'];
$totalOrders = $conn->query("SELECT COUNT(*) as c FROM orders WHERE status='delivered'")->fetch_assoc()['c'];

require_once $_SERVER['DOCUMENT_ROOT'] . '/Aplikasi_kopi/includes/header.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/Aplikasi_kopi/includes/navbar.php';
?>

<!-- HERO SECTION -->
<section class="hero">
    <div class="container">
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:60px;align-items:center;">

            <div class="hero-content">

                <div class="hero-badge">
                    ☕ Kopi Asli Manggarai
                </div>

                <h1>
                    Nikmati Cita Rasa
                    <span>Kopi Manggarai</span>
                </h1>

                <p>
                    Mey Coffee menghadirkan berbagai pilihan kopi khas Manggarai yang diproses dari biji kopi pilihan
                    petani lokal. Tersedia Kopi Biji Arabika, Kopi Biji Robusta, Bubuk Kopi Arabika,
                    Bubuk Kopi Robusta, Bubuk Kopi NCT, dan Bubuk Kopi Wuetan.
                </p>

                <div class="hero-actions">

                    <a href="/Aplikasi_kopi/buyer/products.php" class="btn btn-primary btn-lg">
                        🛒 Belanja Sekarang
                    </a>

                    <a href="/Aplikasi_kopi/buyer/products.php?type=biji" class="btn btn-outline btn-lg">
                        Lihat Kopi Biji
                    </a>

                </div>

                <div style="display:flex;gap:32px;margin-top:36px;">

                    <div>
                        <div style="font-size:1.5rem;font-weight:800;color:var(--primary);">
                            <?= $totalProducts ?>+
                        </div>
                        <div style="font-size:.8rem;color:var(--text-muted);">
                            Produk Kopi
                        </div>
                    </div>

                    <div style="width:1px;background:var(--border);"></div>

                    <div>
                        <div style="font-size:1.5rem;font-weight:800;color:var(--primary);">
                            <?= $totalOrders ?>+
                        </div>
                        <div style="font-size:.8rem;color:var(--text-muted);">
                            Pesanan
                        </div>
                    </div>

                    <div style="width:1px;background:var(--border);"></div>

                    <div>
                        <div style="font-size:1.5rem;font-weight:800;color:var(--primary);">
                            4.9★
                        </div>
                        <div style="font-size:.8rem;color:var(--text-muted);">
                            Rating
                        </div>
                    </div>

                </div>

            </div>

            <div style="display:flex;flex-direction:column;gap:16px;">

                <div
                    style="background:var(--bg-card);border:1px solid var(--border);border-radius:20px;padding:24px;display:flex;align-items:center;gap:16px;">

                    <div
                        style="width:56px;height:56px;background:rgba(200,112,58,.15);border-radius:14px;display:flex;align-items:center;justify-content:center;font-size:1.6rem;">
                        🫘
                    </div>

                    <div>
                        <div style="font-weight:700;">
                            Kopi Biji Arabika
                        </div>

                        <div style="color:var(--primary);font-weight:700;">
                            Rp 85.000
                        </div>

                        <div style="color:var(--accent);font-size:.8rem;">
                            ⭐⭐⭐⭐⭐ 4.9
                        </div>
                    </div>

                    <div style="margin-left:auto;">
                        <span class="badge badge-primary">
                            Terlaris
                        </span>
                    </div>

                </div>

                <div
                    style="background:var(--bg-card);border:1px solid var(--border);border-radius:20px;padding:24px;display:flex;align-items:center;gap:16px;">

                    <div
                        style="width:56px;height:56px;background:rgba(200,112,58,.15);border-radius:14px;display:flex;align-items:center;justify-content:center;font-size:1.6rem;">
                        ☕
                    </div>

                    <div>
                        <div style="font-weight:700;">
                            Bubuk Kopi Wuetan
                        </div>

                        <div style="color:var(--primary);font-weight:700;">
                            Rp 95.000
                        </div>

                        <div style="color:var(--accent);font-size:.8rem;">
                            ⭐⭐⭐⭐⭐ 4.9
                        </div>
                    </div>

                    <div style="margin-left:auto;">
                        <span class="badge badge-warning">
                            Premium
                        </span>
                    </div>

                </div>

                <div
                    style="background:linear-gradient(135deg,rgba(200,112,58,.2),rgba(44,24,16,.5));border:1px solid var(--border);border-radius:20px;padding:24px;text-align:center;">

                    <div style="font-size:1rem;font-weight:600;margin-bottom:6px;">
                        ☕ Produk Unggulan
                    </div>

                    <div style="color:var(--accent);font-weight:700;font-size:1.2rem;">
                        Kopi Manggarai Asli
                    </div>

                    <div style="color:var(--text-muted);font-size:.8rem;margin-top:4px;">
                        Arabika • Robusta • NCT • Wuetan
                    </div>

                </div>

            </div>

        </div>
    </div>
</section>
<!-- CATEGORIES -->
<section style="padding:60px 0;background:var(--bg-surface);">
    <div class="container">

        <div class="section-header">
            <div>
                <h2 class="section-title">Kategori Produk</h2>
                <p class="section-subtitle">
                    Pilih varian Kopi Manggarai favorit Anda
                </p>
            </div>
        </div>

        <div style="display:grid;grid-template-columns:repeat(5,1fr);gap:16px;">

            <?php
            $catIcons = ['🫘', '☕', '🌱', '⭐', '🎁'];
            $i = 0;

            $categories->data_seek(0);

            while ($cat = $categories->fetch_assoc()):
                $icon = $catIcons[$i % count($catIcons)];
                $i++;
                ?>

                <a href="/Aplikasi_kopi/buyer/products.php?category=<?= $cat['id'] ?>" style="background:var(--bg-card);
                border:1px solid var(--border);
                border-radius:16px;
                padding:24px 16px;
                text-align:center;
                text-decoration:none;">

                    <div style="font-size:2.2rem;margin-bottom:10px;">
                        <?= $icon ?>
                    </div>

                    <div style="font-weight:600;color:var(--text-primary);">
                        <?= htmlspecialchars($cat['name']) ?>
                    </div>

                </a>

            <?php endwhile; ?>

        </div>

    </div>
</section>


<!-- PRODUCT -->
<section style="padding:60px 0;">

    <div class="container">

        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:30px;">

            <div>

                <h2 class="section-title">
                    Produk Pilihan
                </h2>

                <p class="section-subtitle">
                    Kopi khas Manggarai dengan kualitas terbaik.
                </p>

            </div>

            <div style="display:flex;gap:10px;">

                <a href="/Aplikasi_kopi/buyer/products.php" class="btn btn-secondary btn-sm">
                    Semua
                </a>

                <a href="/Aplikasi_kopi/buyer/products.php?type=biji" class="btn btn-secondary btn-sm">
                    Kopi Biji
                </a>

                <a href="/Aplikasi_kopi/buyer/products.php?type=bubuk" class="btn btn-secondary btn-sm">
                    Bubuk Kopi
                </a>

                <a href="/Aplikasi_kopi/buyer/products.php" class="btn btn-primary btn-sm">
                    Lihat Semua →
                </a>

            </div>

        </div>

        <!-- Gunakan LOOP PRODUK yang sudah ada -->

        <!-- WHY CHOOSE US -->

        <section style="padding:60px 0;background:var(--bg-card);">

            <div class="container">

                <div style="text-align:center;margin-bottom:40px;">

                    <h2 style="font-size:1.8rem;font-weight:800;">

                        Mengapa Pilih
                        <span style="color:var(--primary);">
                            Mey Coffee?
                        </span>

                    </h2>

                    <p style="color:var(--text-muted);">

                        Nikmati cita rasa khas Kopi Manggarai dengan kualitas terbaik.

                    </p>

                </div>

                <?php

                $features = [

                    [
                        '🌱',
                        '100% Kopi Manggarai',
                        'Diolah dari biji kopi pilihan hasil perkebunan Manggarai.'
                    ],

                    [
                        '☕',
                        'Beragam Varian',
                        'Tersedia Kopi Biji Arabika, Kopi Biji Robusta, Bubuk Arabika, Bubuk Robusta, Bubuk NCT dan Bubuk Wuetan.'
                    ],

                    [
                        '📦',
                        'Pengemasan Aman',
                        'Produk dikemas dengan baik agar aroma dan kualitas kopi tetap terjaga.'
                    ],

                    [
                        '⭐',
                        'Kualitas Terbaik',
                        'Dipilih dari biji kopi berkualitas dengan cita rasa khas Manggarai.'
                    ]

                ];

                ?>

                <div style="display:grid;grid-template-columns:repeat(4,1fr);gap:24px;">

                    <?php foreach ($features as $f): ?>

                        <div
                            style="text-align:center;padding:28px 20px;background:var(--bg-surface);border:1px solid var(--border);border-radius:16px;">

                            <div style="font-size:2.5rem;margin-bottom:15px;">
                                <?= $f[0] ?>
                            </div>

                            <div style="font-weight:700;margin-bottom:10px;">
                                <?= $f[1] ?>
                            </div>

                            <div style="font-size:.85rem;color:var(--text-muted);line-height:1.6;">
                                <?= $f[2] ?>
                            </div>

                        </div>

                    <?php endforeach; ?>

                </div>

            </div>

        </section>



        <!-- PROMO -->

        <section style="padding:60px 0;">

            <div class="container">

                <div style="background:linear-gradient(135deg,var(--secondary),#3d1f10);
padding:50px;
border-radius:24px;
display:flex;
justify-content:space-between;
align-items:center;">

                    <div>

                        <div style="color:var(--primary);font-weight:700;margin-bottom:10px;">
                            ☕ Kopi Manggarai
                        </div>

                        <h2 style="font-size:2rem;font-weight:800;margin-bottom:10px;">
                            Rasakan Aroma Kopi Manggarai Asli
                        </h2>

                        <p style="color:var(--text-secondary);margin-bottom:20px;max-width:600px;">

                            Nikmati berbagai pilihan Kopi Biji Arabika,
                            Kopi Biji Robusta,
                            Bubuk Arabika,
                            Bubuk Robusta,
                            Bubuk NCT,
                            dan Bubuk Wuetan dengan kualitas terbaik.

                        </p>

                        <a href="/Aplikasi_kopi/buyer/products.php" class="btn btn-accent btn-lg">

                            Belanja Sekarang →

                        </a>

                    </div>

                    <div style="font-size:6rem;opacity:.3;">
                        ☕
                    </div>

                </div>

            </div>

        </section>

        <?php require_once $_SERVER['DOCUMENT_ROOT'] . '/Aplikasi_kopi/includes/footer.php'; ?>