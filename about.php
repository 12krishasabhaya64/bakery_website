<?php require_once 'includes/db.php'; $rootPath=''; $pageTitle='About Us'; ?>
<?php include 'includes/header.php'; ?>
<div class="about-hero" style="text-align:center;color:white">
  <div class="container">
    <div style="font-size:64px;margin-bottom:20px">🥖</div>
    <h1 style="font-family:'Playfair Display',serif;font-size:clamp(36px,5vw,64px);font-weight:900;margin-bottom:16px">Our Story</h1>
    <p style="color:rgba(255,255,255,0.7);font-size:18px;max-width:600px;margin:0 auto;line-height:1.7">From a small kitchen in Rajkot to the city's most loved bakery — a journey baked with passion.</p>
  </div>
</div>

<section class="section section-alt">
  <div class="container">
    <div class="about-story">
      <div class="about-img-placeholder"><span style="position:relative;z-index:1">🏪</span><div style="position:absolute;inset:0;background:linear-gradient(135deg,rgba(212,133,10,0.1),transparent)"></div></div>
      <div>
        <div class="section-tag">Since 2010</div>
        <h2 class="section-title" style="text-align:left">A Passion for Baking</h2>
        <p style="color:var(--text-muted);font-size:16px;line-height:1.8;margin-bottom:20px">It all started in 2010 when Meera Shah, a culinary school graduate with a dream, began baking sourdough loaves in her tiny Rajkot apartment. What began as weekend gifts for neighbours quickly turned into daily orders.</p>
        <p style="color:var(--text-muted);font-size:16px;line-height:1.8;margin-bottom:20px">By 2015, BreadBliss had its first official storefront on Kalawad Road. Today, we serve over 500 customers daily from our state-of-the-art bakery, while staying true to our founding principle: every item must be baked fresh, with love, using only the finest ingredients.</p>
        <p style="color:var(--text-muted);font-size:16px;line-height:1.8;margin-bottom:32px">We believe that great baking is not just about taste — it's about the moment of joy when someone takes that first bite. That moment is what drives us every single morning at 4 AM.</p>
        <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:24px">
          <div style="text-align:center;background:white;padding:24px;border-radius:var(--radius);box-shadow:var(--shadow)"><div style="font-family:'Playfair Display',serif;font-size:36px;font-weight:900;color:var(--amber)">14+</div><div style="font-size:13px;color:var(--text-muted)">Years of Experience</div></div>
          <div style="text-align:center;background:white;padding:24px;border-radius:var(--radius);box-shadow:var(--shadow)"><div style="font-family:'Playfair Display',serif;font-size:36px;font-weight:900;color:var(--amber)">50+</div><div style="font-size:13px;color:var(--text-muted)">Menu Items</div></div>
          <div style="text-align:center;background:white;padding:24px;border-radius:var(--radius);box-shadow:var(--shadow)"><div style="font-family:'Playfair Display',serif;font-size:36px;font-weight:900;color:var(--amber)">1L+</div><div style="font-size:13px;color:var(--text-muted)">Happy Customers</div></div>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="section-header"><div class="section-tag">Our Values</div><h2 class="section-title">What We Stand For</h2></div>
    <div class="features-grid">
      <div class="feature-card"><div class="feature-icon">🌿</div><h3 class="feature-title">Natural Ingredients</h3><p class="feature-desc">We source the finest flour, butter, and seasonal fruits from local Gujarat farmers. No artificial preservatives — ever.</p></div>
      <div class="feature-card"><div class="feature-icon">⏰</div><h3 class="feature-title">Freshness First</h3><p class="feature-desc">Our bakers start at 4 AM to ensure every product reaches you at peak freshness. We bake in small batches throughout the day.</p></div>
      <div class="feature-card"><div class="feature-icon">♻️</div><h3 class="feature-title">Sustainability</h3><p class="feature-desc">Eco-friendly packaging, zero food waste policy, and carbon-neutral delivery fleet. Baking for a better planet.</p></div>
      <div class="feature-card"><div class="feature-icon">🤝</div><h3 class="feature-title">Community</h3><p class="feature-desc">We partner with local farmers, employ local talent, and donate 1% of revenue to local schools and food banks.</p></div>
    </div>
  </div>
</section>

<section class="section section-alt">
  <div class="container">
    <div class="section-header"><div class="section-tag">Meet the Team</div><h2 class="section-title">The Bakers Behind BreadBliss</h2></div>
    <div class="team-grid">
      <?php $team=[['Meera Shah','Founder & Head Baker','👩‍🍳'],['Arjun Patel','Pastry Chef','👨‍🍳'],['Kavya Mehta','Cake Artist','🎨'],['Raj Desai','Bread Specialist','🍞'],['Priya Agarwal','Quality Manager','⭐'],]; foreach($team as $t): ?>
      <div class="team-card">
        <div class="team-avatar"><?=$t[2]?></div>
        <div class="team-name"><?=$t[0]?></div>
        <div class="team-role"><?=$t[1]?></div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section" style="background:linear-gradient(135deg,var(--brown),var(--brown-mid));color:white">
  <div class="container" style="text-align:center">
    <div style="font-size:48px;margin-bottom:20px">🏆</div>
    <h2 style="font-family:'Playfair Display',serif;font-size:40px;margin-bottom:16px">Awards & Recognition</h2>
    <div style="display:flex;justify-content:center;gap:32px;flex-wrap:wrap;margin-top:32px">
      <?php $awards=[['🥇','Best Bakery Rajkot','2023'],['🎂','Top Cake Shop Gujarat','2022'],['🌟','Food Safety Gold Award','2021'],['🚚','Best Delivery Service','2023']]; foreach($awards as $a): ?>
      <div style="background:rgba(255,255,255,0.1);border-radius:var(--radius);padding:24px;text-align:center;min-width:160px">
        <div style="font-size:40px;margin-bottom:12px"><?=$a[0]?></div>
        <div style="font-weight:700;color:var(--amber-light)"><?=$a[1]?></div>
        <div style="font-size:13px;opacity:.7;margin-top:4px"><?=$a[2]?></div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php include 'includes/footer.php'; ?>
