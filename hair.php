<?php require_once 'config.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Hair Services – Glow Beauty Parlour</title>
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
  /* HAIR SERVICE CARDS */
  .hair-section{padding:5rem 0;background:#fff;}
  .hair-card{border:none;border-radius:0;overflow:hidden;box-shadow:0 4px 20px rgba(0,0,0,0.07);transition:all 0.4s;}
  .hair-card:hover{transform:translateY(-8px);box-shadow:0 20px 45px rgba(201,100,126,0.15);}
  .hair-card img{height:280px;object-fit:cover;width:100%;transition:transform 0.5s;}
  .hair-card:hover img{transform:scale(1.05);}
  .hair-card .card-body{padding:2rem;border-top:3px solid var(--gold);}
  .hair-card .card-title{font-family:'Playfair Display',serif;font-size:1.3rem;color:var(--dark);}
  .hair-card p{font-family:'Cormorant Garamond',serif;font-size:1.05rem;line-height:1.8;color:var(--text);}
  .price-badge{display:inline-block;background:var(--blush);color:var(--deep-rose);font-weight:600;padding:0.3rem 0.9rem;font-size:0.82rem;margin-top:0.5rem;}
  .feature-list li{font-family:'Cormorant Garamond',serif;font-size:1rem;line-height:2.2;color:var(--text);}
  .feature-list li i{color:var(--gold);margin-right:8px;}
  /* TIPS SECTION */
  .tips-section{padding:4rem 0;background:var(--blush);}
  .tip-card{background:#fff;padding:1.8rem;border-bottom:3px solid var(--rose);}
  .tip-icon{font-size:1.8rem;color:var(--deep-rose);margin-bottom:0.8rem;}
  .tip-card h6{font-family:'Playfair Display',serif;font-size:1.05rem;color:var(--dark);}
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
        <li class="breadcrumb-item active">Hair Services</li>
      </ol>
    </nav>
    <h1>Hair <em>Services</em></h1>
    <p style="color:rgba(255,255,255,0.7);font-family:'Cormorant Garamond',serif;font-size:1.2rem;margin-top:0.5rem;">Expert hair care for every style, texture and occasion.</p>
  </div>
</section>

<section class="hair-section">
  <div class="container">
    <div class="text-center mb-5">
      <p class="section-label">Hair Services</p>
      <h2 class="section-title">Beautiful Hair, <em>Every Day</em></h2>
      <div class="divider-gold center"></div>
    </div>

    <!-- HAIRCUT -->
    <div class="row g-5 align-items-center mb-5 pb-5" style="border-bottom:1px solid var(--gold-light);">
      <div class="col-lg-6">
        <img src="https://images.unsplash.com/photo-1562322140-8baeececf3df?w=700" class="img-fluid w-100" style="height:380px;object-fit:cover;" alt="Haircut">
      </div>
      <div class="col-lg-6">
        <p class="section-label">✦ Service 01</p>
        <h3 class="section-title">Hair <em>Cut & Styling</em></h3>
        <div class="divider-gold"></div>
        <p style="font-family:'Cormorant Garamond',serif;font-size:1.1rem;line-height:1.9;margin-bottom:1.2rem;">Our expert stylists create cuts that flatter your face shape and match your lifestyle. From classic bobs to modern layered cuts, we craft every style with precision and care.</p>
        <ul class="list-unstyled feature-list">
          <li><i class="bi bi-scissors"></i>Layer & feather cuts</li>
          <li><i class="bi bi-scissors"></i>Fringe & bang trims</li>
          <li><i class="bi bi-scissors"></i>Blowout & blow-dry styling</li>
          <li><i class="bi bi-scissors"></i>Special occasion updos</li>
        </ul>
        <span class="price-badge">From ₹200</span>
      </div>
    </div>

    <!-- HAIR SPA -->
    <div class="row g-5 align-items-center mb-5 pb-5" style="border-bottom:1px solid var(--gold-light);">
      <div class="col-lg-6 order-lg-2">
        <img src="https://images.unsplash.com/photo-1521590832167-7bcbfaa6381f?w=700" class="img-fluid w-100" style="height:380px;object-fit:cover;" alt="Hair Spa">
      </div>
      <div class="col-lg-6 order-lg-1">
        <p class="section-label">✦ Service 02</p>
        <h3 class="section-title">Hair <em>Spa</em></h3>
        <div class="divider-gold"></div>
        <p style="font-family:'Cormorant Garamond',serif;font-size:1.1rem;line-height:1.9;margin-bottom:1.2rem;">Restore moisture, shine and strength with our rejuvenating hair spa treatments. We use nourishing masks and serums to transform dry, damaged hair into silky, lustrous locks.</p>
        <ul class="list-unstyled feature-list">
          <li><i class="bi bi-droplet-fill"></i>Deep conditioning treatment</li>
          <li><i class="bi bi-droplet-fill"></i>Scalp massage & steam therapy</li>
          <li><i class="bi bi-droplet-fill"></i>Protein repair spa</li>
          <li><i class="bi bi-droplet-fill"></i>Argan oil & keratin masks</li>
        </ul>
        <span class="price-badge">From ₹800</span>
      </div>
    </div>

    <!-- HAIR COLOURING -->
    <div class="row g-5 align-items-center mb-5 pb-5" style="border-bottom:1px solid var(--gold-light);">
      <div class="col-lg-6">
        <img src="https://images.unsplash.com/photo-1560869713-b4e07b6e00eb?w=700" class="img-fluid w-100" style="height:380px;object-fit:cover;" alt="Hair Colour">
      </div>
      <div class="col-lg-6">
        <p class="section-label">✦ Service 03</p>
        <h3 class="section-title">Hair <em>Colouring</em></h3>
        <div class="divider-gold"></div>
        <p style="font-family:'Cormorant Garamond',serif;font-size:1.1rem;line-height:1.9;margin-bottom:1.2rem;">From natural root touch-ups to bold balayage transformations, our colour specialists use premium ammonia-free dyes to deliver vibrant, long-lasting colour with minimum damage.</p>
        <ul class="list-unstyled feature-list">
          <li><i class="bi bi-palette-fill"></i>Global hair colouring</li>
          <li><i class="bi bi-palette-fill"></i>Highlights & lowlights</li>
          <li><i class="bi bi-palette-fill"></i>Balayage & ombre</li>
          <li><i class="bi bi-palette-fill"></i>Fashion colours</li>
        </ul>
        <span class="price-badge">From ₹1200</span>
      </div>
    </div>

    <!-- STRAIGHTENING -->
    <div class="row g-5 align-items-center">
      <div class="col-lg-6 order-lg-2">
        <img src="https://images.unsplash.com/photo-1522337660859-02fbefca4702?w=700" class="img-fluid w-100" style="height:380px;object-fit:cover;" alt="Straightening">
      </div>
      <div class="col-lg-6 order-lg-1">
        <p class="section-label">✦ Service 04</p>
        <h3 class="section-title">Hair <em>Straightening</em></h3>
        <div class="divider-gold"></div>
        <p style="font-family:'Cormorant Garamond',serif;font-size:1.1rem;line-height:1.9;margin-bottom:1.2rem;">Achieve sleek, frizz-free hair with our professional straightening and smoothing treatments. We offer keratin, Brazilian and Japanese straightening to suit every hair type.</p>
        <ul class="list-unstyled feature-list">
          <li><i class="bi bi-lightning-fill"></i>Keratin smoothing treatment</li>
          <li><i class="bi bi-lightning-fill"></i>Brazilian straightening</li>
          <li><i class="bi bi-lightning-fill"></i>Japanese rebonding</li>
          <li><i class="bi bi-lightning-fill"></i>Anti-frizz treatment</li>
        </ul>
        <span class="price-badge">From ₹2500</span>
      </div>
    </div>
  </div>
</section>

<!-- TIPS -->
<section class="tips-section">
  <div class="container">
    <div class="text-center mb-4">
      <p class="section-label">Expert Tips</p>
      <h2 class="section-title">Hair Care <em>Advice</em></h2>
      <div class="divider-gold center"></div>
    </div>
    <div class="row g-4">
      <div class="col-md-4">
        <div class="tip-card">
          <div class="tip-icon"><i class="bi bi-droplet"></i></div>
          <h6>Moisturise Weekly</h6>
          <p style="font-size:0.88rem;color:#7a5a65;">Use a deep conditioning mask once a week to keep hair hydrated and shiny.</p>
        </div>
      </div>
      <div class="col-md-4">
        <div class="tip-card">
          <div class="tip-icon"><i class="bi bi-thermometer-sun"></i></div>
          <h6>Protect from Heat</h6>
          <p style="font-size:0.88rem;color:#7a5a65;">Always apply a heat protectant spray before using any styling tools.</p>
        </div>
      </div>
      <div class="col-md-4">
        <div class="tip-card">
          <div class="tip-icon"><i class="bi bi-scissors"></i></div>
          <h6>Trim Regularly</h6>
          <p style="font-size:0.88rem;color:#7a5a65;">Get a trim every 6–8 weeks to prevent split ends and promote healthy growth.</p>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="cta-strip">
  <div class="container">
    <h3 class="mb-2">Ready for a Hair Transformation?</h3>
    <p class="mb-4">Book your hair service today and leave looking fabulous.</p>
    <a href="appointment.php" class="btn btn-gold me-3">Book Appointment</a>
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
