<?php require_once 'config.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Gallery – Glow Beauty Parlour</title>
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
  .page-hero{background:linear-gradient(120deg,var(--dark) 0%,#5c2d3e 100%);padding:5rem 0 4rem;}
  .page-hero h1{font-family:'Playfair Display',serif;color:#fff;font-size:3rem;}
  .page-hero h1 em{color:var(--rose);font-style:italic;}
  .breadcrumb-item{font-size:0.82rem;text-transform:uppercase;}
  .breadcrumb-item a{color:var(--gold-light);text-decoration:none;}
  .breadcrumb-item.active{color:rgba(255,255,255,0.6);}
  .breadcrumb-item+.breadcrumb-item::before{color:var(--gold);}
  .section-label{font-family:'Jost',sans-serif;font-weight:300;letter-spacing:5px;text-transform:uppercase;color:var(--gold);font-size:0.78rem;margin-bottom:0.5rem;}
  .section-title{font-family:'Playfair Display',serif;font-size:clamp(1.8rem,3.5vw,2.8rem);color:var(--dark);line-height:1.2;}
  .section-title em{color:var(--deep-rose);font-style:italic;}
  .divider-gold{width:60px;height:2px;background:var(--gold);margin:1.2rem 0 2rem;}
  .divider-gold.center{margin:1.2rem auto 2rem;}
  /* FILTER */
  .gallery-section{padding:5rem 0;background:#fff;}
  .filter-btn{border:1px solid var(--gold-light);background:transparent;color:var(--text);padding:0.5rem 1.5rem;font-family:'Jost',sans-serif;font-size:0.82rem;letter-spacing:1px;text-transform:uppercase;cursor:pointer;transition:all 0.3s;border-radius:0;}
  .filter-btn.active,.filter-btn:hover{background:var(--gold);color:#fff;border-color:var(--gold);}
  /* MASONRY-STYLE GRID */
  .gallery-grid{columns:3;column-gap:1rem;margin-top:2rem;}
  .gallery-item{break-inside:avoid;margin-bottom:1rem;overflow:hidden;position:relative;cursor:pointer;}
  .gallery-item img{width:100%;display:block;transition:transform 0.4s;}
  .gallery-item:hover img{transform:scale(1.05);}
  .gallery-overlay{position:absolute;inset:0;background:linear-gradient(to top,rgba(44,26,31,0.8) 0%,transparent 50%);opacity:0;transition:opacity 0.4s;display:flex;align-items:flex-end;padding:1rem;}
  .gallery-item:hover .gallery-overlay{opacity:1;}
  .overlay-label{font-family:'Jost',sans-serif;color:#fff;font-size:0.78rem;letter-spacing:2px;text-transform:uppercase;}
  @media (max-width:768px){.gallery-grid{columns:2;}}
  @media (max-width:480px){.gallery-grid{columns:1;}}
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
        <li class="nav-item"><a class="nav-link active" href="gallery.php">Gallery</a></li>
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
        <li class="breadcrumb-item active">Gallery</li>
      </ol>
    </nav>
    <h1>Our <em>Gallery</em></h1>
    <p style="color:rgba(255,255,255,0.7);font-family:'Cormorant Garamond',serif;font-size:1.2rem;margin-top:0.5rem;">A glimpse into the beauty we create every day.</p>
  </div>
</section>

<section class="gallery-section">
  <div class="container">
    <div class="text-center mb-4">
      <p class="section-label">Our Work</p>
      <h2 class="section-title">Beauty in Every <em>Frame</em></h2>
      <div class="divider-gold center"></div>
    </div>
    <!-- FILTERS -->
    <div class="d-flex flex-wrap gap-2 justify-content-center mb-4">
      <button class="filter-btn active" onclick="filterGallery('all', this)">All</button>
      <button class="filter-btn" onclick="filterGallery('hair', this)">Hair</button>
      <button class="filter-btn" onclick="filterGallery('skin', this)">Skincare</button>
      <button class="filter-btn" onclick="filterGallery('nails', this)">Nails</button>
      <button class="filter-btn" onclick="filterGallery('bridal', this)">Bridal</button>
    </div>

    <div class="gallery-grid" id="galleryGrid">
      <div class="gallery-item" data-cat="hair">
        <img src="https://images.unsplash.com/photo-1522337360788-8b13dee7a37e?w=500" alt="Hair">
        <div class="gallery-overlay"><span class="overlay-label">✦ Hair Care</span></div>
      </div>
      <div class="gallery-item" data-cat="bridal">
        <img src="https://images.unsplash.com/photo-1487412947147-5cebf100ffc2?w=500&h=600&fit=crop" alt="Bridal">
        <div class="gallery-overlay"><span class="overlay-label">✦ Bridal Makeup</span></div>
      </div>
      <div class="gallery-item" data-cat="skin">
        <img src="https://images.unsplash.com/photo-1570172619644-dfd03ed5d881?w=500" alt="Facial">
        <div class="gallery-overlay"><span class="overlay-label">✦ Skincare</span></div>
      </div>
      <div class="gallery-item" data-cat="nails">
        <img src="https://images.unsplash.com/photo-1604654894610-df63bc536371?w=500&h=400&fit=crop" alt="Nails">
        <div class="gallery-overlay"><span class="overlay-label">✦ Nail Art</span></div>
      </div>
      <div class="gallery-item" data-cat="hair">
        <img src="https://images.unsplash.com/photo-1560869713-b4e07b6e00eb?w=500&h=500&fit=crop" alt="Hair Colour">
        <div class="gallery-overlay"><span class="overlay-label">✦ Hair Colour</span></div>
      </div>
      <div class="gallery-item" data-cat="bridal">
        <img src="https://images.unsplash.com/photo-1519741347686-c1e0aadf4611?w=500" alt="Bridal 2">
        <div class="gallery-overlay"><span class="overlay-label">✦ Bridal Look</span></div>
      </div>
      <div class="gallery-item" data-cat="hair">
        <img src="https://images.unsplash.com/photo-1522338242992-e1a54906a8da?w=500&h=400&fit=crop" alt="Hair Styling">
        <div class="gallery-overlay"><span class="overlay-label">✦ Hair Styling</span></div>
      </div>
      <div class="gallery-item" data-cat="skin">
        <img src="https://images.unsplash.com/photo-1516975080664-ed2fc6a32937?w=500" alt="Spa">
        <div class="gallery-overlay"><span class="overlay-label">✦ Spa Treatment</span></div>
      </div>
      <div class="gallery-item" data-cat="nails">
        <img src="https://images.unsplash.com/photo-1604654894610-df63bc536371?w=500&h=600&fit=crop" alt="Nail Design">
        <div class="gallery-overlay"><span class="overlay-label">✦ Nail Design</span></div>
      </div>
      <div class="gallery-item" data-cat="bridal">
        <img src="https://images.unsplash.com/photo-1519415510236-718bdfcd89c8?w=500" alt="Makeup">
        <div class="gallery-overlay"><span class="overlay-label">✦ Makeup</span></div>
      </div>
      <div class="gallery-item" data-cat="hair">
        <img src="https://images.unsplash.com/photo-1562322140-8baeececf3df?w=500" alt="Haircut">
        <div class="gallery-overlay"><span class="overlay-label">✦ Haircut</span></div>
      </div>
      <div class="gallery-item" data-cat="skin">
        <img src="https://images.unsplash.com/photo-1540555700478-4be289fbecef?w=500&h=500&fit=crop" alt="Skincare">
        <div class="gallery-overlay"><span class="overlay-label">✦ Skincare</span></div>
      </div>
    </div>
  </div>
</section>

<section class="cta-strip">
  <div class="container">
    <h3 class="mb-2">Love What You See?</h3>
    <p class="mb-4">Book your appointment and let us create your perfect look.</p>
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
<script>
  function filterGallery(cat, btn) {
    document.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
    btn.classList.add('active');
    document.querySelectorAll('.gallery-item').forEach(item => {
      if (cat === 'all' || item.dataset.cat === cat) {
        item.style.display = 'block';
      } else {
        item.style.display = 'none';
      }
    });
  }
</script>
</body>
</html>
