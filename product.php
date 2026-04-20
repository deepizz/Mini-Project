<?php require_once 'config.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Products – Glow Beauty Parlour</title>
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
  .page-hero{background:linear-gradient(120deg,var(--dark) 0%,#5c2d3e 100%);padding:5rem 0 4rem;}
  .page-hero h1{font-family:'Playfair Display',serif;color:#fff;font-size:3rem;}
  .page-hero h1 em{color:var(--rose);font-style:italic;}
  .breadcrumb-item{font-size:0.82rem;text-transform:uppercase;}
  .breadcrumb-item a{color:var(--gold-light);text-decoration:none;}
  .breadcrumb-item.active{color:rgba(255,255,255,0.6);}
  .breadcrumb-item+.breadcrumb-item::before{color:var(--gold);}
  /* PRODUCTS */
  .products-section{padding:5rem 0;background:#fff;}
  .product-card{border:none;border-radius:0;overflow:hidden;box-shadow:0 2px 20px rgba(0,0,0,0.06);transition:all 0.4s;}
  .product-card:hover{transform:translateY(-8px);box-shadow:0 20px 45px rgba(201,100,126,0.15);}
  .product-card img{height:240px;width:100%;object-fit:cover;transition:transform 0.5s;}
  .product-card:hover img{transform:scale(1.05);}
  .product-card .card-body{padding:1.5rem;border-top:3px solid var(--gold);}
  .product-card .brand-tag{font-size:0.72rem;letter-spacing:2px;text-transform:uppercase;color:var(--gold);font-family:'Jost',sans-serif;}
  .product-card .card-title{font-family:'Playfair Display',serif;font-size:1.1rem;color:var(--dark);}
  .product-card .card-text{font-size:0.85rem;color:#7a5a65;line-height:1.7;}
  .cert-badge{display:inline-block;background:var(--blush);color:var(--deep-rose);font-size:0.72rem;padding:0.2rem 0.6rem;letter-spacing:1px;margin-top:0.5rem;}
  /* BRANDS */
  .brands-section{padding:4rem 0;background:var(--blush);}
  .brand-logo{background:#fff;padding:1.5rem 2rem;text-align:center;border:1px solid var(--gold-light);transition:all 0.3s;}
  .brand-logo:hover{box-shadow:0 10px 30px rgba(201,100,126,0.15);transform:translateY(-4px);}
  .brand-logo span{font-family:'Playfair Display',serif;font-size:1.2rem;color:var(--dark);font-weight:700;}
  .brand-logo small{display:block;font-size:0.72rem;letter-spacing:2px;text-transform:uppercase;color:var(--gold);margin-top:0.2rem;}
  /* QUALITY */
  .quality-section{padding:5rem 0;background:#fff;}
  .quality-item{display:flex;gap:1rem;margin-bottom:2rem;}
  .quality-icon{width:48px;height:48px;background:var(--blush);border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:1.3rem;color:var(--deep-rose);flex-shrink:0;}
  .quality-item h6{font-family:'Playfair Display',serif;font-size:1rem;color:var(--dark);}
  .quality-item p{font-size:0.85rem;color:#7a5a65;line-height:1.6;}
  /* CTA */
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
        <li class="nav-item"><a class="nav-link" href="services.php">Services</a></li>
        <li class="nav-item"><a class="nav-link active" href="product.php">Products</a></li>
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
        <li class="breadcrumb-item active">Products</li>
      </ol>
    </nav>
    <h1>Beauty <em>Products</em></h1>
    <p style="color:rgba(255,255,255,0.7);font-family:'Cormorant Garamond',serif;font-size:1.2rem;margin-top:0.5rem;">Only the best, for your skin and hair.</p>
  </div>
</section>

<!-- PRODUCTS -->
<section class="products-section">
  <div class="container">
    <div class="text-center mb-5">
      <p class="section-label">What We Use</p>
      <h2 class="section-title">Premium <em>Product</em> Range</h2>
      <div class="divider-gold center"></div>
      <p class="text-muted" style="font-size:0.9rem;max-width:480px;margin:auto;">We use only dermatologist-approved, cruelty-free products that are safe for all skin and hair types.</p>
    </div>
    <div class="row g-4">
      <div class="col-md-6 col-lg-4">
        <div class="product-card h-100">
          <div class="overflow-hidden"><img src="https://images.unsplash.com/photo-1556228453-efd6c1ff04f6?w=500" alt="Skincare Products"></div>
          <div class="card-body">
            <p class="brand-tag">✦ Skincare</p>
            <h5 class="card-title">Lotus Professional Facials</h5>
            <p class="card-text">Our go-to brand for all facial treatments. Dermatologically tested and formulated for Indian skin types.</p>
            <span class="cert-badge">Dermatologist Tested</span>
          </div>
        </div>
      </div>
      <div class="col-md-6 col-lg-4">
        <div class="product-card h-100">
          <div class="overflow-hidden"><img src="https://images.unsplash.com/photo-1526045612212-70caf35c14df?w=500" alt="Hair Products"></div>
          <div class="card-body">
            <p class="brand-tag">✦ Hair Care</p>
            <h5 class="card-title">Schwarzkopf Professional</h5>
            <p class="card-text">Professional-grade hair colour, masks and treatment products used for all our hair services.</p>
            <span class="cert-badge">Professional Grade</span>
          </div>
        </div>
      </div>
      <div class="col-md-6 col-lg-4">
        <div class="product-card h-100">
          <div class="overflow-hidden"><img src="https://images.unsplash.com/photo-1522338242992-e1a54906a8da?w=500" alt="Makeup"></div>
          <div class="card-body">
            <p class="brand-tag">✦ Makeup</p>
            <h5 class="card-title">Lakmé & MAC Cosmetics</h5>
            <p class="card-text">Long-wearing, high-pigment formulas for all makeup services including bridal and party looks.</p>
            <span class="cert-badge">Cruelty-Free</span>
          </div>
        </div>
      </div>
      <div class="col-md-6 col-lg-4">
        <div class="product-card h-100">
          <div class="overflow-hidden"><img src="https://images.unsplash.com/photo-1571781926291-c477ebfd024b?w=500" alt="Nail Products"></div>
          <div class="card-body">
            <p class="brand-tag">✦ Nails</p>
            <h5 class="card-title">OPI & Sally Hansen</h5>
            <p class="card-text">Premium nail polishes in 100+ shades with long-lasting chip-free formulas for nails that shine.</p>
            <span class="cert-badge">Vegan Formula</span>
          </div>
        </div>
      </div>
      <div class="col-md-6 col-lg-4">
        <div class="product-card h-100">
          <div class="overflow-hidden"><img src="https://images.unsplash.com/photo-1608248543803-ba4f8c70ae0b?w=500" alt="Body Care"></div>
          <div class="card-body">
            <p class="brand-tag">✦ Body Care</p>
            <h5 class="card-title">VLCC Wellness Range</h5>
            <p class="card-text">Used for waxing, scrubs and body treatments — gentle, effective and skin-friendly formulations.</p>
            <span class="cert-badge">Herbal Based</span>
          </div>
        </div>
      </div>
      <div class="col-md-6 col-lg-4">
        <div class="product-card h-100">
          <div class="overflow-hidden"><img src="https://images.unsplash.com/photo-1598440947619-2c35fc9aa908?w=500" alt="Hair Treatments"></div>
          <div class="card-body">
            <p class="brand-tag">✦ Hair Treatment</p>
            <h5 class="card-title">Kerastase & TRESemmé</h5>
            <p class="card-text">Luxurious hair masks and serums that restore shine, strengthen and hydrate every hair type.</p>
            <span class="cert-badge">Salon Exclusive</span>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- BRANDS -->
<section class="brands-section">
  <div class="container">
    <div class="text-center mb-5">
      <p class="section-label">Trusted Brands</p>
      <h2 class="section-title">Our <em>Partner</em> Brands</h2>
      <div class="divider-gold center"></div>
    </div>
    <div class="row g-3 justify-content-center">
      <div class="col-6 col-md-3 col-lg-2"><div class="brand-logo"><span>Lakmé</span><small>Makeup</small></div></div>
      <div class="col-6 col-md-3 col-lg-2"><div class="brand-logo"><span>Lotus</span><small>Skincare</small></div></div>
      <div class="col-6 col-md-3 col-lg-2"><div class="brand-logo"><span>OPI</span><small>Nails</small></div></div>
      <div class="col-6 col-md-3 col-lg-2"><div class="brand-logo"><span>VLCC</span><small>Wellness</small></div></div>
      <div class="col-6 col-md-3 col-lg-2"><div class="brand-logo"><span>Kerastase</span><small>Hair</small></div></div>
      <div class="col-6 col-md-3 col-lg-2"><div class="brand-logo"><span>MAC</span><small>Cosmetics</small></div></div>
    </div>
  </div>
</section>

<!-- QUALITY ASSURANCE -->
<section class="quality-section">
  <div class="container">
    <div class="row align-items-center g-5">
      <div class="col-lg-6">
        <p class="section-label">Our Promise</p>
        <h2 class="section-title">Quality You Can <em>Trust</em></h2>
        <div class="divider-gold"></div>
        <div class="quality-item">
          <div class="quality-icon"><i class="bi bi-shield-fill-check"></i></div>
          <div><h6>100% Genuine Products</h6><p>We source directly from authorised distributors — no counterfeit or diluted products ever.</p></div>
        </div>
        <div class="quality-item">
          <div class="quality-icon"><i class="bi bi-heart-fill"></i></div>
          <div><h6>Cruelty-Free & Safe</h6><p>All products are ethically sourced, cruelty-free and safe for sensitive skin.</p></div>
        </div>
        <div class="quality-item">
          <div class="quality-icon"><i class="bi bi-recycle"></i></div>
          <div><h6>Eco-Conscious Choices</h6><p>We prefer brands committed to sustainable packaging and environmentally responsible practices.</p></div>
        </div>
        <div class="quality-item">
          <div class="quality-icon"><i class="bi bi-award-fill"></i></div>
          <div><h6>Dermatologist Approved</h6><p>Every product used in our salon has been dermatologically tested and certified safe.</p></div>
        </div>
      </div>
      <div class="col-lg-6">
        <img src="https://images.unsplash.com/photo-1556228453-efd6c1ff04f6?w=700" class="img-fluid w-100" style="height:460px;object-fit:cover;" alt="Products">
      </div>
    </div>
  </div>
</section>

<section class="cta-strip">
  <div class="container">
    <h3 class="mb-2">Experience the Difference</h3>
    <p class="mb-4">Book an appointment and let our premium products transform your beauty.</p>
    <a href="appointment.php" class="btn btn-gold me-3">Book Now</a>
    <a href="services.php" class="btn btn-outline-light">Our Services</a>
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
