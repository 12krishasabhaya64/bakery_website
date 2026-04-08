<?php 
require_once 'includes/db.php'; 
$rootPath=''; 
$pageTitle='Menu';

$activeCat = isset($_GET['cat']) ? (int)$_GET['cat'] : 0;
$categories = getCategories();
$products = getProducts($activeCat ?: null);

$categoryName = '';
if ($activeCat) {
    $cat = getCategoryById($activeCat);
    if ($cat) {
        $categoryName = $cat['name'];
        $pageTitle = $categoryName . ' - Menu';
    }
}
?>
<?php include 'includes/header.php'; ?>
<div class="page-hero">
  <div class="container">
    <h1><?= $categoryName ? htmlspecialchars($categoryName) : '🥖 Our Menu' ?></h1>
    <p>Fresh from the oven, crafted with love</p>
  </div>
</div>
<section class="section">
  <div class="container">
    <!-- Category Filter -->
    <div class="category-filter" style="display:flex;gap:12px;flex-wrap:wrap;margin-bottom:40px;justify-content:center">
      <a href="category.php" class="cat-filter-btn <?=!$activeCat?'active':''?>" 
         style="padding:10px 24px;border-radius:50px;background:<?=!$activeCat?'var(--amber)':'white'?>;color:<?=!$activeCat?'white':'var(--brown-mid)'?>;font-weight:600;font-size:14px;border:2px solid <?=!$activeCat?'var(--amber)':'var(--cream-dark)'?>;cursor:pointer;transition:all .3s;text-decoration:none;display:flex;align-items:center;gap:8px">
        All 🛒
      </a>
      <?php foreach($categories as $cat): ?>
      <a href="category.php?cat=<?=$cat['id']?>" 
         style="padding:10px 24px;border-radius:50px;background:<?=$activeCat==$cat['id']?'var(--amber)':'white'?>;color:<?=$activeCat==$cat['id']?'white':'var(--brown-mid)'?>;font-weight:600;font-size:14px;border:2px solid <?=$activeCat==$cat['id']?'var(--amber)':'var(--cream-dark)'?>;cursor:pointer;transition:all .3s;text-decoration:none;display:flex;align-items:center;gap:8px">
        <?=$cat['icon']?> <?=htmlspecialchars($cat['name'])?>
      </a>
      <?php endforeach; ?>
    </div>

    <!-- Sort & Count Bar -->
    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:28px;flex-wrap:wrap;gap:12px">
      <p style="color:var(--text-muted);font-size:15px"><strong style="color:var(--brown)"><?=count($products)?></strong> products found</p>
      <div style="display:flex;align-items:center;gap:12px">
        <select style="padding:10px 16px;border:2px solid var(--cream-dark);border-radius:var(--radius-sm);font-size:14px;outline:none;font-family:'DM Sans',sans-serif;cursor:pointer">
          <option>Sort: Popular</option><option>Price: Low to High</option><option>Price: High to Low</option><option>Rating</option>
        </select>
      </div>
    </div>

    <!-- Products Grid -->
    <div class="products-grid">
      <?php if (empty($products)): ?>
        <div style="text-align:center;padding:60px 20px;grid-column:1/-1">
          <div style="font-size:64px;margin-bottom:16px">🔍</div>
          <h3 style="font-family:'Playfair Display',serif;color:var(--brown);margin-bottom:8px">No products found</h3>
          <p style="color:var(--text-muted)">Try selecting a different category or check back later.</p>
        </div>
      <?php else: ?>
        <?php foreach($products as $p): ?>
        <div class="product-card" onclick="window.location='product.php?id=<?=$p['id']?>'">
          <div class="product-img">
            <?php if($p['badge']): ?><span class="product-badge <?=strtolower($p['badge'])?>"><?=$p['badge']?></span><?php endif; ?>
            <button class="wishlist-btn" onclick="event.stopPropagation();this.innerHTML=this.innerHTML=='❤️'?'🤍':'❤️'">🤍</button>
            <span style="font-size:80px"><?=$p['emoji']?></span>
          </div>
          <div class="product-body">
            <div class="product-cat"><?=htmlspecialchars($p['category_name'] ?? 'Bakery')?></div>
            <div class="product-name"><?=htmlspecialchars($p['name'])?></div>
            <div class="product-desc"><?=htmlspecialchars(substr($p['description'], 0, 70))?>...</div>
            <div class="product-meta">
              <span><span class="stars">★★★★★</span> <?=$p['rating']?></span>
              <span><i class="fas fa-comment"></i> <?=$p['reviews']?></span>
              <span><i class="fas fa-weight"></i> <?=$p['weight']?></span>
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
  </div>
</section>
<?php include 'includes/footer.php'; ?>
