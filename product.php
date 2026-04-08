<?php 
require_once 'includes/db.php'; 
$rootPath='';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$p = getProductById($id);

if (!$p) {
    header('Location: category.php');
    exit;
}

$pageTitle = $p['name'];
$related = getProducts($p['category_id'], 4);
// Remove current product from related
$related = array_filter($related, fn($x) => $x['id'] != $p['id']);
$related = array_slice(array_values($related), 0, 3);
?>
<?php include 'includes/header.php'; ?>
<section class="section section-alt">
  <div class="container">
    <div class="breadcrumb">
      <a href="index.php">Home</a><span>›</span>
      <a href="category.php">Menu</a><span>›</span>
      <?php if ($p['category_id']): ?>
      <a href="category.php?cat=<?=$p['category_id']?>"><?=htmlspecialchars($p['category_name'] ?? 'Category')?></a><span>›</span>
      <?php endif; ?>
      <?=htmlspecialchars($p['name'])?>
    </div>
    <div class="product-detail-grid">
      <div>
        <div class="product-detail-img">
          <span><?=$p['emoji']?></span>
          <?php if($p['badge']): ?><span style="position:absolute;top:20px;left:20px;background:var(--amber);color:white;padding:8px 20px;border-radius:50px;font-size:13px;font-weight:700"><?=$p['badge']?></span><?php endif; ?>
        </div>
        <!-- Thumbnails -->
        <div style="display:flex;gap:12px;margin-top:16px">
          <?php for($i=0;$i<4;$i++): ?>
          <div style="width:72px;height:72px;border-radius:var(--radius-sm);background:var(--cream-dark);display:flex;align-items:center;justify-content:center;font-size:32px;cursor:pointer;border:2px solid <?=$i==0?'var(--amber)':'transparent'?>;transition:all .3s"><?=$p['emoji']?></div>
          <?php endfor; ?>
        </div>
      </div>
      <div class="product-detail-info">
        <div class="product-cat"><?=htmlspecialchars($p['category_name'] ?? 'Bakery')?></div>
        <h1><?=htmlspecialchars($p['name'])?></h1>
        <div style="display:flex;align-items:center;gap:16px;margin-bottom:16px">
          <div style="color:#F59E0B;font-size:20px"><?=str_repeat('★',floor($p['rating']))?></div>
          <span style="font-weight:700;color:var(--brown)"><?=$p['rating']?></span>
          <span style="color:var(--text-muted);font-size:14px">(<?=$p['reviews']?> reviews)</span>
        </div>
        <div class="product-detail-price">
          ₹<?=$p['price']?> 
          <?php if($p['original_price'] && $p['original_price'] > $p['price']): ?>
          <small>₹<?=$p['original_price']?></small>
          <span style="font-size:16px;font-family:'DM Sans',sans-serif;font-weight:700;background:#d1fae5;color:#065f46;padding:4px 12px;border-radius:50px;margin-left:12px">
            <?=round(($p['original_price']-$p['price'])/$p['original_price']*100)?>% OFF
          </span>
          <?php endif; ?>
        </div>
        <p style="color:var(--text-muted);font-size:16px;line-height:1.7;margin-bottom:24px"><?=nl2br(htmlspecialchars($p['description']))?></p>
        <div class="product-specs">
          <div class="spec-pill"><i class="fas fa-clock"></i> <?=$p['prep_time']?></div>
          <div class="spec-pill"><i class="fas fa-weight"></i> <?=$p['weight']?></div>
          <div class="spec-pill"><i class="fas fa-leaf"></i> Fresh Today</div>
          <div class="spec-pill"><i class="fas fa-truck"></i> Fast Delivery</div>
        </div>
        <div class="qty-picker">
          <label>Quantity:</label>
          <div class="qty-control">
            <button class="qty-btn" onclick="if(parseInt(document.getElementById('detailQty').textContent)>1)document.getElementById('detailQty').textContent=parseInt(document.getElementById('detailQty').textContent)-1">−</button>
            <span class="qty-num" id="detailQty">1</span>
            <button class="qty-btn" onclick="document.getElementById('detailQty').textContent=parseInt(document.getElementById('detailQty').textContent)+1">+</button>
          </div>
        </div>
        <div class="detail-btns">
          <button class="btn-detail-primary" onclick="addToCart(<?=$p['id']?>,'<?=addslashes($p['name'])?>',<?=$p['price']?>,'<?=addslashes($p['emoji'])?>')">
            <i class="fas fa-shopping-basket"></i> Add to Cart
          </button>
          <button class="btn-detail-primary" onclick="addToCart(<?=$p['id']?>,'<?=addslashes($p['name'])?>',<?=$p['price']?>,'<?=addslashes($p['emoji'])?>');window.location='cart.php'" style="background:var(--brown)">
            Buy Now
          </button>
        </div>
        <div style="margin-top:20px;display:flex;gap:16px;flex-wrap:wrap">
          <div style="display:flex;align-items:center;gap:8px;font-size:13px;color:var(--text-muted)"><i class="fas fa-shield-alt" style="color:var(--amber)"></i> 100% safe & hygienic</div>
          <div style="display:flex;align-items:center;gap:8px;font-size:13px;color:var(--text-muted)"><i class="fas fa-undo" style="color:var(--amber)"></i> Easy returns</div>
          <div style="display:flex;align-items:center;gap:8px;font-size:13px;color:var(--text-muted)"><i class="fas fa-truck" style="color:var(--amber)"></i> Free delivery ₹499+</div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Related Products -->
<?php if(!empty($related)): ?>
<section class="section section-alt">
  <div class="container">
    <div class="section-header">
      <div class="section-tag">You May Also Like</div>
      <h2 class="section-title">More from <?=htmlspecialchars($p['category_name'] ?? 'Bakery')?></h2>
    </div>
    <div class="products-grid">
      <?php foreach($related as $rp): ?>
      <div class="product-card" onclick="window.location='product.php?id=<?=$rp['id']?>'">
        <div class="product-img">
          <?php if($rp['badge']): ?><span class="product-badge <?=strtolower($rp['badge'])?>"><?=$rp['badge']?></span><?php endif; ?>
          <span style="font-size:80px"><?=$rp['emoji']?></span>
        </div>
        <div class="product-body">
          <div class="product-cat"><?=htmlspecialchars($rp['category_name'] ?? 'Bakery')?></div>
          <div class="product-name"><?=htmlspecialchars($rp['name'])?></div>
          <div class="product-footer">
            <div>
              <span class="price">₹<?=$rp['price']?></span>
              <?php if($rp['original_price'] && $rp['original_price'] > $rp['price']): ?>
              <span class="price-orig">₹<?=$rp['original_price']?></span>
              <?php endif; ?>
            </div>
            <button class="btn-add-cart" onclick="event.stopPropagation();addToCart(<?=$rp['id']?>,'<?=addslashes($rp['name'])?>',<?=$rp['price']?>,'<?=addslashes($rp['emoji'])?>')">
              <i class="fas fa-plus"></i> Add
            </button>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>
<?php include 'includes/footer.php'; ?>
