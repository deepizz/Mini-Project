<?php require_once 'config.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>About – Glow Beauty Parlour</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,700;1,400&family=Cormorant+Garamond:wght@300;400;600&family=Jost:wght@300;400;500&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
<style>
  :root { --rose:#e8a0b0;--deep-rose:#c9647e;--blush:#f9e8ee;--gold:#c9a84c;--gold-light:#e8d5a3;--cream:#fdf6f0;--dark:#2c1a1f;--text:#4a3040; }
  * { margin:0;padding:0;box-sizing:border-box; }
  body { font-family:'Jost',sans-serif;background:var(--cream);color:var(--text); }
  .navbar { background:rgba(255,255,255,0.97);backdrop-filter:blur(10px);border-bottom:1px solid var(--gold-light);padding:0.8rem 0;position:sticky;top:0;z-index:1000; }
  .navbar-brand { font-family:'Playfair Display',serif;font-size:1.6rem;color:var(--deep-rose) !important;letter-spacing:1px; }
  .navbar-brand span { color:var(--gold); }
  .nav-link { font-family:'Jost',sans-serif;font-weight:500;color:var(--text) !important;letter-spacing:0.5px;font-size:0.88rem;text-transform:uppercase;padding:0.5rem 1rem !important;transition:color 0.3s;position:relative; }
  .nav-link::after { content:'';position:absolute;bottom:0;left:1rem;right:1rem;height:2px;background:var(--gold);transform:scaleX(0);transition:transform 0.3s; }
  .nav-link:hover::after,.nav-link.active::after { transform:scaleX(1); }
  .nav-link:hover { color:var(--deep-rose) !important; }
  .btn-gold { background:var(--gold);color:#fff;border:none;padding:0.85rem 2.2rem;font-family:'Jost',sans-serif;font-weight:500;letter-spacing:2px;text-transform:uppercase;font-size:0.82rem;transition:all 0.3s;border-radius:0; }
  .btn-gold:hover { background:var(--deep-rose);color:#fff;transform:translateY(-2px); }
  .section-label { font-family:'Jost',sans-serif;font-weight:300;letter-spacing:5px;text-transform:uppercase;color:var(--gold);font-size:0.78rem;margin-bottom:0.5rem; }
  .section-title { font-family:'Playfair Display',serif;font-size:clamp(1.8rem,3.5vw,2.8rem);color:var(--dark);line-height:1.2; }
  .section-title em { color:var(--deep-rose);font-style:italic; }
  .divider-gold { width:60px;height:2px;background:var(--gold);margin:1.2rem 0 2rem; }
  .divider-gold.center { margin:1.2rem auto 2rem; }
  /* PAGE HERO */
  .page-hero { background:linear-gradient(120deg,var(--dark) 0%,#5c2d3e 100%);padding:5rem 0 4rem;position:relative;overflow:hidden; }
  .page-hero::after { content:'';position:absolute;right:-100px;top:-100px;width:400px;height:400px;border-radius:50%;background:rgba(201,164,76,0.08);pointer-events:none; }
  .page-hero h1 { font-family:'Playfair Display',serif;color:#fff;font-size:3rem; }
  .page-hero h1 em { color:var(--rose);font-style:italic; }
  .breadcrumb-item { font-size:0.82rem;letter-spacing:1px;text-transform:uppercase; }
  .breadcrumb-item a { color:var(--gold-light);text-decoration:none; }
  .breadcrumb-item.active { color:rgba(255,255,255,0.6); }
  .breadcrumb-item+.breadcrumb-item::before { color:var(--gold); }
  /* ABOUT SECTIONS */
  .about-intro { padding:5rem 0;background:#fff; }
  .about-intro img { border-radius:0;box-shadow:20px 20px 0px var(--gold-light); }
  .about-intro p { font-family:'Cormorant Garamond',serif;font-size:1.15rem;line-height:1.9;color:var(--text); }
  .mv-section { padding:5rem 0;background:var(--blush); }
  .mv-card { background:#fff;padding:2.5rem;border-top:4px solid var(--gold);border-radius:0; }
  .mv-card h4 { font-family:'Playfair Display',serif;color:var(--dark);font-size:1.4rem; }
  .mv-card p { font-family:'Cormorant Garamond',serif;font-size:1.05rem;line-height:1.8;color:var(--text); }
  .mv-icon { width:56px;height:56px;background:var(--blush);border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:1.5rem;color:var(--deep-rose);margin-bottom:1rem; }
  .team-section { padding:5rem 0;background:#fff; }
  .team-card { text-align:center;transition:transform 0.3s; }
  .team-card:hover { transform:translateY(-8px); }
  .team-card img { width:160px;height:160px;object-fit:cover;border-radius:50%;border:4px solid var(--gold-light);margin-bottom:1rem; }
  .team-card h6 { font-family:'Playfair Display',serif;font-size:1.1rem;color:var(--dark); }
  .team-card p { font-size:0.82rem;color:var(--gold);letter-spacing:2px;text-transform:uppercase; }
  /* FOOTER */
  footer { background:var(--dark);padding:4rem 0 1.5rem;border-top:1px solid rgba(201,164,76,0.3); }
  .footer-brand { font-family:'Playfair Display',serif;font-size:1.8rem;color:#fff; }
  .footer-brand span { color:var(--gold); }
  footer p,footer a { color:rgba(255,255,255,0.6);font-size:0.88rem;line-height:2;text-decoration:none; }
  footer a:hover { color:var(--gold); }
  .footer-heading { font-family:'Jost',sans-serif;font-weight:500;letter-spacing:3px;text-transform:uppercase;color:var(--gold);font-size:0.78rem;margin-bottom:1rem; }
  .footer-bottom { border-top:1px solid rgba(255,255,255,0.1);padding-top:1.5rem;margin-top:3rem; }
  .footer-bottom p { color:rgba(255,255,255,0.4);font-size:0.8rem; }
  .social-icon { width:36px;height:36px;border:1px solid rgba(201,164,76,0.4);border-radius:50%;display:inline-flex;align-items:center;justify-content:center;color:var(--gold) !important;font-size:0.9rem;transition:all 0.3s;margin-right:0.5rem; }
  .social-icon:hover { background:var(--gold);color:#fff !important; }
</style>
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg">
  <div class="container">
    <a class="navbar-brand" href="index.php">✦ Glow <span>Beauty</span></a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navMenu">
      <ul class="navbar-nav ms-auto align-items-lg-center gap-1">
        <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
        <li class="nav-item"><a class="nav-link active" href="about.php">About</a></li>
        <li class="nav-item"><a class="nav-link" href="services.php">Services</a></li>
        <li class="nav-item"><a class="nav-link" href="price.php">Pricing</a></li>
        <li class="nav-item"><a class="nav-link" href="product.php">Products</a></li>
        <li class="nav-item"><a class="nav-link" href="contact.php">Contact</a></li>
        <li class="nav-item ms-lg-2"><a class="btn btn-gold text-decoration-none" href="appointment.php">Book Now</a></li>
        <li class="nav-item ms-1"><a class="nav-link" href="login.php"><i class="bi bi-person-circle"></i></a></li>
      </ul>
    </div>
  </div>
</nav>

<!-- PAGE HERO -->
<section class="page-hero">
  <div class="container">
    <nav aria-label="breadcrumb" class="mb-3">
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="index.php">Home</a></li>
        <li class="breadcrumb-item active">About</li>
      </ol>
    </nav>
    <h1>About <em>Glow</em> Beauty</h1>
    <p style="color:rgba(255,255,255,0.7);font-family:'Cormorant Garamond',serif;font-size:1.2rem;margin-top:0.5rem;">Over a decade of beauty, care and transformations.</p>
  </div>
</section>

<!-- ABOUT INTRO -->
<section class="about-intro">
  <div class="container">
    <div class="row align-items-center g-5">
      <div class="col-lg-6">
        <img src="https://images.unsplash.com/photo-1521590832167-7bcbfaa6381f?w=700" class="img-fluid w-100" alt="Salon interior" style="height:460px;object-fit:cover;">
      </div>
      <div class="col-lg-6">
        <p class="section-label">Our Story</p>
        <h2 class="section-title">A Decade of <em>Glow & Glamour</em></h2>
        <div class="divider-gold"></div>
        <p class="mb-3">Glow Beauty Parlour was founded in 2014 with a single dream: to make every woman feel like royalty. Nestled in the heart of Salem, our parlour has grown from a modest studio to one of the city's most celebrated beauty destinations.</p>
        <p class="mb-3">We believe beauty is not a luxury — it's a form of self-expression and self-care. Our team of certified beauticians is dedicated to bringing out the best in each of our clients through personalised, premium services.</p>
        <p>From everyday grooming to once-in-a-lifetime bridal makeovers, Glow Beauty Parlour is your trusted partner in beauty.</p>
        <div class="row g-3 mt-3">
          <div class="col-4 text-center">
            <div style="font-family:'Playfair Display',serif;font-size:2.2rem;color:var(--deep-rose);font-weight:700;">10+</div>
            <small class="text-muted" style="letter-spacing:2px;text-transform:uppercase;font-size:0.72rem;">Years</small>
          </div>
          <div class="col-4 text-center">
            <div style="font-family:'Playfair Display',serif;font-size:2.2rem;color:var(--deep-rose);font-weight:700;">25+</div>
            <small class="text-muted" style="letter-spacing:2px;text-transform:uppercase;font-size:0.72rem;">Stylists</small>
          </div>
          <div class="col-4 text-center">
            <div style="font-family:'Playfair Display',serif;font-size:2.2rem;color:var(--deep-rose);font-weight:700;">2500+</div>
            <small class="text-muted" style="letter-spacing:2px;text-transform:uppercase;font-size:0.72rem;">Clients</small>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- MISSION & VISION -->
<section class="mv-section">
  <div class="container">
    <div class="text-center mb-5">
      <p class="section-label">Our Purpose</p>
      <h2 class="section-title">Mission & <em>Vision</em></h2>
      <div class="divider-gold center"></div>
    </div>
    <div class="row g-4">
      <div class="col-md-4">
        <div class="mv-card">
          <div class="mv-icon"><i class="bi bi-bullseye"></i></div>
          <h4>Our Mission</h4>
          <p>To provide exceptional, personalised beauty services in a warm and welcoming environment — using the finest products to help every client look and feel their absolute best.</p>
        </div>
      </div>
      <div class="col-md-4">
        <div class="mv-card">
          <div class="mv-icon"><i class="bi bi-eye"></i></div>
          <h4>Our Vision</h4>
          <p>To be the most trusted and loved beauty parlour in Tamil Nadu — a place where beauty meets artistry, and where every client leaves radiant, confident and happy.</p>
        </div>
      </div>
      <div class="col-md-4">
        <div class="mv-card">
          <div class="mv-icon"><i class="bi bi-heart"></i></div>
          <h4>Our Values</h4>
          <p>Integrity, excellence, creativity and care are at the heart of everything we do. We treat every client with warmth, respect and the utmost professional dedication.</p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- TEAM -->
<section class="team-section">
  <div class="container">
    <div class="text-center mb-5">
      <p class="section-label">The People Behind the Glow</p>
      <h2 class="section-title">Meet Our <em>Expert</em> Team</h2>
      <div class="divider-gold center"></div>
    </div>
    <div class="row g-4 justify-content-center">
      <div class="col-6 col-md-3">
        <div class="team-card">
          <img src="https://images.unsplash.com/photo-1438761681033-6461ffad8d80?w=300" alt="Team">
          <h6>Anita Krishnan</h6>
          <p>Founder & Head Stylist</p>
        </div>
      </div>
      <div class="col-6 col-md-3">
        <div class="team-card">
          <img src="https://images.unsplash.com/photo-1544005313-94ddf0286df2?w=300" alt="Team">
          <h6>Meera Subramanian</h6>
          <p>Bridal Specialist</p>
        </div>
      </div>
      <div class="col-6 col-md-3">
        <div class="team-card">
          <img src="https://images.unsplash.com/photo-1531746020798-e6953c6e8e04?w=300" alt="Team">
          <h6>Preethi Nair</h6>
          <p>Skincare Expert</p>
        </div>
      </div>
      <div class="col-6 col-md-3">
        <div class="team-card">
          <img src="https://images.unsplash.com/photo-1487412912498-0447578fcca8?w=300" alt="Team">
          <h6>Shalini Rajan</h6>
          <p>Nail Artist</p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- FOOTER -->
<footer>
  <div class="container">
    <div class="row g-5">
      <div class="col-lg-4">
        <div class="footer-brand mb-3">✦ Glow <span>Beauty</span></div>
        <p>Your premier destination for luxury beauty services. Where every visit leaves you glowing with confidence.</p>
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
