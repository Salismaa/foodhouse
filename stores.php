<?php include "config.php"; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Stores — FoodHouse</title>
    <link rel="stylesheet" href="style.css">
    <style>
        /* ── BREADCRUMB ── */
        .breadcrumb {
            background: #f7f9f7;
            padding: 10px 60px;
            border-bottom: 1px solid #e2eae3;
            font-size: 13px;
            font-family: Arial, sans-serif;
            color: #6b7c6e;
        }
        .breadcrumb a { color: #6b7c6e; }
        .breadcrumb a:hover { color: #1a7a3c; }
        .breadcrumb strong { color: #1c2b1e; }

        /* ── STORES HERO HEADER ── */
        .stores-hero-header {
            background: white;
            padding: 28px 60px 24px;
            display: flex;
            align-items: center;
            gap: 28px;
            border-bottom: 1px solid #e2eae3;
        }
        .stores-hero-header img {
            width: 160px; height: 100px;
            object-fit: cover;
            border-radius: 10px;
            flex-shrink: 0;
        }
        .stores-hero-header .hero-img-fallback {
            width: 160px; height: 100px;
            background: linear-gradient(135deg, #e8f5ee, #b6d9c2);
            border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            font-size: 52px; flex-shrink: 0;
        }
        .stores-hero-text h1 {
            font-size: 30px; font-weight: 800;
            font-family: Arial, sans-serif;
            color: #1c2b1e; margin-bottom: 6px;
        }
        .stores-hero-text h1 span { color: #1a7a3c; }
        .stores-hero-text p {
            font-size: 15px; color: #6b7c6e;
            font-family: Arial, sans-serif;
        }
        .stores-hero-text p strong { color: #1c2b1e; }

        /* ── MAIN LAYOUT ── */
        .stores-layout {
            display: flex;
            align-items: flex-start;
            gap: 0;
            padding: 28px 60px 60px;
            background: #f7f9f7;
            min-height: 70vh;
        }



        /* ── STORES CONTENT ── */
        .stores-content { flex: 1; padding-left: 0; }

        .stores-topbar {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 20px;
            font-size: 13px;
            color: #6b7c6e;
            font-family: Arial, sans-serif;
        }
        .stores-topbar .tb-icon { font-size: 18px; }
        .stores-topbar a { color: #1a7a3c; font-weight: 600; }

        /* ── STORE CARDS GRID ── */
        .stores-grid-new {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 22px;
        }

        .store-card-new {
            background: white;
            border-radius: 10px;
            overflow: hidden;
            border: 1px solid #e2eae3;
            box-shadow: 0 2px 10px rgba(15,77,37,0.07);
            transition: all 0.22s;
        }
        .store-card-new:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 28px rgba(15,77,37,0.14);
            border-color: #b6d9c2;
        }

        /* image with badges */
        .scn-img-wrap {
            position: relative;
            height: 190px;
            overflow: hidden;
        }
        .scn-img-wrap img {
            width: 100%; height: 100%;
            object-fit: cover;
            display: block;
            transition: transform 0.3s;
        }
        .store-card-new:hover .scn-img-wrap img { transform: scale(1.05); }

        .scn-img-wrap .badge-free {
            position: absolute;
            top: 12px; left: 12px;
            background: #1a7a3c;
            color: white;
            font-size: 11px; font-weight: 700;
            padding: 4px 10px;
            border-radius: 4px;
            font-family: Arial, sans-serif;
        }
        .scn-img-wrap .badge-open {
            position: absolute;
            top: 12px; right: 12px;
            background: #ffd700;
            color: #1c2b1e;
            font-size: 11px; font-weight: 800;
            padding: 4px 10px;
            border-radius: 4px;
            font-family: Arial, sans-serif;
        }

        /* card body */
        .scn-body { padding: 16px 18px 18px; }
        .scn-body h3 {
            font-size: 18px; font-weight: 700;
            color: #1c2b1e; margin-bottom: 6px;
            font-family: Arial, sans-serif;
        }

        .scn-stars {
            display: flex; align-items: center; gap: 4px;
            margin-bottom: 5px;
        }
        .scn-stars .stars { color: #f59e0b; font-size: 14px; }
        .scn-stars .rating { font-size: 13px; font-weight: 700; color: #1c2b1e; font-family: Arial, sans-serif; }
        .scn-stars .reviews { font-size: 12px; color: #6b7c6e; font-family: Arial, sans-serif; }

        .scn-hours {
            font-size: 12px; color: #6b7c6e;
            margin-bottom: 14px;
            font-family: Arial, sans-serif;
        }

        .scn-shop-btn {
            display: block;
            width: 100%;
            background: #1a7a3c;
            color: white;
            text-align: center;
            padding: 12px;
            border-radius: 6px;
            font-size: 15px; font-weight: 700;
            font-family: Arial, sans-serif;
            transition: background 0.15s;
        }
        .scn-shop-btn:hover { background: #0f4d25; }

        /* ── TRUST STRIP ── */
        .trust-strip {
            background: #f5efe0;
            padding: 20px 60px;
            display: flex;
            justify-content: center;
            gap: 50px;
            flex-wrap: wrap;
            border-top: 1px solid #e2d8c0;
        }
        .trust-item {
            display: flex; align-items: center; gap: 8px;
            font-size: 14px; font-weight: 700;
            color: #1c2b1e; font-family: Arial, sans-serif;
        }
        .trust-item .ti-check {
            width: 26px; height: 26px;
            background: #1a7a3c;
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            color: white; font-size: 13px;
        }

        footer { margin-top: 0; }
    </style>
</head>
<body>

<?php include "navbar.php"; ?>

<!-- BREADCRUMB -->
<div class="breadcrumb">
    <a href="index.php">Home</a> &rsaquo; <strong>Stores</strong>
</div>

<!-- HERO HEADER -->
<div class="stores-hero-header">
    <div class="hero-img-fallback">🏪</div>
    <div class="stores-hero-text">
        <h1>Shop from <span>Local Stores</span></h1>
        <p>Buy fresh groceries from your <strong>favorite nearby stores.</strong></p>
    </div>
</div>

<!-- MAIN LAYOUT -->
<div class="stores-layout">

    <!-- STORES CONTENT -->
    <div class="stores-content">

        <div class="stores-topbar">
            <span class="tb-icon">🏪</span>
            &rsaquo; <a href="stores.php">Stores</a>
        </div>

        <!-- STORE CARDS -->
        <div class="stores-grid-new">
        <?php
        // Assign fake-but-consistent star ratings per store id
        $ratings = [4.8, 4.7, 4.6, 4.5, 4.7, 4.6];
        $review_counts = [320, 280, 310, 350, 230, 270];

        $result = mysqli_query($conn, "SELECT * FROM stores ORDER BY id ASC");
        $i = 0;
        while($row = mysqli_fetch_assoc($result)):
            $rating = $ratings[$i % count($ratings)];
            $reviews = $review_counts[$i % count($review_counts)];
            $full_stars = floor($rating);
            $half = ($rating - $full_stars) >= 0.5 ? 1 : 0;
            $star_html = str_repeat('★', $full_stars) . ($half ? '½' : '') . str_repeat('☆', 5 - $full_stars - $half);
        ?>
            <div class="store-card-new">
                <div class="scn-img-wrap">
                    <img src="<?php echo htmlspecialchars($row['image']); ?>"
                         alt="<?php echo htmlspecialchars($row['store_name']); ?>"
                         onerror="this.src='https://placehold.co/600x300/e8f5ee/1a7a3c?text=🏪'">
                    <span class="badge-free">Free Delivery</span>
                    <span class="badge-open">OPEN</span>
                </div>
                <div class="scn-body">
                    <h3><?php echo htmlspecialchars($row['store_name']); ?></h3>
                    <div class="scn-stars">
                        <span class="stars"><?php echo $star_html; ?></span>
                        <span class="rating"><?php echo $rating; ?></span>
                        <span class="reviews"><?php echo $reviews; ?> Reviews</span>
                    </div>
                    <div class="scn-hours">Open from 8 AM – 9 PM</div>
                    <a href="store.php?id=<?php echo $row['id']; ?>" class="scn-shop-btn">Shop Now</a>
                </div>
            </div>
        <?php $i++; endwhile; ?>
        </div>

    </div><!-- /stores-content -->
</div><!-- /stores-layout -->

<!-- TRUST STRIP -->
<div class="trust-strip">
    <div class="trust-item"><span class="ti-check">✓</span> Trusted by Local Stores</div>
    <div class="trust-item"><span class="ti-check">✓</span> 100% Fresh Products</div>
    <div class="trust-item"><span class="ti-check">✓</span> Secure Payment</div>
</div>

<footer>
    <p>© 2026 <span>FoodHouse</span>. All rights reserved.</p>
</footer>



</body>
</html>
