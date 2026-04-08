<?php 
require_once 'includes/db.php'; 
$rootPath=''; 
$pageTitle='Home - Fresh Artisan Bakery';

// Get data from database
$categories = getCategories();
$featuredProducts = getProducts(null, 8, true); // Get featured products

// Sample reviews (can be moved to database later)
$reviews = [
  ['name'=>'Priya Sharma','rating'=>5,'text'=>'Absolutely divine! The sourdough was perfectly tangy and the crust was crispy. Will definitely order again!','date'=>'2 days ago','emoji'=>'P'],
  ['name'=>'Rahul Mehta','rating'=>5,'text'=>'Best chocolate cake in Rajkot! The truffle layers were so rich and delivery was super fast.','date'=>'1 week ago','emoji'=>'R'],
  ['name'=>'Ananya Patel','rating'=>4,'text'=>'Loved the almond croissants! Buttery and flaky perfection every single time.','date'=>'2 weeks ago','emoji'=>'A'],
];
?>
<?php include 'includes/header.php'; ?>
<!-- HERO -->
<section class="hero">
  <div class="hero-bg-text">BAKERY</div>
  <div class="hero-particles">
    <?php $emojis=[['🍞','15%','20%','6s','0s'],['🎂','80%','15%','7s','1s'],['🥐','10%','70%','5s','2s'],['🍪','85%','65%','8s','0.5s'],['🧁','50%','80%','6s','1.5s'],['🍩','70%','40%','7s','0.8s']]; foreach($emojis as $e): ?>
    <span class="particle" style="left:<?=$e[1]?>;top:<?=$e[2]?>;--dur:<?=$e[3]?>;--delay:<?=$e[4]?>"><?=$e[0]?></span>
    <?php endforeach; ?>
  </div>
  <div class="hero-content">
    <div class="hero-text">
      <div class="hero-badge">⭐ Rajkot's #1 Artisan Bakery</div>
      <h1>Baked with <em>Love</em>, Delivered Fresh</h1>
      <p class="hero-desc">Experience the magic of handcrafted breads, dreamy cakes & flaky pastries — made fresh every morning from the finest ingredients.</p>
      <div class="hero-btns">
        <a href="category.php" class="btn-hero-primary"><i class="fas fa-store"></i> Explore Menu</a>
        <a href="about.php" class="btn-hero-secondary">Our Story</a>
      </div>
      <div class="hero-stats">
        <div class="stat"><span class="stat-num">500+</span><span class="stat-label">Daily Orders</span></div>
        <div class="stat"><span class="stat-num">4.9★</span><span class="stat-label">Rating</span></div>
        <div class="stat"><span class="stat-num">14yr</span><span class="stat-label">Experience</span></div>
        <div class="stat"><span class="stat-num">50+</span><span class="stat-label">Products</span></div>
      </div>
    </div>
    <div class="hero-visual">
      <div class="hero-main-emoji">🥖</div>
      <div class="hero-float-cards">
        <div class="float-card" style="--dur:5s;--delay:0s">🚚 Free delivery above ₹499</div>
        <div class="float-card" style="--dur:6s;--delay:1s">⏱ Fresh every morning</div>
        <div class="float-card" style="--dur:4s;--delay:0.5s">🏆 Award winning bakery</div>
      </div>
    </div>
  </div>
</section>

<!-- CATEGORIES -->
<section class="section section-alt">
  <div class="container">
    <div class="section-header">
      <div class="section-tag">Browse by Category</div>
      <h2 class="section-title">What Are You Craving?</h2>
      <p class="section-desc">From crusty artisan breads to decadent cakes — find your perfect bake</p>
    </div>
    <div class="categories-grid">
      <?php if (empty($categories)): ?>
        <p style="text-align:center;color:var(--text-muted);grid-column:1/-1">No categories available yet.</p>
      <?php else: ?>
        <?php foreach($categories as $cat): ?>
        <a href="category.php?cat=<?=$cat['id']?>" class="cat-card" style="text-decoration:none">
          <span class="cat-emoji"><?=$cat['icon']?></span>
          <div class="cat-name"><?=htmlspecialchars($cat['name'])?></div>
          <div class="cat-count">View Products</div>
        </a>
        <?php endforeach; ?>
      <?php endif; ?>
    </div>
  </div>
</section>

