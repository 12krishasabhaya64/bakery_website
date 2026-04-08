<?php require_once 'includes/db.php'; $rootPath=''; $pageTitle='Contact Us';
$success = false;
if($_POST) { $success = true; } ?>
<?php include 'includes/header.php'; ?>
<div class="page-hero"><div class="container"><h1>📞 Get in Touch</h1><p>We'd love to hear from you — orders, feedback, or just a hello!</p></div></div>
<section class="section">
  <div class="container">
    <?php if($success): ?>
    <div style="background:#d1fae5;border:2px solid #6ee7b7;color:#065f46;padding:20px 24px;border-radius:var(--radius);margin-bottom:32px;display:flex;align-items:center;gap:16px;font-weight:500">
      <span style="font-size:24px">✅</span> Thank you! Your message has been sent. We'll get back to you within 2 hours.
    </div>
    <?php endif; ?>
    <div class="contact-grid">
      <!-- Contact Form -->
      <div class="contact-form-card">
        <h2 style="font-family:'Playfair Display',serif;font-size:28px;color:var(--brown);margin-bottom:8px">Send Us a Message</h2>
        <p style="color:var(--text-muted);margin-bottom:28px">Fill out the form below and we'll respond within 2 hours.</p>
        <form method="POST">
          <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:16px">
            <div class="form-group"><label>Your Name *</label><input type="text" name="name" placeholder="Priya Sharma" required></div>
            <div class="form-group"><label>Phone *</label><input type="tel" name="phone" placeholder="+91 9876543210" required></div>
          </div>
          <div class="form-group" style="margin-bottom:16px"><label>Email</label><input type="email" name="email" placeholder="priya@example.com"></div>
          <div class="form-group" style="margin-bottom:16px"><label>Subject *</label>
            <select name="subject" style="width:100%;padding:12px 16px;border:2px solid var(--cream-dark);border-radius:var(--radius-sm);font-size:15px;outline:none;font-family:'DM Sans',sans-serif">
              <option>Custom Cake Order</option><option>Bulk Order Enquiry</option><option>Feedback</option><option>Complaint</option><option>Other</option>
            </select>
          </div>
          <div class="form-group" style="margin-bottom:24px"><label>Message *</label>
            <textarea name="message" rows="5" placeholder="Tell us about your order or enquiry..." required style="width:100%;padding:12px 16px;border:2px solid var(--cream-dark);border-radius:var(--radius-sm);font-size:15px;outline:none;font-family:'DM Sans',sans-serif;resize:vertical"></textarea>
          </div>
          <button type="submit" class="btn-checkout"><i class="fas fa-paper-plane"></i> Send Message</button>
        </form>
      </div>

      <!-- Contact Info -->
      <div>
        <div class="contact-info">
          <div class="contact-info-item">
            <div class="contact-icon"><i class="fas fa-map-marker-alt"></i></div>
            <div><h4 style="font-family:'Playfair Display',serif;font-size:18px;color:var(--brown);margin-bottom:4px">Visit Our Bakery</h4><p style="color:var(--text-muted);font-size:14px">12 Kalawad Road, Near Aji Dam,<br>Rajkot, Gujarat 360001</p></div>
          </div>
          <div class="contact-info-item">
            <div class="contact-icon"><i class="fas fa-phone"></i></div>
            <div><h4 style="font-family:'Playfair Display',serif;font-size:18px;color:var(--brown);margin-bottom:4px">Call Us</h4><p style="color:var(--text-muted);font-size:14px">+91 98765 43210<br>+91 97654 32109</p></div>
          </div>
          <div class="contact-info-item">
            <div class="contact-icon"><i class="fas fa-envelope"></i></div>
            <div><h4 style="font-family:'Playfair Display',serif;font-size:18px;color:var(--brown);margin-bottom:4px">Email Us</h4><p style="color:var(--text-muted);font-size:14px">hello@breadbliss.in<br>orders@breadbliss.in</p></div>
          </div>
          <div class="contact-info-item">
            <div class="contact-icon"><i class="fas fa-clock"></i></div>
            <div><h4 style="font-family:'Playfair Display',serif;font-size:18px;color:var(--brown);margin-bottom:4px">Working Hours</h4>
              <p style="color:var(--text-muted);font-size:14px">Mon – Sun: 7:00 AM – 10:00 PM<br>Kitchen opens at 4:00 AM daily</p>
            </div>
          </div>
        </div>

        <!-- Map Placeholder -->
        <div style="background:linear-gradient(135deg,#e8f5e9,#c8e6c9);border-radius:var(--radius);height:250px;display:flex;align-items:center;justify-content:center;margin-top:24px;position:relative;overflow:hidden;box-shadow:var(--shadow)">
          <div style="position:absolute;inset:0;background-image:linear-gradient(rgba(0,0,0,0.05) 1px,transparent 1px),linear-gradient(90deg,rgba(0,0,0,0.05) 1px,transparent 1px);background-size:30px 30px"></div>
          <div style="text-align:center;z-index:2;position:relative">
            <div style="font-size:48px;margin-bottom:12px">📍</div>
            <div style="background:white;padding:12px 24px;border-radius:50px;font-weight:700;color:var(--brown);box-shadow:var(--shadow)">BreadBliss Bakery, Rajkot</div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="section section-alt">
  <div class="container">
    <div class="section-header"><div class="section-tag">Quick FAQs</div><h2 class="section-title">Frequently Asked Questions</h2></div>
    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(280px,1fr));gap:24px">
      <?php $faqs=[['How long does delivery take?','We deliver within 30-45 minutes within Rajkot. Live GPS tracking is available for all orders.'],['Do you take custom cake orders?','Yes! We accept custom cake orders with 24-48 hours advance notice. Contact us or use the form.'],['Is there a minimum order value?','Minimum order is ₹100. Free delivery on orders above ₹499.'],['Do you deliver outside Rajkot?','Currently we deliver within 20km of Rajkot. We\'re expanding soon!'],]; foreach($faqs as $faq): ?>
      <div style="background:white;border-radius:var(--radius);padding:24px;box-shadow:var(--shadow)">
        <h4 style="font-family:'Playfair Display',serif;font-size:18px;color:var(--brown);margin-bottom:8px">❓ <?=$faq[0]?></h4>
        <p style="color:var(--text-muted);font-size:14px;line-height:1.6"><?=$faq[1]?></p>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php include 'includes/footer.php'; ?>
