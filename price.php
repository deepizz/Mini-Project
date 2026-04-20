<?php require_once 'config.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Price List – Glow Beauty Parlour</title>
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
  /* PRICE TABLES */
  .price-section{padding:5rem 0;background:#fff;}
  .price-table-wrap{background:#fff;border:1px solid var(--gold-light);overflow:hidden;margin-bottom:2rem;}
  .price-table-head{background:var(--dark);padding:1.2rem 1.5rem;}
  .price-table-head h5{font-family:'Playfair Display',serif;color:#fff;margin:0;font-size:1.2rem;}
  .price-table-head i{color:var(--gold);margin-right:0.5rem;}
  .price-table{width:100%;border-collapse:collapse;}
  .price-table tr{border-bottom:1px solid var(--blush);transition:background 0.2s;}
  .price-table tr:hover{background:var(--blush);}
  .price-table td{padding:0.9rem 1.5rem;font-size:0.9rem;color:var(--text);}
  .price-table td:last-child{text-align:right;font-weight:600;color:var(--deep-rose);font-size:0.95rem;}
  .price-table .note{font-size:0.75rem;color:#aaa;font-weight:400;display:block;}
  /* PACKAGES */
  .packages-section{padding:5rem 0;background:var(--blush);}
  .pkg-card{background:#fff;border-top:5px solid var(--gold);padding:2.5rem;text-align:center;transition:all 0.3s;}
  .pkg-card.featured{background:var(--dark);border-top:5px solid var(--rose);}
  .pkg-card:hover{transform:translateY(-8px);box-shadow:0 20px 45px rgba(0,0,0,0.1);}
  .pkg-card h4{font-family:'Playfair Display',serif;font-size:1.4rem;color:var(--dark);}
  .pkg-card.featured h4{color:#fff;}
  .pkg-price{font-family:'Playfair Display',serif;font-size:3rem;color:var(--deep-rose);font-weight:700;line-height:1;}
  .pkg-card.featured .pkg-price{color:var(--rose);}
  .pkg-card ul li{font-size:0.85rem;color:#7a5a65;line-height:2.2;}
  .pkg-card.featured ul li{color:rgba(255,255,255,0.7);}
  .pkg-card ul li i{color:var(--gold);margin-right:6px;}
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
        <li class="nav-item"><a class="nav-link active" href="price.php">Pricing</a></li>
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
        <li class="breadcrumb-item active">Pricing</li>
      </ol>
    </nav>
    <h1>Service <em>Pricing</em></h1>
    <p style="color:rgba(255,255,255,0.7);font-family:'Cormorant Garamond',serif;font-size:1.2rem;margin-top:0.5rem;">Transparent pricing for all our premium beauty services.</p>
  </div>
</section>

<!-- PRICE TABLES -->
<section class="price-section">
  <div class="container">
    <div class="text-center mb-5">
      <p class="section-label">Full Price List</p>
      <h2 class="section-title">Our <em>Service</em> Rates</h2>
      <div class="divider-gold center"></div>
      <p class="text-muted" style="font-size:0.88rem;">*Prices may vary slightly by hair length/type. GST included.</p>
    </div>
    <div class="row g-4">
      <!-- HAIR -->
      <div class="col-lg-6">
        <div class="price-table-wrap">
          <div class="price-table-head"><h5><i class="bi bi-scissors"></i>Hair Services</h5></div>
          <table class="price-table">
            <tr><td>Hair Cut (Short)<span class="note">Wash + cut included</span></td><td>₹200</td></tr>
            <tr><td>Hair Cut (Medium)<span class="note">Wash + cut + blowdry</span></td><td>₹350</td></tr>
            <tr><td>Hair Cut (Long)<span class="note">Wash + cut + blowdry</span></td><td>₹500</td></tr>
            <tr><td>Hair Spa (Basic)<span class="note">Mask + steam + massage</span></td><td>₹800</td></tr>
            <tr><td>Hair Spa (Luxury)<span class="note">Keratin / Argan oil</span></td><td>₹1500</td></tr>
            <tr><td>Hair Colour (Global)<span class="note">Short/medium length</span></td><td>₹1200</td></tr>
            <tr><td>Highlights / Balayage<span class="note">From, per session</span></td><td>₹2000</td></tr>
            <tr><td>Keratin Straightening<span class="note">Short hair</span></td><td>₹2500</td></tr>
            <tr><td>Brazilian Smoothing<span class="note">Medium hair</span></td><td>₹4000</td></tr>
          </table>
        </div>
      </div>
      <!-- SKINCARE -->
      <div class="col-lg-6">
        <div class="price-table-wrap">
          <div class="price-table-head"><h5><i class="bi bi-flower1"></i>Skincare</h5></div>
          <table class="price-table">
            <tr><td>Basic Facial<span class="note">Cleanse + exfoliate + massage</span></td><td>₹800</td></tr>
            <tr><td>Gold Facial<span class="note">24K gold-infused</span></td><td>₹1500</td></tr>
            <tr><td>Diamond Facial<span class="note">Premium anti-ageing</span></td><td>₹2000</td></tr>
            <tr><td>Deep Cleanup<span class="note">Blackhead removal</span></td><td>₹600</td></tr>
            <tr><td>De-Tan Treatment<span class="note">Full face</span></td><td>₹700</td></tr>
            <tr><td>Acne Treatment<span class="note">Per session</span></td><td>₹1200</td></tr>
            <tr><td>Under-Eye Treatment<span class="note">Dark circles + puffiness</span></td><td>₹500</td></tr>
            <tr><td>Anti-Ageing Facial<span class="note">Collagen boost</span></td><td>₹2000</td></tr>
          </table>
        </div>
      </div>
      <!-- NAILS -->
      <div class="col-lg-6">
        <div class="price-table-wrap">
          <div class="price-table-head"><h5><i class="bi bi-gem"></i>Nail Services</h5></div>
          <table class="price-table">
            <tr><td>Basic Manicure<span class="note">Shape + polish</span></td><td>₹300</td></tr>
            <tr><td>Luxury Manicure<span class="note">Scrub + mask + massage + polish</span></td><td>₹600</td></tr>
            <tr><td>Basic Pedicure<span class="note">Shape + polish</span></td><td>₹450</td></tr>
            <tr><td>Luxury Pedicure<span class="note">Full spa treatment</span></td><td>₹800</td></tr>
            <tr><td>Gel Nails (Hands)<span class="note">Long-lasting gel</span></td><td>₹700</td></tr>
            <tr><td>Nail Art (Basic)<span class="note">Per hand design</span></td><td>₹200</td></tr>
            <tr><td>Nail Art (Detailed)<span class="note">3D / rhinestone</span></td><td>₹500</td></tr>
          </table>
        </div>
      </div>
      <!-- BRIDAL & OTHER -->
      <div class="col-lg-6">
        <div class="price-table-wrap">
          <div class="price-table-head"><h5><i class="bi bi-heart"></i>Bridal & Special Occasions</h5></div>
          <table class="price-table">
            <tr><td>Bridal Makeup (Basic)<span class="note">Foundation to finish</span></td><td>₹5000</td></tr>
            <tr><td>Bridal Makeup (HD)<span class="note">High-definition finish</span></td><td>₹8000</td></tr>
            <tr><td>Airbrush Bridal Makeup<span class="note">Premium finish</span></td><td>₹12,000</td></tr>
            <tr><td>Bridal Hair Styling<span class="note">With accessories</span></td><td>₹2000</td></tr>
            <tr><td>Party Makeup<span class="note">Evening events</span></td><td>₹1500</td></tr>
            <tr><td>Eyebrow Threading<span class="note">Shape & define</span></td><td>₹100</td></tr>
            <tr><td>Full Body Waxing<span class="note">Per session</span></td><td>₹1200</td></tr>
            <tr><td>Head Massage<span class="note">30 minutes</span></td><td>₹400</td></tr>
          </table>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- PACKAGES -->
<section class="packages-section">
  <div class="container">
    <div class="text-center mb-5">
      <p class="section-label">Value Packages</p>
      <h2 class="section-title">Special <em>Combo</em> Packages</h2>
      <div class="divider-gold center"></div>
    </div>
    <div class="row g-4 justify-content-center">
      <div class="col-md-4">
        <div class="pkg-card">
          <p style="font-family:'Jost',sans-serif;letter-spacing:3px;text-transform:uppercase;font-size:0.75rem;color:var(--gold);">✦ Starter</p>
          <h4>Glow Basic</h4>
          <div class="pkg-price my-3">₹999</div>
          <ul class="list-unstyled text-start mt-3">
            <li><i class="bi bi-check-circle-fill"></i>Basic Facial</li>
            <li><i class="bi bi-check-circle-fill"></i>Eyebrow Threading</li>
            <li><i class="bi bi-check-circle-fill"></i>Basic Manicure</li>
            <li><i class="bi bi-check-circle-fill"></i>Hair Wash & Blowdry</li>
          </ul>
          <a href="appointment.php" class="btn btn-gold mt-3 w-100">Book Package</a>
        </div>
      </div>
      <div class="col-md-4">
        <div class="pkg-card featured">
          <p style="font-family:'Jost',sans-serif;letter-spacing:3px;text-transform:uppercase;font-size:0.75rem;color:var(--rose);">✦ Most Popular</p>
          <h4>Glow Premium</h4>
          <div class="pkg-price my-3" style="color:var(--rose);">₹2499</div>
          <ul class="list-unstyled text-start mt-3">
            <li><i class="bi bi-check-circle-fill" style="color:var(--gold)"></i>Gold Facial</li>
            <li><i class="bi bi-check-circle-fill" style="color:var(--gold)"></i>Hair Spa</li>
            <li><i class="bi bi-check-circle-fill" style="color:var(--gold)"></i>Luxury Manicure & Pedicure</li>
            <li><i class="bi bi-check-circle-fill" style="color:var(--gold)"></i>De-Tan Treatment</li>
            <li><i class="bi bi-check-circle-fill" style="color:var(--gold)"></i>Head Massage</li>
          </ul>
          <a href="appointment.php" class="btn btn-gold mt-3 w-100">Book Package</a>
        </div>
      </div>
      <div class="col-md-4">
        <div class="pkg-card">
          <p style="font-family:'Jost',sans-serif;letter-spacing:3px;text-transform:uppercase;font-size:0.75rem;color:var(--gold);">✦ Luxury</p>
          <h4>Bridal Full Package</h4>
          <div class="pkg-price my-3">₹14,999</div>
          <ul class="list-unstyled text-start mt-3">
            <li><i class="bi bi-check-circle-fill"></i>Pre-bridal Facial (3 sessions)</li>
            <li><i class="bi bi-check-circle-fill"></i>HD Bridal Makeup</li>
            <li><i class="bi bi-check-circle-fill"></i>Bridal Hair Styling</li>
            <li><i class="bi bi-check-circle-fill"></i>Nail Art</li>
            <li><i class="bi bi-check-circle-fill"></i>Mehndi</li>
          </ul>
          <a href="appointment.php" class="btn btn-gold mt-3 w-100">Enquire Now</a>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="cta-strip">
  <div class="container">
    <h3 class="mb-2">Ready to Book Your Service?</h3>
    <p class="mb-4">Book an appointment online or call us — we'll take care of the rest.</p>
    <a href="appointment.php" class="btn btn-gold me-3">Book Appointment</a>
    <a href="contact.php" class="btn btn-outline-light">Contact Us</a>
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