<!-- FEATURED PRODUCTS -->
<section class="section">
  <div class="container">
    <div class="section-header">
      <div class="section-tag">⭐ Customer Favourites</div>
      <h2 class="section-title">Bestselling Bakes</h2>
      <p class="section-desc">Our most loved creations, fresh from the oven to your door</p>
    </div>
    <div class="products-grid">
      <?php if (empty($featuredProducts)): ?>
        <p style="text-align:center;color:var(--text-muted);grid-column:1/-1;padding:40px">No products available yet. Check back soon!</p>
      <?php else: ?>
        <?php foreach($featuredProducts as $p): ?>
        <div class="product-card" onclick="window.location='product.php?id=<?=$p['id']?>'">
          <div class="product-img">
            <?php if($p['badge']): ?><span class="product-badge <?=strtolower($p['badge'])?>"><?=$p['badge']?></span><?php endif; ?>
            <button class="wishlist-btn" onclick="event.stopPropagation();this.innerHTML=this.innerHTML=='❤️'?'🤍':'❤️'">🤍</button>
            <span style="font-size:80px"><?=$p['emoji']?></span>
          </div>
          <div class="product-body">
            <div class="product-cat"><?=htmlspecialchars($p['category_name'] ?? 'Bakery')?></div>
            <div class="product-name"><?=htmlspecialchars($p['name'])?></div>
            <div class="product-desc"><?=htmlspecialchars(substr($p['description'], 0, 80))?>...</div>
            <div class="product-meta">
              <span><span class="stars">★★★★★</span> <?=$p['rating']?></span>
              <span><i class="fas fa-comment"></i> <?=$p['reviews']?></span>
              <span><i class="fas fa-clock"></i> <?=$p['prep_time']?></span>
            </div>
            <div class="product-footer">
              <div>
                <span class="price">₹<?=$p['price']?></span>
                <?php if($p['original_price'] && $p['original_price'] > $p['price']): ?>
                <span class="price-orig">₹<?=$p['original_price']?></span>
                <?php endif; ?>
              </div>
              <button class="btn-add-cart" onclick="event.stopPropagation();addToCart(<?=$p['id']?>,'<?=addslashes($p['name'])?>',<?=$p['price']?>,'<?=addslashes($p['emoji'])?>')">
                <i class="fas fa-plus"></i> Add
              </button>
            </div>
          </div>
        </div>
        <?php endforeach; ?>
      <?php endif; ?>
    </div>
    <div style="text-align:center;margin-top:40px"><a href="category.php" class="btn-hero-primary">View All Products <i class="fas fa-arrow-right"></i></a></div>
  </div>
</section>

<!-- FEATURES -->
<section class="section section-alt">
  <div class="container">
    <div class="section-header">
      <div class="section-tag">Why BreadBliss?</div>
      <h2 class="section-title">The BreadBliss Promise</h2>
    </div>
    <div class="features-grid">
      <div class="feature-card"><div class="feature-icon">🌅</div><h3 class="feature-title">Baked Fresh Daily</h3><p class="feature-desc">Every product is baked fresh each morning using traditional recipes and premium ingredients.</p></div>
      <div class="feature-card"><div class="feature-icon">🚚</div><h3 class="feature-title">Fast Delivery</h3><p class="feature-desc">Live GPS tracking and delivery in 30-45 minutes to your doorstep across Rajkot.</p></div>
      <div class="feature-card"><div class="feature-icon">🌿</div><h3 class="feature-title">Natural Ingredients</h3><p class="feature-desc">No artificial preservatives. Pure, natural ingredients sourced from trusted local farmers.</p></div>
      <div class="feature-card"><div class="feature-icon">💳</div><h3 class="feature-title">Secure Payment</h3><p class="feature-desc">Multiple payment options — UPI, Cards, Net Banking, and Cash on Delivery.</p></div>
    </div>
  </div>
</section>

<!-- OFFER BANNER -->
<section class="section">
  <div class="container">
    <div class="offer-banner">
      <div>
        <div class="offer-title">🎉 First Order Special!</div>
        <div class="offer-desc">Get 20% off on your first order above ₹299. Limited time offer!</div>
        <div class="offer-code">BREAD20</div>
      </div>
      <a href="category.php" class="btn-offer">Order Now →</a>
    </div>
  </div>
</section>

<!-- TESTIMONIALS -->
<section class="section section-alt">
  <div class="container">
    <div class="section-header">
      <div class="section-tag">💬 Happy Customers</div>
      <h2 class="section-title">What People Are Saying</h2>
    </div>
    <div class="testimonials-grid">
      <?php foreach($reviews as $r): ?>
      <div class="testimonial-card">
        <div class="testi-stars"><?= str_repeat('★', $r['rating']) ?></div>
        <div class="testi-text">"<?=$r['text']?>"</div>
        <div class="testi-author">
          <div class="testi-avatar"><?=$r['emoji']?></div>
          <div><div class="testi-name"><?=$r['name']?></div><div class="testi-product"><?=$r['date']?></div></div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<?php include 'includes/footer.php'; ?>
