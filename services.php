<?php require_once 'config.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Services – Glow Beauty Parlour</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,700;1,400&family=Cormorant+Garamond:wght@300;400;600&family=Jost:wght@300;400;500&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
<style>
  :root{--rose:#e8a0b0;--deep-rose:#c9647e;--blush:#f9e8ee;--gold:#c9a84c;--gold-light:#e8d5a3;--cream:#fdf6f0;--dark:#2c1a1f;--text:#4a3040;}
  *{margin:0;padding:0;box-sizing:border-box;}
  body{font-family:'Jost',sans-serif;background:var(--cream);color:var(--text);}
  .navbar{background:rgba(255,255,255,0.97);backdrop-filter:blur(10px);border-bottom:1px solid var(--gold-light);padding:0.8rem 0;position:sticky;top:0;z-index:1000;}
  .navbar-brand{font-family:'Playfair Display',serif;font-size:1.6rem;color:var(--deep-rose) !important;letter-spacing:1px;}
  .navbar-brand span{color:var(--gold);}
  .nav-link{font-family:'Jost',sans-serif;font-weight:500;color:var(--text) !important;letter-spacing:0.5px;font-size:0.88rem;text-transform:uppercase;padding:0.5rem 1rem !important;transition:color 0.3s;position:relative;}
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
  .breadcrumb-item{font-size:0.82rem;letter-spacing:1px;text-transform:uppercase;}
  .breadcrumb-item a{color:var(--gold-light);text-decoration:none;}
  .breadcrumb-item.active{color:rgba(255,255,255,0.6);}
  .breadcrumb-item+.breadcrumb-item::before{color:var(--gold);}
  /* SERVICE CARDS */
  .services-grid{padding:5rem 0;background:#fff;}
  .svc-card{background:#fff;border:none;border-radius:0;overflow:hidden;transition:all 0.4s;box-shadow:0 2px 20px rgba(0,0,0,0.06);}
  .svc-card:hover{transform:translateY(-10px);box-shadow:0 20px 50px rgba(201,100,126,0.18) !important;}
  .svc-card img{height:250px;object-fit:cover;width:100%;transition:transform 0.5s;}
  .svc-card:hover img{transform:scale(1.06);}
  .svc-card .card-body{padding:1.8rem;border-top:3px solid var(--gold);}
  .svc-card .tag{font-family:'Jost',sans-serif;font-size:0.72rem;letter-spacing:2px;text-transform:uppercase;color:var(--gold);}
  .svc-card .card-title{font-family:'Playfair Display',serif;font-size:1.25rem;color:var(--dark);margin-top:0.3rem;}
  .svc-card .card-text{font-size:0.88rem;color:#7a5a65;line-height:1.7;}
  .svc-card .price-tag{display:inline-block;background:var(--blush);color:var(--deep-rose);font-weight:600;padding:0.3rem 0.8rem;font-size:0.82rem;margin-top:0.5rem;}
  /* BRIDAL FEATURE */
  .bridal-feature{padding:5rem 0;background:var(--blush);}
  .bridal-feature img{box-shadow:20px 20px 0 var(--gold-light);}
  .bridal-feature p{font-family:'Cormorant Garamond',serif;font-size:1.1rem;line-height:1.9;}
  /* CTA */
  .cta-strip{padding:4rem 0;background:linear-gradient(135deg,var(--deep-rose),#8b3a52);text-align:center;}
  .cta-strip h3{font-family:'Playfair Display',serif;color:#fff;font-size:2rem;}
  .cta-strip p{color:rgba(255,255,255,0.8);}
  /* FOOTER */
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
        <li class="nav-item"><a class="nav-link" href="product.php">Products</a></li>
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
        <li class="breadcrumb-item active">Services</li>
      </ol>
    </nav>
    <h1>Our <em>Services</em></h1>
    <p style="color:rgba(255,255,255,0.7);font-family:'Cormorant Garamond',serif;font-size:1.2rem;margin-top:0.5rem;">Premium beauty treatments crafted for every occasion.</p>
  </div>
</section>

<section class="services-grid">
  <div class="container">
    <div class="text-center mb-5">
      <p class="section-label">All Services</p>
      <h2 class="section-title">Everything You Need to <em>Glow</em></h2>
      <div class="divider-gold center"></div>
    </div>
    <div class="row g-4">
      <div class="col-md-6 col-lg-4">
        <div class="svc-card h-100">
          <div class="overflow-hidden"><img src="https://images.unsplash.com/photo-1522337360788-8b13dee7a37e?w=600" alt="Hair"></div>
          <div class="card-body">
            <p class="tag">✦ Hair Care</p>
            <h5 class="card-title">Hair Services</h5>
            <p class="card-text">Complete hair care including cuts, colouring, spa treatments and keratin straightening by certified stylists.</p>
            <span class="price-tag">From ₹200</span><br>
            <a href="hair.php" class="btn btn-gold btn-sm mt-3">Explore</a>
          </div>
        </div>
      </div>
      <div class="col-md-6 col-lg-4">
        <div class="svc-card h-100">
          <div class="overflow-hidden"><img src="https://images.unsplash.com/photo-1570172619644-dfd03ed5d881?w=600" alt="Skincare"></div>
          <div class="card-body">
            <p class="tag">✦ Skin Care</p>
            <h5 class="card-title">Skincare & Facials</h5>
            <p class="card-text">Rejuvenating facials, deep cleanups and advanced skin treatments using premium dermatologically tested products.</p>
            <span class="price-tag">From ₹500</span><br>
            <a href="skincare.php" class="btn btn-gold btn-sm mt-3">Explore</a>
          </div>
        </div>
      </div>
      <div class="col-md-6 col-lg-4">
        <div class="svc-card h-100">
          <div class="overflow-hidden"><img src="https://images.unsplash.com/photo-1604654894610-df63bc536371?w=600" alt="Nails"></div>
          <div class="card-body">
            <p class="tag">✦ Nail Care</p>
            <h5 class="card-title">Nail Art & Care</h5>
            <p class="card-text">Creative nail designs, gel polish, manicure and pedicure services to keep your hands and feet looking beautiful.</p>
            <span class="price-tag">From ₹300</span><br>
            <a href="nail.php" class="btn btn-gold btn-sm mt-3">Explore</a>
          </div>
        </div>
      </div>
      <div class="col-md-6 col-lg-4">
        <div class="svc-card h-100">
          <div class="overflow-hidden"><img src="https://images.unsplash.com/photo-1487412947147-5cebf100ffc2?w=600" alt="Bridal"></div>
          <div class="card-body">
            <p class="tag">✦ Bridal</p>
            <h5 class="card-title">Bridal Makeup</h5>
            <p class="card-text">Complete bridal packages — from pre-wedding prep to the day-of glamour. We make your dream look come true.</p>
            <span class="price-tag">From ₹5000</span><br>
            <a href="appointment.php" class="btn btn-gold btn-sm mt-3">Book Package</a>
          </div>
        </div>
      </div>
      <div class="col-md-6 col-lg-4">
        <div class="svc-card h-100">
          <div class="overflow-hidden"><img src="https://images.unsplash.com/photo-1519415510236-718bdfcd89c8?w=600" alt="Waxing"></div>
          <div class="card-body">
            <p class="tag">✦ Waxing</p>
            <h5 class="card-title">Threading & Waxing</h5>
            <p class="card-text">Precise eyebrow threading and full-body waxing services for smooth, hair-free skin using gentle wax formulas.</p>
            <span class="price-tag">From ₹100</span><br>
            <a href="appointment.php" class="btn btn-gold btn-sm mt-3">Book Now</a>
          </div>
        </div>
      </div>
      <div class="col-md-6 col-lg-4">
        <div class="svc-card h-100">
          <div class="overflow-hidden"><img src="https://images.unsplash.com/photo-1540555700478-4be289fbecef?w=600" alt="Spa"></div>
          <div class="card-body">
            <p class="tag">✦ Wellness</p>
            <h5 class="card-title">Head & Body Spa</h5>
            <p class="card-text">Relax and rejuvenate with our luxurious head massages, body polishing and spa treatments for total wellness.</p>
            <span class="price-tag">From ₹800</span><br>
            <a href="appointment.php" class="btn btn-gold btn-sm mt-3">Book Now</a>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- BRIDAL FEATURE -->
<section class="bridal-feature">
  <div class="container">
    <div class="row align-items-center g-5">
      <div class="col-lg-6 order-lg-2">
        <img src="https://images.unsplash.com/photo-1519741347686-c1e0aadf4611?w=700" class="img-fluid w-100" style="height:420px;object-fit:cover;" alt="Bridal">
      </div>
      <div class="col-lg-6 order-lg-1">
        <p class="section-label">✦ Most Popular</p>
        <h2 class="section-title">Bridal <em>Makeover</em> Packages</h2>
        <div class="divider-gold"></div>
        <p class="mb-3">Your wedding day deserves nothing short of perfection. Our bridal packages include pre-bridal skincare, full makeup, hairstyling and complete day-long support.</p>
        <ul class="list-unstyled" style="font-family:'Cormorant Garamond',serif;font-size:1.05rem;line-height:2.2;">
          <li><i class="bi bi-check-circle-fill me-2" style="color:var(--gold)"></i>Pre-bridal facial & skincare prep</li>
          <li><i class="bi bi-check-circle-fill me-2" style="color:var(--gold)"></i>HD / Airbrush bridal makeup</li>
          <li><i class="bi bi-check-circle-fill me-2" style="color:var(--gold)"></i>Bridal hairstyling with accessories</li>
          <li><i class="bi bi-check-circle-fill me-2" style="color:var(--gold)"></i>Mehndi & nail art</li>
          <li><i class="bi bi-check-circle-fill me-2" style="color:var(--gold)"></i>Reception & engagement packages</li>
        </ul>
        <a href="appointment.php" class="btn btn-gold mt-3">Enquire Now</a>
      </div>
    </div>
  </div>
</section>

<!-- CTA -->
<section class="cta-strip">
  <div class="container">
    <h3 class="mb-2">Ready to Transform Your Look?</h3>
    <p class="mb-4">Book your appointment today and experience the Glow Beauty difference.</p>
    <a href="appointment.php" class="btn btn-gold me-3">Book Appointment</a>
    <a href="price.php" class="btn btn-outline-light">View Pricing</a>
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
