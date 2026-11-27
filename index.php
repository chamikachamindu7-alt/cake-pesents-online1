<?php
require_once __DIR__ . '/includes/db.php';
$products = $pdo->query("SELECT * FROM products WHERE active=1 ORDER BY id DESC")->fetchAll();
$categories = $pdo->query("SELECT DISTINCT category FROM products WHERE active=1 ORDER BY category")->fetchAll(PDO::FETCH_COLUMN);
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
  <title>CAKE PRESENTS | Every Celebration Deserves a Beautiful Cake</title>
  <meta name="description" content="Order beautiful, freshly made cakes in Sri Lanka from CAKE PRESENTS.">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<header class="site-header">
  <a class="brand" href="index.php"><span class="brand-mark">✿</span><span>CAKE <b>PRESENTS</b><small>BAKED WITH LOVE</small></span></a>
  <button class="menu-toggle" aria-label="Toggle navigation">☰</button>
  <nav id="main-nav"><a href="#home">Home</a><a href="#shop">Shop Cakes</a><a href="#about">Our Story</a><a href="#contact">Contact</a></nav>
  <button class="cart-button" id="open-cart">Cart <span id="cart-count">0</span></button>
</header>
<main>
<section class="hero" id="home">
  <div class="hero-copy"><p class="eyebrow">MADE FRESH • MADE WITH LOVE</p><h1>Make every moment <em>sweeter.</em></h1>
    <p>Beautiful cakes, unforgettable celebrations. Discover your next favourite treat at CAKE PRESENTS.</p>
    <a class="btn btn-primary" href="#shop">Explore our cakes <span>→</span></a>
    <div class="hero-note">✦ Freshly prepared in Sri Lanka</div>
  </div>
  <div class="hero-photo"><img src="https://images.unsplash.com/photo-1578985545062-69928b1d9587?auto=format&fit=crop&w=1200&q=85" alt="Beautiful decorated celebration cake"><div class="photo-tag">A little sweetness<br><b>goes a long way</b></div></div>
</section>
<section class="promise"><div>♡ <span><b>Made with love</b><small>Care in every layer</small></span></div><div>✧ <span><b>Fresh ingredients</b><small>Quality you can taste</small></span></div><div>⌂ <span><b>Islandwide orders</b><small>Delivery options available</small></span></div></section>
<section class="section" id="shop">
  <div class="section-heading"><div><p class="eyebrow">OUR CAKE COLLECTION</p><h2>Find your <em>perfect slice.</em></h2></div><p>From everyday treats to once-in-a-lifetime celebrations.</p></div>
  <div class="shop-tools"><input id="search" type="search" placeholder="Search cakes..."><select id="category"><option value="">All categories</option><?php foreach($categories as $c): ?><option><?= htmlspecialchars($c) ?></option><?php endforeach; ?></select><select id="sort"><option value="default">Featured</option><option value="low">Price: low to high</option><option value="high">Price: high to low</option></select></div>
  <div class="product-grid" id="product-grid">
  <?php foreach($products as $p): ?>
    <article class="product-card" data-name="<?= htmlspecialchars(strtolower($p['name'])) ?>" data-category="<?= htmlspecialchars($p['category']) ?>" data-price="<?= (float)$p['price'] ?>">
      <div class="product-image"><img src="<?= htmlspecialchars($p['image_url']) ?>" alt="<?= htmlspecialchars($p['name']) ?>" loading="lazy"><span><?= htmlspecialchars($p['category']) ?></span></div>
      <div class="product-info"><h3><?= htmlspecialchars($p['name']) ?></h3><p><?= htmlspecialchars($p['description']) ?></p><div class="product-bottom"><strong>Rs. <?= number_format($p['price'],2) ?></strong><button class="add-btn" data-id="<?= (int)$p['id'] ?>" data-name="<?= htmlspecialchars($p['name'],ENT_QUOTES) ?>" data-price="<?= (float)$p['price'] ?>" data-image="<?= htmlspecialchars($p['image_url'],ENT_QUOTES) ?>">Add +</button></div></div>
    </article>
  <?php endforeach; ?>
  </div>
  <?php if (!$products): ?><p class="empty">Our cake collection is being prepared. Please check back soon!</p><?php endif; ?>
</section>
<section class="story" id="about"><div class="story-image"><img src="https://images.unsplash.com/photo-155 cakes?auto=format&fit=crop&w=900&q=80" onerror="this.src='https://images.unsplash.com/photo-1486427944299-d1955d23e34d?auto=format&fit=crop&w=900&q=80'" alt="Fresh bakery treats"></div><div><p class="eyebrow">A SWEET LITTLE STORY</p><h2>Good cakes.<br><em>Great memories.</em></h2><p>At CAKE PRESENTS, we believe every celebration deserves something special. Choose a cake for birthdays, anniversaries, family gatherings, or simply because today is worth celebrating.</p><a class="text-link" href="#shop">Discover the collection →</a></div></section>
<section class="contact section" id="contact"><p class="eyebrow">LET'S MAKE IT SPECIAL</p><h2>Have a custom cake in mind?</h2><p>Tell us what you are celebrating and we’ll help you choose a sweet centrepiece.</p><a class="btn btn-primary" href="https://wa.me/94770000000?text=Hello%20CAKE%20PRESENTS%2C%20I%20would%20like%20to%20order%20a%20cake." target="_blank" rel="noopener">Chat on WhatsApp</a><small>Replace this sample number with your business WhatsApp number.</small></section>
</main>
<footer><a class="brand" href="#">✿ CAKE <b>PRESENTS</b></a><p>Every celebration deserves a beautiful cake.</p><small>© <?= date('Y') ?> CAKE PRESENTS. All rights reserved.</small></footer>
<div class="cart-overlay" id="cart-overlay"></div><aside class="cart-drawer" id="cart-drawer" aria-label="Shopping cart"><div class="cart-head"><h2>Your basket</h2><button id="close-cart" aria-label="Close cart">×</button></div><div id="cart-items"></div><div class="cart-total"><span>Total</span><b id="cart-total">Rs. 0.00</b></div><button class="btn btn-primary checkout-btn" id="checkout">Continue to checkout</button></aside>
<div class="modal-backdrop" id="checkout-modal"><form class="checkout-form" id="order-form"><button type="button" class="modal-close" id="close-checkout">×</button><p class="eyebrow">JUST ONE MORE STEP</p><h2>Delivery details</h2><label>Full name<input name="customer_name" required></label><label>Phone number<input name="phone" required pattern="[0-9+ ]{9,15}"></label><label>Email address<input name="email" type="email"></label><label>Delivery address<textarea name="address" required></textarea></label><label>City<input name="city" required></label><label>Preferred delivery date<input name="delivery_date" type="date" required></label><label>Payment method<select name="payment_method"><option>Cash on Delivery</option><option>Bank Transfer</option></select></label><label>Special instructions<textarea name="notes"></textarea></label><div class="checkout-summary" id="checkout-summary"></div><button class="btn btn-primary" type="submit">Place order</button><p class="form-message" id="form-message"></p></form></div>
<script src="assets/app.js"></script>
</body></html>