<?php require_once 'config.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Glow Beauty Parlour – Home</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,700;1,400&family=Cormorant+Garamond:wght@300;400;600&family=Jost:wght@300;400;500&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
<style>
  :root {
    --rose: #e8a0b0;
    --deep-rose: #c9647e;
    --blush: #f9e8ee;
    --gold: #c9a84c;
    --gold-light: #e8d5a3;
    --cream: #fdf6f0;
    --dark: #2c1a1f;
    --text: #4a3040;
  }
  * { margin: 0; padding: 0; box-sizing: border-box; }
  body { font-family: 'Jost', sans-serif; background: var(--cream); color: var(--text); }

  /* NAVBAR */
  .navbar { background: rgba(255,255,255,0.97); backdrop-filter: blur(10px); border-bottom: 1px solid var(--gold-light); padding: 0.8rem 0; position: sticky; top: 0; z-index: 1000; }
  .navbar-brand { font-family: 'Playfair Display', serif; font-size: 1.6rem; color: var(--deep-rose) !important; letter-spacing: 1px; }
  .navbar-brand span { color: var(--gold); }
  .nav-link { font-family: 'Jost', sans-serif; font-weight: 500; color: var(--text) !important; letter-spacing: 0.5px; font-size: 0.88rem; text-transform: uppercase; padding: 0.5rem 1rem !important; transition: color 0.3s; position: relative; }
  .nav-link::after { content: ''; position: absolute; bottom: 0; left: 1rem; right: 1rem; height: 2px; background: var(--gold); transform: scaleX(0); transition: transform 0.3s; }
  .nav-link:hover::after, .nav-link.active::after { transform: scaleX(1); }
  .nav-link:hover { color: var(--deep-rose) !important; }
  .navbar-toggler { border: 1px solid var(--rose); }

  /* HERO */
  .hero { position: relative; height: 92vh; min-height: 600px; overflow: hidden; display: flex; align-items: center; }
  .hero-bg { position: absolute; inset: 0; background: url('https://images.unsplash.com/photo-1560066984-138dadb4c035?w=1600') center/cover no-repeat; }
  .hero-overlay { position: absolute; inset: 0; background: linear-gradient(110deg, rgba(44,26,31,0.82) 40%, rgba(201,100,126,0.35) 100%); }
  .hero-content { position: relative; z-index: 2; }
  .hero-eyebrow { font-family: 'Jost', sans-serif; font-weight: 300; letter-spacing: 6px; text-transform: uppercase; color: var(--gold-light); font-size: 0.8rem; margin-bottom: 1.2rem; }
  .hero-title { font-family: 'Playfair Display', serif; font-size: clamp(2.8rem, 6vw, 5rem); color: #fff; line-height: 1.1; margin-bottom: 1.5rem; }
  .hero-title em { color: var(--rose); font-style: italic; }
  .hero-sub { font-family: 'Cormorant Garamond', serif; font-size: 1.25rem; color: rgba(255,255,255,0.8); font-weight: 300; margin-bottom: 2.5rem; line-height: 1.7; max-width: 480px; }
  .btn-gold { background: var(--gold); color: #fff; border: none; padding: 0.85rem 2.2rem; font-family: 'Jost', sans-serif; font-weight: 500; letter-spacing: 2px; text-transform: uppercase; font-size: 0.82rem; transition: all 0.3s; border-radius: 0; }
  .btn-gold:hover { background: var(--deep-rose); color: #fff; transform: translateY(-2px); box-shadow: 0 8px 25px rgba(201,100,126,0.4); }
  .btn-outline-light-custom { border: 1px solid rgba(255,255,255,0.6); color: #fff; padding: 0.85rem 2.2rem; font-family: 'Jost', sans-serif; font-weight: 300; letter-spacing: 2px; text-transform: uppercase; font-size: 0.82rem; transition: all 0.3s; border-radius: 0; background: transparent; }
  .btn-outline-light-custom:hover { background: rgba(255,255,255,0.15); color: #fff; }
  .hero-badge { position: absolute; right: 8%; bottom: 12%; z-index: 2; background: var(--gold); color: #fff; width: 130px; height: 130px; border-radius: 50%; display: flex; flex-direction: column; align-items: center; justify-content: center; text-align: center; animation: spin-slow 12s linear infinite; }
  .hero-badge-inner { animation: spin-slow 12s linear infinite reverse; text-align: center; }
  .hero-badge-inner .num { font-family: 'Playfair Display', serif; font-size: 2.2rem; font-weight: 700; display: block; line-height: 1; }
  .hero-badge-inner .lbl { font-size: 0.65rem; letter-spacing: 2px; text-transform: uppercase; display: block; }
  @keyframes spin-slow { from { transform: rotate(0deg); } to { transform: rotate(360deg); } }

  /* INTRO STRIP */
  .intro-strip { background: linear-gradient(135deg, var(--deep-rose), #8b3a52); padding: 3.5rem 0; }
  .intro-strip h2 { font-family: 'Playfair Display', serif; color: #fff; font-size: 2.2rem; }
  .intro-strip p { color: rgba(255,255,255,0.85); font-family: 'Cormorant Garamond', serif; font-size: 1.1rem; line-height: 1.8; }
  .intro-icon { color: var(--gold-light); font-size: 2rem; margin-bottom: 0.5rem; }

  /* SECTION TITLES */
  .section-label { font-family: 'Jost', sans-serif; font-weight: 300; letter-spacing: 5px; text-transform: uppercase; color: var(--gold); font-size: 0.78rem; margin-bottom: 0.5rem; }
  .section-title { font-family: 'Playfair Display', serif; font-size: clamp(1.8rem, 3.5vw, 2.8rem); color: var(--dark); line-height: 1.2; }
  .section-title em { color: var(--deep-rose); font-style: italic; }
  .divider-gold { width: 60px; height: 2px; background: var(--gold); margin: 1.2rem 0 2rem; }
  .divider-gold.center { margin: 1.2rem auto 2rem; }

  /* SERVICES */
  .services-section { padding: 6rem 0; background: #fff; }
  .service-card { border: none; border-radius: 0; overflow: hidden; transition: all 0.4s; position: relative; }
  .service-card:hover { transform: translateY(-10px); box-shadow: 0 20px 50px rgba(201,100,126,0.2) !important; }
  .service-card img { height: 260px; object-fit: cover; transition: transform 0.5s; filter: brightness(0.95); }
  .service-card:hover img { transform: scale(1.05); }
  .service-card .card-body { padding: 1.5rem; background: #fff; border-top: 3px solid var(--gold); }
  .service-card .card-title { font-family: 'Playfair Display', serif; font-size: 1.2rem; color: var(--dark); }
  .service-card .card-text { font-size: 0.88rem; color: #7a5a65; line-height: 1.7; }
  .service-card .tag { font-family: 'Jost', sans-serif; font-size: 0.72rem; letter-spacing: 2px; text-transform: uppercase; color: var(--gold); }
  .service-overlay { position: absolute; top: 0; left: 0; right: 0; bottom: 0; background: linear-gradient(to top, rgba(44,26,31,0.7) 0%, transparent 50%); opacity: 0; transition: opacity 0.4s; }
  .service-card:hover .service-overlay { opacity: 1; }

  /* TESTIMONIALS */
  .testimonials-section { padding: 6rem 0; background: var(--blush); }
  .testimonial-card { background: #fff; border: none; border-radius: 0; padding: 2.5rem; position: relative; border-bottom: 3px solid var(--rose); }
  .testimonial-card::before { content: '\201C'; font-family: 'Playfair Display', serif; font-size: 5rem; color: var(--rose); opacity: 0.3; position: absolute; top: -10px; left: 20px; line-height: 1; }
  .testimonial-card .stars { color: var(--gold); letter-spacing: 2px; }
  .testimonial-card p { font-family: 'Cormorant Garamond', serif; font-size: 1.1rem; line-height: 1.8; color: var(--text); }
  .testimonial-card .client-name { font-family: 'Jost', sans-serif; font-weight: 500; color: var(--deep-rose); font-size: 0.9rem; letter-spacing: 1px; text-transform: uppercase; }
  .testimonial-card .client-role { font-size: 0.8rem; color: #999; }

  /* STATS */
  .stats-section { padding: 4rem 0; background: var(--dark); }
  .stat-num { font-family: 'Playfair Display', serif; font-size: 3.5rem; color: var(--gold); font-weight: 700; }
  .stat-label { font-family: 'Jost', sans-serif; font-weight: 300; letter-spacing: 3px; text-transform: uppercase; color: rgba(255,255,255,0.7); font-size: 0.75rem; }

  /* FOOTER */
  footer { background: var(--dark); padding: 4rem 0 1.5rem; border-top: 1px solid rgba(201,164,76,0.3); }
  .footer-brand { font-family: 'Playfair Display', serif; font-size: 1.8rem; color: #fff; }
  .footer-brand span { color: var(--gold); }
  footer p, footer a { color: rgba(255,255,255,0.6); font-size: 0.88rem; line-height: 2; text-decoration: none; }
  footer a:hover { color: var(--gold); }
  .footer-heading { font-family: 'Jost', sans-serif; font-weight: 500; letter-spacing: 3px; text-transform: uppercase; color: var(--gold); font-size: 0.78rem; margin-bottom: 1rem; }
  .footer-bottom { border-top: 1px solid rgba(255,255,255,0.1); padding-top: 1.5rem; margin-top: 3rem; }
  .footer-bottom p { color: rgba(255,255,255,0.4); font-size: 0.8rem; }
  .social-icon { width: 36px; height: 36px; border: 1px solid rgba(201,164,76,0.4); border-radius: 50%; display: inline-flex; align-items: center; justify-content: center; color: var(--gold) !important; font-size: 0.9rem; transition: all 0.3s; margin-right: 0.5rem; }
  .social-icon:hover { background: var(--gold); color: #fff !important; }

  /* CAROUSEL */
  .carousel-section { padding: 5rem 0; background: #fff; }
  .carousel-img { height: 420px; object-fit: cover; }
  .carousel-control-prev-icon, .carousel-control-next-icon { filter: invert(1); }
  .carousel-indicators [data-bs-target] { background-color: var(--gold); }

  /* ANIMATIONS */
  @keyframes fadeUp { from { opacity: 0; transform: translateY(30px); } to { opacity: 1; transform: translateY(0); } }
  .fade-up { animation: fadeUp 0.8s ease forwards; }
  .delay-1 { animation-delay: 0.2s; }
  .delay-2 { animation-delay: 0.4s; }
  .delay-3 { animation-delay: 0.6s; }

  @media (max-width: 768px) {
    .hero-badge { display: none; }
    .hero { height: 80vh; }
  }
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
        <li class="nav-item"><a class="nav-link active" href="index.php">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="about.php">About</a></li>
        <li class="nav-item"><a class="nav-link" href="services.php">Services</a></li>
        <li class="nav-item"><a class="nav-link" href="price.php">Pricing</a></li>
        <li class="nav-item"><a class="nav-link" href="product.php">Products</a></li>
        <li class="nav-item"><a class="nav-link" href="gallery.php">Gallery</a></li>
        <li class="nav-item"><a class="nav-link" href="contact.php">Contact</a></li>
        <li class="nav-item ms-lg-2"><a class="btn btn-gold text-decoration-none" href="appointment.php">Book Now</a></li>
        <li class="nav-item ms-1"><a class="nav-link" href="login.php"><i class="bi bi-person-circle"></i></a></li>
      </ul>
    </div>
  </div>
</nav>

<!-- HERO -->
<section class="hero">
  <div class="hero-bg"></div>
  <div class="hero-overlay"></div>
  <div class="container hero-content">
    <div class="row">
      <div class="col-lg-7">
        <p class="hero-eyebrow fade-up">✦ Luxury Beauty Experience</p>
        <h1 class="hero-title fade-up delay-1">Where Beauty<br>Meets <em>Artistry</em></h1>
        <p class="hero-sub fade-up delay-2">Indulge in premium beauty services crafted just for you. From radiant skincare to stunning bridal transformations — your glow starts here.</p>
        <div class="d-flex gap-3 flex-wrap fade-up delay-3">
          <a href="appointment.php" class="btn btn-gold">Book Appointment</a>
          <a href="services.php" class="btn-outline-light-custom text-decoration-none">Explore Services</a>
        </div>
      </div>
    </div>
  </div>
  <div class="hero-badge d-none d-lg-flex">
    <div class="hero-badge-inner">
      <span class="num">10+</span>
      <span class="lbl">Years of Glow</span>
    </div>
  </div>
</section>

<!-- INTRO STRIP -->
<section class="intro-strip">
  <div class="container">
    <div class="row g-4 text-center">
      <div class="col-md-4">
        <div class="intro-icon"><i class="bi bi-stars"></i></div>
        <h5 class="text-white" style="font-family:'Playfair Display',serif;">Premium Quality</h5>
        <p>We use only the finest certified beauty products for every treatment.</p>
      </div>
      <div class="col-md-4">
        <div class="intro-icon"><i class="bi bi-person-heart"></i></div>
        <h5 class="text-white" style="font-family:'Playfair Display',serif;">Expert Stylists</h5>
        <p>Our certified beauticians bring years of expertise and passion.</p>
      </div>
      <div class="col-md-4">
        <div class="intro-icon"><i class="bi bi-shield-check"></i></div>
        <h5 class="text-white" style="font-family:'Playfair Display',serif;">Hygiene First</h5>
        <p>Sterilised tools and clean workstations — always, for every client.</p>
      </div>
    </div>
  </div>
</section>

<!-- SERVICES PREVIEW -->
<section class="services-section">
  <div class="container">
    <div class="text-center mb-5">
      <p class="section-label">What We Offer</p>
      <h2 class="section-title">Our <em>Signature</em> Services</h2>
      <div class="divider-gold center"></div>
      <p class="text-muted" style="max-width:500px;margin:auto;">Experience the finest beauty treatments tailored to enhance your natural radiance.</p>
    </div>
    <div class="row g-4">
      <div class="col-md-6 col-lg-3">
        <div class="card service-card shadow-sm h-100">
          <div class="position-relative overflow-hidden">
            <img src="https://images.unsplash.com/photo-1522337360788-8b13dee7a37e?w=500" class="card-img-top w-100" alt="Hair">
            <div class="service-overlay"></div>
          </div>
          <div class="card-body">
            <p class="tag mb-1">✦ Hair Care</p>
            <h5 class="card-title">Hair Services</h5>
            <p class="card-text">Cut, colour, spa & straightening by expert stylists.</p>
            <a href="hair.php" class="btn btn-gold btn-sm mt-2">View Services</a>
          </div>
        </div>
      </div>
      <div class="col-md-6 col-lg-3">
        <div class="card service-card shadow-sm h-100">
          <div class="position-relative overflow-hidden">
            <img src="https://images.unsplash.com/photo-1570172619644-dfd03ed5d881?w=500" class="card-img-top w-100" alt="Skincare">
            <div class="service-overlay"></div>
          </div>
          <div class="card-body">
            <p class="tag mb-1">✦ Skin Care</p>
            <h5 class="card-title">Skincare</h5>
            <p class="card-text">Facials, cleanups & advanced skin treatments for glowing skin.</p>
            <a href="skincare.php" class="btn btn-gold btn-sm mt-2">View Services</a>
          </div>
        </div>
      </div>
      <div class="col-md-6 col-lg-3">
        <div class="card service-card shadow-sm h-100">
          <div class="position-relative overflow-hidden">
            <img src="https://images.unsplash.com/photo-1604654894610-df63bc536371?w=500" class="card-img-top w-100" alt="Nails">
            <div class="service-overlay"></div>
          </div>
          <div class="card-body">
            <p class="tag mb-1">✦ Nail Care</p>
            <h5 class="card-title">Nail Art</h5>
            <p class="card-text">Manicure, pedicure and creative nail art designs.</p>
            <a href="nail.php" class="btn btn-gold btn-sm mt-2">View Services</a>
          </div>
        </div>
      </div>
      <div class="col-md-6 col-lg-3">
        <div class="card service-card shadow-sm h-100">
          <div class="position-relative overflow-hidden">
            <img src="https://images.unsplash.com/photo-1487412947147-5cebf100ffc2?w=500" class="card-img-top w-100" alt="Bridal">
            <div class="service-overlay"></div>
          </div>
          <div class="card-body">
            <p class="tag mb-1">✦ Bridal</p>
            <h5 class="card-title">Bridal Makeup</h5>
            <p class="card-text">Complete bridal packages for your most special day.</p>
            <a href="services.php" class="btn btn-gold btn-sm mt-2">View Services</a>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- STATS -->
<section class="stats-section">
  <div class="container">
    <div class="row g-4 text-center">
      <div class="col-6 col-md-3">
        <div class="stat-num">2500+</div>
        <div class="stat-label">Happy Clients</div>
      </div>
      <div class="col-6 col-md-3">
        <div class="stat-num">10+</div>
        <div class="stat-label">Years Experience</div>
      </div>
      <div class="col-6 col-md-3">
        <div class="stat-num">25+</div>
        <div class="stat-label">Expert Stylists</div>
      </div>
      <div class="col-6 col-md-3">
        <div class="stat-num">500+</div>
        <div class="stat-label">Bridal Makeovers</div>
      </div>
    </div>
  </div>
</section>

<!-- CAROUSEL -->
<section class="carousel-section">
  <div class="container">
    <div class="text-center mb-5">
      <p class="section-label">Our Gallery</p>
      <h2 class="section-title">Beauty in Every <em>Detail</em></h2>
      <div class="divider-gold center"></div>
    </div>
    <div id="galleryCarousel" class="carousel slide" data-bs-ride="carousel">
      <div class="carousel-indicators">
        <button type="button" data-bs-target="#galleryCarousel" data-bs-slide-to="0" class="active"></button>
        <button type="button" data-bs-target="#galleryCarousel" data-bs-slide-to="1"></button>
        <button type="button" data-bs-target="#galleryCarousel" data-bs-slide-to="2"></button>
      </div>
      <div class="carousel-inner">
        <div class="carousel-item active">
          <img src="https://images.unsplash.com/photo-1560066984-138dadb4c035?w=1200" class="d-block w-100 carousel-img" alt="Salon">
        </div>
        <div class="carousel-item">
          <img src="https://images.unsplash.com/photo-1522337660859-02fbefca4702?w=1200" class="d-block w-100 carousel-img" alt="Makeup">
        </div>
        <div class="carousel-item">
          <img src="https://images.unsplash.com/photo-1516975080664-ed2fc6a32937?w=1200" class="d-block w-100 carousel-img" alt="Hair">
        </div>
      </div>
      <button class="carousel-control-prev" type="button" data-bs-target="#galleryCarousel" data-bs-slide="prev">
        <span class="carousel-control-prev-icon"></span>
      </button>
      <button class="carousel-control-next" type="button" data-bs-target="#galleryCarousel" data-bs-slide="next">
        <span class="carousel-control-next-icon"></span>
      </button>
    </div>
  </div>
</section>

<!-- TESTIMONIALS -->
<section class="testimonials-section">
  <div class="container">
    <div class="text-center mb-5">
      <p class="section-label">Client Love</p>
      <h2 class="section-title">What Our Clients <em>Say</em></h2>
      <div class="divider-gold center"></div>
    </div>
    <div class="row g-4">
      <div class="col-md-4">
        <div class="testimonial-card">
          <div class="stars mb-2">★★★★★</div>
          <p>"I got my bridal makeup done here and I looked absolutely stunning. The team was professional, warm and understood exactly what I wanted."</p>
          <div class="mt-3">
            <p class="client-name mb-0">Priya Sharma</p>
            <p class="client-role">Bride, Chennai</p>
          </div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="testimonial-card">
          <div class="stars mb-2">★★★★★</div>
          <p>"The hair spa treatment left my hair silky smooth. The parlour is clean, elegant and the staff are always smiling. My go-to salon!"</p>
          <div class="mt-3">
            <p class="client-name mb-0">Divya Menon</p>
            <p class="client-role">Regular Client</p>
          </div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="testimonial-card">
          <div class="stars mb-2">★★★★☆</div>
          <p>"Tried the facial and nail art services — both were outstanding. The products they use are premium quality. Highly recommend Glow Parlour!"</p>
          <div class="mt-3">
            <p class="client-name mb-0">Ananya Rao</p>
            <p class="client-role">First-time Client</p>
          </div>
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
          <a href="#" class="social-icon"><i class="bi bi-youtube"></i></a>
        </div>
      </div>
      <div class="col-6 col-lg-2">
        <div class="footer-heading">Pages</div>
        <div><a href="about.php">About Us</a></div>
        <div><a href="services.php">Services</a></div>
        <div><a href="price.php">Pricing</a></div>
        <div><a href="gallery.php">Gallery</a></div>
      </div>
      <div class="col-6 col-lg-2">
        <div class="footer-heading">Services</div>
        <div><a href="hair.php">Hair Care</a></div>
        <div><a href="skincare.php">Skincare</a></div>
        <div><a href="nail.php">Nail Art</a></div>
        <div><a href="services.php">Bridal</a></div>
      </div>
      <div class="col-lg-4">
        <div class="footer-heading">Contact</div>
        <p><i class="bi bi-geo-alt me-2" style="color:var(--gold)"></i>123 MG Road, Salem, Tamil Nadu</p>
        <p><i class="bi bi-telephone me-2" style="color:var(--gold)"></i>+91 98765 43210</p>
        <p><i class="bi bi-envelope me-2" style="color:var(--gold)"></i>glowbeauty@email.com</p>
        <p><i class="bi bi-clock me-2" style="color:var(--gold)"></i>Mon–Sat: 9 AM – 8 PM</p>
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
