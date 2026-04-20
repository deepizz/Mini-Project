<?php require_once 'config.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Nail Services – Glow Beauty Parlour</title>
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
  /* NAIL GALLERY */
  .nail-gallery{padding:5rem 0;background:#fff;}
  .nail-img-grid img{height:220px;width:100%;object-fit:cover;transition:transform 0.4s;border:3px solid #fff;}
  .nail-img-grid .img-wrap{overflow:hidden;}
  .nail-img-grid .img-wrap:hover img{transform:scale(1.08);}
  /* SERVICES */
  .nail-services{padding:5rem 0;background:var(--blush);}
  .nail-card{background:#fff;border:none;border-top:4px solid var(--rose);padding:2rem;transition:all 0.3s;height:100%;}
  .nail-card:hover{box-shadow:0 15px 40px rgba(201,100,126,0.15);transform:translateY(-6px);}
  .nail-card .icon{font-size:2rem;color:var(--deep-rose);margin-bottom:0.8rem;}
  .nail-card h5{font-family:'Playfair Display',serif;color:var(--dark);}
  .nail-card p{font-family:'Cormorant Garamond',serif;font-size:1.05rem;line-height:1.8;color:var(--text);}
  .price-badge{display:inline-block;background:var(--blush);color:var(--deep-rose);font-weight:600;padding:0.3rem 0.9rem;font-size:0.82rem;}
  /* COLOUR SWATCHES */
  .colour-section{padding:5rem 0;background:#fff;}
  .swatch{width:50px;height:50px;border-radius:50%;display:inline-block;margin:6px;border:3px solid #fff;box-shadow:0 2px 8px rgba(0,0,0,0.15);transition:transform 0.3s;cursor:pointer;}
  .swatch:hover{transform:scale(1.2);}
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
        <li class="breadcrumb-item active">Nail Services</li>
      </ol>
    </nav>
    <h1>Nail Art & <em>Care</em></h1>
    <p style="color:rgba(255,255,255,0.7);font-family:'Cormorant Garamond',serif;font-size:1.2rem;margin-top:0.5rem;">Beautiful nails, beautifully done.</p>
  </div>
</section>

<!-- GALLERY GRID -->
<section class="nail-gallery">
  <div class="container">
    <div class="text-center mb-5">
      <p class="section-label">Nail Designs</p>
      <h2 class="section-title">Nail Art <em>Inspirations</em></h2>
      <div class="divider-gold center"></div>
    </div>
    <div class="row g-2 nail-img-grid">
      <div class="col-6 col-md-3">
        <div class="img-wrap"><img src="https://images.unsplash.com/photo-1604654894610-df63bc536371?w=400" alt="Nail Art 1"></div>
      </div>
      <div class="col-6 col-md-3">
        <div class="img-wrap"><img src="https://images.unsplash.com/photo-1604654894610-df63bc536371?w=400&crop=entropy" alt="Nail Art 2"></div>
      </div>
      <div class="col-6 col-md-3">
        <div class="img-wrap"><img src="https://images.unsplash.com/photo-1604654894610-df63bc536371?w=400&fit=crop" alt="Nail Art 3"></div>
      </div>
      <div class="col-6 col-md-3">
        <div class="img-wrap"><img src="https://images.unsplash.com/photo-1604654894610-df63bc536371?w=400&q=90" alt="Nail Art 4"></div>
      </div>
    </div>
  </div>
</section>

<!-- SERVICES -->
<section class="nail-services">
  <div class="container">
    <div class="text-center mb-5">
      <p class="section-label">Our Nail Services</p>
      <h2 class="section-title">Perfect Nails, <em>Every Time</em></h2>
      <div class="divider-gold center"></div>
    </div>
    <div class="row g-4">
      <div class="col-md-6 col-lg-3">
        <div class="nail-card">
          <div class="icon"><i class="bi bi-gem"></i></div>
          <h5>Manicure</h5>
          <p>Complete hand treatment — soaking, shaping, cuticle care, massage and nail polish for beautiful hands.</p>
          <span class="price-badge mt-2">From ₹300</span>
        </div>
      </div>
      <div class="col-md-6 col-lg-3">
        <div class="nail-card">
          <div class="icon"><i class="bi bi-stars"></i></div>
          <h5>Pedicure</h5>
          <p>Relax your feet with our pampering pedicure — scrub, massage, nail care and polish for gorgeous toes.</p>
          <span class="price-badge mt-2">From ₹450</span>
        </div>
      </div>
      <div class="col-md-6 col-lg-3">
        <div class="nail-card">
          <div class="icon"><i class="bi bi-palette2"></i></div>
          <h5>Nail Art</h5>
          <p>Creative nail designs — from minimalist French tips to elaborate florals, rhinestones and 3D art.</p>
          <span class="price-badge mt-2">From ₹200</span>
        </div>
      </div>
      <div class="col-md-6 col-lg-3">
        <div class="nail-card">
          <div class="icon"><i class="bi bi-droplet-fill"></i></div>
          <h5>Gel Nails</h5>
          <p>Long-lasting gel manicure and pedicure that stays chip-free for weeks with a high-gloss finish.</p>
          <span class="price-badge mt-2">From ₹700</span>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- COLOUR PALETTE -->
<section class="colour-section">
  <div class="container">
    <div class="text-center mb-4">
      <p class="section-label">Polish Collection</p>
      <h2 class="section-title">Our Nail Colour <em>Palette</em></h2>
      <div class="divider-gold center"></div>
      <p class="text-muted" style="font-size:0.9rem;">Choose from 100+ shades of OPI, Lakmé, Sally Hansen and more.</p>
    </div>
    <div class="text-center mt-4">
      <span class="swatch" style="background:#e8a0b0;" title="Blush Pink"></span>
      <span class="swatch" style="background:#c9647e;" title="Deep Rose"></span>
      <span class="swatch" style="background:#8b0000;" title="Burgundy"></span>
      <span class="swatch" style="background:#ff1493;" title="Hot Pink"></span>
      <span class="swatch" style="background:#ff69b4;" title="Light Pink"></span>
      <span class="swatch" style="background:#c9a84c;" title="Gold"></span>
      <span class="swatch" style="background:#f5deb3;" title="Nude"></span>
      <span class="swatch" style="background:#fff;" title="White" style="border:2px solid #ccc;"></span>
      <span class="swatch" style="background:#222;" title="Black"></span>
      <span class="swatch" style="background:#4169e1;" title="Royal Blue"></span>
      <span class="swatch" style="background:#008080;" title="Teal"></span>
      <span class="swatch" style="background:#9370DB;" title="Lavender"></span>
    </div>
    <p class="text-center mt-3 text-muted" style="font-size:0.85rem;">…and 90+ more shades available in salon</p>
  </div>
</section>

<section class="cta-strip">
  <div class="container">
    <h3 class="mb-2">Ready for Your Perfect Mani-Pedi?</h3>
    <p class="mb-4">Book a nail appointment and let our artists create your dream nails.</p>
    <a href="appointment.php" class="btn btn-gold me-3">Book Now</a>
    <a href="price.php" class="btn btn-outline-light">View Prices</a>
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
