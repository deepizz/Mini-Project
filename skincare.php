<?php require_once 'config.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Skincare – Glow Beauty Parlour</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,700;1,400&family=Cormorant+Garamond:wght@300;400;600&family=Jost:wght@300;400;500&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
<style>
  :root{--rose:#e8a0b0;--deep-rose:#c9647e;--blush:#f9e8ee;--gold:#c9a84c;--gold-light:#e8d5a3;--cream:#fdf6f0;--dark:#2c1a1f;--text:#4a3040;}
  *{margin:0;padding:0;box-sizing:border-box;}
  body{font-family:'Jost',sans-serif;background:var(--cream);color:var(--text);}
  .navbar{background:rgba(255,255,255,0.97);border-bottom:1px solid var(--gold-light);padding:0.8rem 0;position:sticky;top:0;z-index:1000;}
  .navbar-brand{font-family:'Playfair Display',serif;font-size:1.6rem;color:var(--deep-rose) !important;}
  .navbar-brand span{color:var(--gold);}
  .nav-link{font-family:'Jost',sans-serif;font-weight:500;color:var(--text) !important;font-size:0.88rem;text-transform:uppercase;padding:0.5rem 1rem !important;transition:color 0.3s;position:relative;}
  .nav-link::after{content:'';position:absolute;bottom:0;left:1rem;right:1rem;height:2px;background:var(--gold);transform:scaleX(0);transition:transform 0.3s;}
  .nav-link:hover::after,.nav-link.active::after{transform:scaleX(1);}
  .nav-link:hover{color:var(--deep-rose) !important;}
  .btn-gold{background:var(--gold);color:#fff;border:none;padding:0.85rem 2.2rem;font-family:'Jost',sans-serif;font-weight:500;letter-spacing:2px;text-transform:uppercase;font-size:0.82rem;transition:all 0.3s;border-radius:0;}
  .btn-gold:hover{background:var(--deep-rose);color:#fff;transform:translateY(-2px);}
  .section-label{font-family:'Jost',sans-serif;font-weight:300;letter-spacing:5px;text-transform:uppercase;color:var(--gold);font-size:0.78rem;margin-bottom:0.5rem;}
  .section-title{font-family:'Playfair Display',serif;font-size:clamp(1.8rem,3.5vw,2.8rem);color:var(--dark);line-height:1.2;}
  .section-title em{color:var(--deep-rose);font-style:italic;}
  .divider-gold{width:60px;height:2px;background:var(--gold);margin:1.2rem 0 2rem;}
  .divider-gold.center{margin:1.2rem auto 2rem;}
  .page-hero{background:linear-gradient(120deg,#3d1f2e 0%,#8b3a52 100%);padding:5rem 0 4rem;}
  .page-hero h1{font-family:'Playfair Display',serif;color:#fff;font-size:3rem;}
  .page-hero h1 em{color:var(--rose);font-style:italic;}
  .breadcrumb-item{font-size:0.82rem;text-transform:uppercase;}
  .breadcrumb-item a{color:var(--gold-light);text-decoration:none;}
  .breadcrumb-item.active{color:rgba(255,255,255,0.6);}
  .breadcrumb-item+.breadcrumb-item::before{color:var(--gold);}
  .skin-section{padding:5rem 0;background:#fff;}
  .treatment-card{background:#fff;border:1px solid var(--gold-light);border-top:4px solid var(--gold);border-radius:0;padding:2rem;transition:all 0.3s;}
  .treatment-card:hover{box-shadow:0 15px 40px rgba(201,100,126,0.15);transform:translateY(-6px);}
  .treatment-icon{font-size:2.2rem;color:var(--deep-rose);margin-bottom:1rem;}
  .treatment-card h5{font-family:'Playfair Display',serif;font-size:1.2rem;color:var(--dark);}
  .treatment-card p{font-family:'Cormorant Garamond',serif;font-size:1.05rem;line-height:1.8;color:var(--text);}
  .price-badge{display:inline-block;background:var(--blush);color:var(--deep-rose);font-weight:600;padding:0.3rem 0.9rem;font-size:0.82rem;}
  .products-section{padding:5rem 0;background:var(--blush);}
  .product-pill{display:inline-flex;align-items:center;background:#fff;border:1px solid var(--gold-light);padding:0.6rem 1.2rem;margin:0.4rem;font-size:0.85rem;border-radius:0;transition:all 0.3s;}
  .product-pill:hover{background:var(--gold);color:#fff;}
  .product-pill i{color:var(--gold);margin-right:6px;}
  .product-pill:hover i{color:#fff;}
  .cta-strip{padding:4rem 0;background:linear-gradient(135deg,var(--deep-rose),#8b3a52);text-align:center;}
  .cta-strip h3{font-family:'Playfair Display',serif;color:#fff;font-size:2rem;}
  .cta-strip p{color:rgba(255,255,255,0.8);}
  footer{background:var(--dark);padding:4rem 0 1.5rem;border-top:1px solid rgba(201,164,76,0.3);}
  .footer-brand{font-family:'Playfair Display',serif;font-size:1.8rem;color:#fff;}
  .footer-brand span{color:var(--gold);}
  footer p,footer a{color:rgba(255,255,255,0.6);font-size:0.88rem;line-height:2;text-decoration:none;}
  footer a:hover{color:var(--gold);}
  .footer-heading{font-family:'Jost',sans-serif;font-weight:500;letter-spacing:3px;text-transform:uppercase;color:var(--gold);font-size:0.78rem;margin-bottom:1rem;}
  .footer-bottom{border-top:1px solid rgba(255,255,255,0.1);padding-top:1.5rem;margin-top:3rem;}
  .footer-bottom p{color:rgba(255,255,255,0.4);font-size:0.8rem;}
  .social-icon{width:36px;height:36px;border:1px solid rgba(201,164,76,0.4);border-radius:50%;display:inline-flex;align-items:center;justify-content:center;color:var(--gold) !important;font-size:0.9rem;transition:all 0.3s;margin-right:0.5rem;}
  .social-icon:hover{background:var(--gold);color:#fff !important;}
  .skin-type-card{background:#fff;padding:1.5rem;border-left:4px solid var(--rose);margin-bottom:1rem;}
  .skin-type-card h6{font-family:'Playfair Display',serif;color:var(--dark);font-size:1rem;}
</style>
</head>
<body>

<nav class="navbar navbar-expand-lg">
  <div class="container">
    <a class="navbar-brand" href="index.php">✦ Glow <span>Beauty</span></a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu"><span class="navbar-toggler-icon"></span></button>
    <div class="collapse navbar-collapse" id="navMenu">
      <ul class="navbar-nav ms-auto align-items-lg-center gap-1">
        <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="about.php">About</a></li>
        <li class="nav-item"><a class="nav-link active" href="services.php">Services</a></li>
        <li class="nav-item"><a class="nav-link" href="price.php">Pricing</a></li>
        <li class="nav-item"><a class="nav-link" href="contact.php">Contact</a></li>
        <li class="nav-item ms-lg-2"><a class="btn btn-gold text-decoration-none" href="appointment.php">Book Now</a></li>
        <li class="nav-item ms-1"><a class="nav-link" href="login.php"><i class="bi bi-person-circle"></i></a></li>
      </ul>
    </div>
  </div>
</nav>

<section class="page-hero">
  <div class="container">
    <nav aria-label="breadcrumb" class="mb-3">
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="index.php">Home</a></li>
        <li class="breadcrumb-item"><a href="services.php">Services</a></li>
        <li class="breadcrumb-item active">Skincare</li>
      </ol>
    </nav>
    <h1>Skincare <em>Treatments</em></h1>
    <p style="color:rgba(255,255,255,0.7);font-family:'Cormorant Garamond',serif;font-size:1.2rem;margin-top:0.5rem;">Nurture your skin — glow from within.</p>
  </div>
</section>

<!-- INTRO -->
<section style="padding:5rem 0;background:#fff;">
  <div class="container">
    <div class="row align-items-center g-5">
      <div class="col-lg-6">
        <img src="https://images.unsplash.com/photo-1570172619644-dfd03ed5d881?w=700" class="img-fluid w-100" style="height:420px;object-fit:cover;box-shadow:20px 20px 0 var(--gold-light);" alt="Skincare">
      </div>
      <div class="col-lg-6">
        <p class="section-label">Radiant Skin Awaits</p>
        <h2 class="section-title">Your Skin Deserves the <em>Best</em></h2>
        <div class="divider-gold"></div>
        <p style="font-family:'Cormorant Garamond',serif;font-size:1.1rem;line-height:1.9;margin-bottom:1rem;">At Glow Beauty Parlour, our skincare treatments are tailored to your unique skin type and concerns. We use only premium, dermatologically tested products to ensure safe, visible results.</p>
        <p style="font-family:'Cormorant Garamond',serif;font-size:1.1rem;line-height:1.9;">Whether you're dealing with acne, dullness, pigmentation or simply want to maintain your glow, our trained estheticians have the perfect treatment for you.</p>
      </div>
    </div>
  </div>
</section>

<!-- TREATMENTS -->
<section class="skin-section" style="background:var(--cream);">
  <div class="container">
    <div class="text-center mb-5">
      <p class="section-label">Our Treatments</p>
      <h2 class="section-title">Skincare <em>Services</em></h2>
      <div class="divider-gold center"></div>
    </div>
    <div class="row g-4">
      <div class="col-md-6 col-lg-4">
        <div class="treatment-card h-100">
          <div class="treatment-icon"><i class="bi bi-flower1"></i></div>
          <h5>Classic Facial</h5>
          <p>A thorough cleanse, exfoliation, steam and massage to refresh and rejuvenate your skin. Perfect for all skin types as a monthly routine.</p>
          <span class="price-badge mt-2">₹800</span>
        </div>
      </div>
      <div class="col-md-6 col-lg-4">
        <div class="treatment-card h-100">
          <div class="treatment-icon"><i class="bi bi-stars"></i></div>
          <h5>Gold Facial</h5>
          <p>Luxurious 24K gold-infused facial that reduces fine lines, boosts collagen and leaves skin with a radiant, youthful glow.</p>
          <span class="price-badge mt-2">₹1500</span>
        </div>
      </div>
      <div class="col-md-6 col-lg-4">
        <div class="treatment-card h-100">
          <div class="treatment-icon"><i class="bi bi-sun"></i></div>
          <h5>Deep Cleanup</h5>
          <p>Unclogs pores, removes blackheads and deeply cleanses the skin. Ideal for oily, combination or acne-prone skin types.</p>
          <span class="price-badge mt-2">₹600</span>
        </div>
      </div>
      <div class="col-md-6 col-lg-4">
        <div class="treatment-card h-100">
          <div class="treatment-icon"><i class="bi bi-shield-check"></i></div>
          <h5>Acne Treatment</h5>
          <p>Targeted acne-clearing treatment using salicylic acid and anti-bacterial formulas to control breakouts and reduce scarring.</p>
          <span class="price-badge mt-2">₹1200</span>
        </div>
      </div>
      <div class="col-md-6 col-lg-4">
        <div class="treatment-card h-100">
          <div class="treatment-icon"><i class="bi bi-eye"></i></div>
          <h5>De-Tan Treatment</h5>
          <p>Removes sun tan, brightens complexion and evens skin tone with our specialised brightening masks and serums.</p>
          <span class="price-badge mt-2">₹700</span>
        </div>
      </div>
      <div class="col-md-6 col-lg-4">
        <div class="treatment-card h-100">
          <div class="treatment-icon"><i class="bi bi-heart-pulse"></i></div>
          <h5>Anti-Ageing Facial</h5>
          <p>Targets fine lines, wrinkles and sagging with collagen-boosting serums, firming masks and lifting massage techniques.</p>
          <span class="price-badge mt-2">₹2000</span>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- PRODUCTS -->
<section class="products-section">
  <div class="container">
    <div class="text-center mb-4">
      <p class="section-label">What We Use</p>
      <h2 class="section-title">Premium <em>Skincare Products</em></h2>
      <div class="divider-gold center"></div>
      <p class="text-muted" style="max-width:480px;margin:auto;font-size:0.9rem;">We exclusively use certified, dermatologist-approved brands for all our skincare treatments.</p>
    </div>
    <div class="text-center mt-4">
      <span class="product-pill"><i class="bi bi-check2-circle"></i>Lotus Professional</span>
      <span class="product-pill"><i class="bi bi-check2-circle"></i>VLCC</span>
      <span class="product-pill"><i class="bi bi-check2-circle"></i>Lakmé</span>
      <span class="product-pill"><i class="bi bi-check2-circle"></i>Dermalogica</span>
      <span class="product-pill"><i class="bi bi-check2-circle"></i>Bioderma</span>
      <span class="product-pill"><i class="bi bi-check2-circle"></i>The Ordinary</span>
      <span class="product-pill"><i class="bi bi-check2-circle"></i>Cetaphil</span>
      <span class="product-pill"><i class="bi bi-check2-circle"></i>Neutrogena</span>
    </div>
  </div>
</section>

<section class="cta-strip">
  <div class="container">
    <h3 class="mb-2">Book Your Skincare Session</h3>
    <p class="mb-4">Consult our skincare expert and find the perfect treatment for your skin.</p>
    <a href="appointment.php" class="btn btn-gold me-3">Book Now</a>
    <a href="price.php" class="btn btn-outline-light">See Prices</a>
  </div>
</section>

<footer>
  <div class="container">
    <div class="row g-5">
      <div class="col-lg-4">
        <div class="footer-brand mb-3">✦ Glow <span>Beauty</span></div>
        <p>Your premier destination for luxury beauty services.</p>
        <div class="mt-3">
          <a href="#" class="social-icon"><i class="bi bi-instagram"></i></a>
          <a href="#" class="social-icon"><i class="bi bi-facebook"></i></a>
          <a href="#" class="social-icon"><i class="bi bi-whatsapp"></i></a>
        </div>
      </div>
      <div class="col-6 col-lg-2">
        <div class="footer-heading">Pages</div>
        <div><a href="about.php">About Us</a></div>
        <div><a href="services.php">Services</a></div>
        <div><a href="price.php">Pricing</a></div>
      </div>
      <div class="col-6 col-lg-2">
        <div class="footer-heading">Services</div>
        <div><a href="hair.php">Hair Care</a></div>
        <div><a href="skincare.php">Skincare</a></div>
        <div><a href="nail.php">Nail Art</a></div>
      </div>
      <div class="col-lg-4">
        <div class="footer-heading">Contact</div>
        <p><i class="bi bi-geo-alt me-2" style="color:var(--gold)"></i>123 MG Road, Salem, Tamil Nadu</p>
        <p><i class="bi bi-telephone me-2" style="color:var(--gold)"></i>+91 98765 43210</p>
        <p><i class="bi bi-envelope me-2" style="color:var(--gold)"></i>glowbeauty@email.com</p>
      </div>
    </div>
    <div class="footer-bottom text-center">
      <p>© 2025 Glow Beauty Parlour. Designed with <span style="color:var(--rose)">♥</span> for beauty.</p>
    </div>
  </div>
</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
