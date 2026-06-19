<?php include "config.php"; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FoodHouse — Fresh Groceries Delivered</title>
    <link rel="stylesheet" href="style.css">
    <style>


        /* ── HERO ── */
        .hero-section {
            background: linear-gradient(135deg, #145c26 0%, #1e7a35 45%, #2d9e4f 100%);
            min-height: 360px;
            display: flex;
            align-items: stretch;
            position: relative;
            overflow: hidden;
        }
        .hero-left {
            flex: 1;
            padding: 60px 50px 60px 70px;
            position: relative;
            z-index: 2;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }
        .hero-left h1 {
            font-size: 54px;
            font-weight: 900;
            color: white;
            line-height: 1.1;
            margin-bottom: 8px;
            font-family: Arial Black, Arial, sans-serif;
            text-shadow: 0 2px 10px rgba(0,0,0,0.25);
        }
        .hero-left h1 .yellow { color: #ffd700; font-style: italic; }
        .hero-left p {
            color: rgba(255,255,255,0.92);
            font-size: 16px;
            margin: 14px 0 28px;
            line-height: 1.65;
            font-family: Arial, sans-serif;
            max-width: 380px;
        }
        .hero-shop-btn {
            display: inline-block;
            background: #e53e3e;
            color: white;
            padding: 15px 36px;
            border-radius: 7px;
            font-size: 16px;
            font-weight: 700;
            font-family: Arial, sans-serif;
            transition: all 0.2s;
            box-shadow: 0 4px 18px rgba(229,62,62,0.45);
            width: fit-content;
            letter-spacing: 0.2px;
        }
        .hero-shop-btn:hover { background: #c53030; transform: translateY(-3px); box-shadow: 0 8px 24px rgba(229,62,62,0.5); }

        .hero-right {
            flex: 0 0 440px;
            position: relative;
            z-index: 2;
            overflow: hidden;
        }
        .hero-right img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: center;
            display: block;
        }
        .hero-right-fallback {
            width: 100%;
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 130px;
            filter: drop-shadow(0 8px 20px rgba(0,0,0,0.3));
        }

        /* ── FEATURE STRIP ── */
        .feature-strip {
            background: white;
            border-bottom: 2px solid #eef3ef;
            padding: 20px 60px;
            display: grid;
            grid-template-columns: repeat(3, 1fr);
        }
        .fsi {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 0 28px;
            border-right: 1px solid #e0e8e1;
        }
        .fsi:first-child { padding-left: 0; }
        .fsi:last-child { border-right: none; }
        .fsi-icon { font-size: 36px; flex-shrink: 0; }
        .fsi-text h4 { font-size: 14px; font-weight: 700; color: #1c2b1e; margin-bottom: 2px; font-family: Arial, sans-serif; }
        .fsi-text p { font-size: 12px; color: #6b7c6e; font-family: Arial, sans-serif; }

        /* ── SECTION HEADING ── */
        .sec-head {
            text-align: center;
            padding: 40px 20px 22px;
        }
        .sec-head h2 {
            font-size: 26px;
            font-weight: 800;
            color: #1c2b1e;
            font-family: Arial, sans-serif;
            display: inline-block;
            position: relative;
            padding-bottom: 10px;
        }
        .sec-head h2::after {
            content: '';
            position: absolute;
            bottom: 0; left: 50%; transform: translateX(-50%);
            width: 50px; height: 3px;
            background: #1a7a3c;
            border-radius: 2px;
        }
        .sec-head h2 .red { color: #e53e3e; }

        /* ── CATEGORIES ── */
        .cat-section { background: #f7f9f7; padding-bottom: 30px; }
        .cat-scroll {
            display: flex;
            gap: 12px;
            padding: 0 60px 10px;
            overflow-x: auto;
            scrollbar-width: none;
        }
        .cat-scroll::-webkit-scrollbar { display: none; }
        .cat-chip {
            display: flex;
            align-items: center;
            gap: 10px;
            background: white;
            border: 1.5px solid #dde8df;
            border-radius: 10px;
            padding: 10px 18px;
            white-space: nowrap;
            cursor: pointer;
            transition: all 0.18s;
            flex-shrink: 0;
            text-decoration: none;
        }
        .cat-chip:hover { border-color: #1a7a3c; background: #edf7f1; transform: translateY(-2px); box-shadow: 0 4px 12px rgba(15,77,37,0.1); }
        .cat-chip .cc-emoji { font-size: 28px; }
        .cat-chip h4 { font-size: 13px; font-weight: 700; color: #1c2b1e; margin-bottom: 1px; font-family: Arial, sans-serif; }
        .cat-chip p { font-size: 11px; color: #6b7c6e; font-family: Arial, sans-serif; }

        /* ── FEATURED PRODUCTS ── */
        .featured-sec { background: #f7f9f7; padding-bottom: 50px; }
        .fp-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(205px, 1fr));
            gap: 18px;
            padding: 0 60px;
        }
        .fp-card {
            background: white;
            border-radius: 10px;
            overflow: hidden;
            border: 1px solid #e2eae3;
            box-shadow: 0 2px 8px rgba(15,77,37,0.06);
            transition: all 0.22s;
        }
        .fp-card:hover { transform: translateY(-6px); box-shadow: 0 12px 28px rgba(15,77,37,0.13); border-color: #b6d9c2; }
        .fp-img-wrap { overflow: hidden; height: 165px; }
        .fp-img {
            width: 100%; height: 100%;
            object-fit: cover;
            transition: transform 0.3s;
            display: block;
        }
        .fp-card:hover .fp-img { transform: scale(1.05); }
        .fp-body { padding: 12px 14px 14px; }
        .fp-body h3 { font-size: 14px; font-weight: 700; color: #1c2b1e; margin-bottom: 3px; font-family: Arial, sans-serif; }
        .fp-store { font-size: 11px; color: #6b7c6e; margin-bottom: 8px; font-family: Arial, sans-serif; }
        .fp-price-row { display: flex; align-items: center; justify-content: space-between; margin-bottom: 10px; }
        .fp-price { font-size: 19px; font-weight: 800; color: #e53e3e; font-family: Arial, sans-serif; }
        .fp-btn {
            display: flex;
            align-items: center;
            justify-content: space-between;
            width: 100%;
            background: #1a7a3c;
            color: white;
            border: none;
            border-radius: 6px;
            padding: 9px 12px;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
            transition: background 0.15s;
            text-decoration: none;
            font-family: Arial, sans-serif;
        }
        .fp-btn:hover { background: #0f4d25; }
        .fp-btn .fp-plus {
            width: 20px; height: 20px;
            background: rgba(255,255,255,0.22);
            border-radius: 4px;
            display: flex; align-items: center; justify-content: center;
            font-size: 15px;
        }

        /* ── DEALS BANNER ── */
        .deals-wrap { padding: 0 60px 50px; }
        .deals-banner {
            border-radius: 12px;
            overflow: hidden;
            background: #f5efe0;
            position: relative;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 28px 44px;
            gap: 20px;
            min-height: 90px;
        }
        .deals-banner::before {
            content: '';
            position: absolute; inset: 0;
            background: url('images/deals-bg.jpg') center/cover no-repeat;
            opacity: 0.15;
        }
        .deals-text {
            position: relative; z-index: 1;
            font-size: 24px; font-weight: 800;
            color: #1c2b1e;
            font-family: Arial, sans-serif;
        }
        .deals-text .red { color: #e53e3e; }
        .deals-btn {
            position: relative; z-index: 1;
            background: #1a7a3c; color: white;
            padding: 13px 28px;
            border-radius: 8px;
            font-size: 15px; font-weight: 700;
            font-family: Arial, sans-serif;
            white-space: nowrap;
            transition: background 0.15s;
        }
        .deals-btn:hover { background: #0f4d25; }

        /* ── WHY SHOP ── */
        .why-sec { background: white; padding: 0 60px 56px; }
        .why-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 18px;
            max-width: 900px;
            margin: 0 auto;
        }
        .why-card {
            border: 1.5px solid #e2eae3;
            border-radius: 12px;
            padding: 24px 20px;
            display: flex;
            align-items: flex-start;
            gap: 14px;
            transition: all 0.2s;
        }
        .why-card:hover { border-color: #1a7a3c; box-shadow: 0 6px 18px rgba(15,77,37,0.1); transform: translateY(-4px); }
        .why-icon { font-size: 40px; flex-shrink: 0; }
        .why-text h4 { font-size: 14px; font-weight: 700; color: #1c2b1e; margin-bottom: 4px; font-family: Arial, sans-serif; }
        .why-text p { font-size: 12px; color: #6b7c6e; line-height: 1.5; font-family: Arial, sans-serif; }

        /* ── TRUST STRIP ── */
        .trust-strip {
            background: #1a7a3c;
            padding: 18px 60px;
            display: flex;
            justify-content: center;
            gap: 44px;
            flex-wrap: wrap;
        }
        .trust-item {
            display: flex;
            align-items: center;
            gap: 8px;
            color: white;
            font-size: 13px;
            font-weight: 600;
            font-family: Arial, sans-serif;
        }
        .trust-item::before { content: '✅'; font-size: 15px; }

        footer { margin-top: 0; }
    </style>
</head>
<body>

<?php include "navbar.php"; ?>

<!-- HERO BANNER -->
<section class="hero-section">
    <div class="hero-left">
        <h1>Shop Local.<br><span class="yellow">Fresh &amp; Fast!</span></h1>
        <p>Order from your favorite local stores<br>&amp; get groceries delivered to your door.</p>
        <a href="stores.php" class="hero-shop-btn">Start Shopping</a>
    </div>
    <div class="hero-right">
        <img src="images/hero-delivery.png"
             alt="Fresh groceries"
             onerror="this.style.display='none'; this.parentElement.querySelector('.hero-right-fallback').style.display='flex'">
        <div class="hero-right-fallback" style="display:none;">🛒</div>
    </div>
</section>

<!-- FEATURE STRIP -->
<div class="feature-strip">
    <div class="fsi">
        <span class="fsi-icon">🏪</span>
        <div class="fsi-text">
            <h4>Support Local Stores</h4>
            <p>Best Products from Nearby Shops</p>
        </div>
    </div>
    <div class="fsi">
        <span class="fsi-icon">🚚</span>
        <div class="fsi-text">
            <h4>Fast Delivery</h4>
            <p>Delivered in Minutes</p>
        </div>
    </div>
    <div class="fsi">
        <span class="fsi-icon">🔒</span>
        <div class="fsi-text">
            <h4>Easy &amp; Secure Checkout</h4>
            <p>Safe &amp; Convenient Payments</p>
        </div>
    </div>
</div>

<!-- POPULAR CATEGORIES -->
<section class="cat-section">
    <div class="sec-head"><h2>Popular Categories</h2></div>
    <div class="cat-scroll">
        <a href="search.php?q=fruit" class="cat-chip">
            <span class="cc-emoji">🍎</span>
            <div><h4>Fruit &amp; Vegetables</h4><p>Fresh from farms</p></div>
        </a>
        <a href="search.php?q=dairy" class="cat-chip">
            <span class="cc-emoji">🥛</span>
            <div><h4>Dairy &amp; Eggs</h4><p>Farm fresh daily</p></div>
        </a>
        <a href="search.php?q=snacks" class="cat-chip">
            <span class="cc-emoji">🍿</span>
            <div><h4>Snacks &amp; Beverages</h4><p>Tasty treats</p></div>
        </a>
        <a href="search.php?q=bakery" class="cat-chip">
            <span class="cc-emoji">🍞</span>
            <div><h4>Bakery &amp; Seaood</h4><p>Freshly baked</p></div>
        </a>
        <a href="search.php?q=household" class="cat-chip">
            <span class="cc-emoji">🧴</span>
            <div><h4>Household Items</h4><p>Daily essentials</p></div>
        </a>
        <a href="stores.php" class="cat-chip">
            <span class="cc-emoji">🛒</span>
            <div><h4>All Products</h4><p>Browse everything</p></div>
        </a>
    </div>
</section>

<!-- FEATURED PRODUCTS -->
<section class="featured-sec">
    <div class="sec-head"><h2>Featured Products</h2></div>
    <div class="fp-grid">
    <?php
    $products = mysqli_query($conn,
        "SELECT p.*, s.store_name FROM products p
         JOIN stores s ON p.store_id = s.id
         ORDER BY p.id DESC LIMIT 8");
    while($p = mysqli_fetch_assoc($products)):
    ?>
        <div class="fp-card">
            <div class="fp-img-wrap">
                <img class="fp-img"
                     src="<?php echo htmlspecialchars($p['image']); ?>"
                     alt="<?php echo htmlspecialchars($p['name']); ?>"
                     onerror="this.src='https://placehold.co/400x300/e8f5ee/1a7a3c?text=🛒'">
            </div>
            <div class="fp-body">
                <h3><?php echo htmlspecialchars($p['name']); ?></h3>
                <p class="fp-store">📍 <?php echo htmlspecialchars($p['store_name']); ?></p>
                <div class="fp-price">Rs <?php echo number_format($p['price'], 2); ?></div>
                <a href="addToCart.php?product_id=<?php echo $p['id']; ?>" class="fp-btn">
                    Add to Cart <span class="fp-plus">+</span>
                </a>
            </div>
        </div>
    <?php endwhile; ?>
    </div>
</section>

<!-- DEALS BANNER -->
<div class="deals-wrap">
    <div class="deals-banner">
        <div class="deals-text">Save More with Local <span class="red">Store Deals!</span></div>
        <a href="stores.php" class="deals-btn">View Offers</a>
    </div>
</div>

<!-- WHY SHOP -->
<section class="why-sec">
    <div class="sec-head">
        <h2>Why Shop with <span class="red">Food</span> House?</h2>
    </div>
    <div class="why-grid">
        <div class="why-card">
            <span class="why-icon">🏪</span>
            <div class="why-text">
                <h4>Shop Nearby Stores</h4>
                <p>Wide Selection of Local Products</p>
            </div>
        </div>
        <div class="why-card">
            <span class="why-icon">🚴</span>
            <div class="why-text">
                <h4>Quick Delivery</h4>
                <p>Groceries Delivered to Your Doorstep</p>
            </div>
        </div>
        <div class="why-card">
            <span class="why-icon">🏷️</span>
            <div class="why-text">
                <h4>Best Prices &amp; Offers</h4>
                <p>Exclusive Deals &amp; Discounts</p>
            </div>
        </div>
    </div>
</section>

<!-- TRUST STRIP -->
<div class="trust-strip">
    <div class="trust-item">Trusted by Local Stores</div>
    <div class="trust-item">100% Fresh Products</div>
    <div class="trust-item">Secure Payment</div>
    <div class="trust-item">24/7 Customer Support</div>
</div>

<footer>
    <p>© 2026 <span>FoodHouse</span>. All rights reserved. Made with 🌿 for fresh living.</p>
</footer>

</body>
</html>
