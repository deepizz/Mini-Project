<?php
require_once 'config.php';

$errors  = [];
$success = false;
$old     = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!verifyCsrfToken($_POST['csrf_token'] ?? '')) {
        $errors[] = 'Invalid security token. Please refresh and try again.';
    } else {
        $old['full_name'] = trim($_POST['full_name'] ?? '');
        $old['phone']     = trim($_POST['phone']     ?? '');
        $old['email']     = trim($_POST['email']     ?? '');
        $old['subject']   = trim($_POST['subject']   ?? 'General Enquiry');
        $old['message']   = trim($_POST['message']   ?? '');

        if ($old['full_name'] === '') $errors[] = 'Your name is required.';
        if ($old['email']     === '') $errors[] = 'Email address is required.';
        if ($old['message']   === '') $errors[] = 'Message cannot be empty.';

        if ($old['email'] !== '' && !filter_var($old['email'], FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Please enter a valid email address.';
        }

        if (!$errors) {
            try {
                $db   = getDB();
                $stmt = $db->prepare(
                    "INSERT INTO contact_messages (full_name, phone, email, subject, message)
                     VALUES (:full_name, :phone, :email, :subject, :message)"
                );
                $stmt->execute([
                    ':full_name' => $old['full_name'],
                    ':phone'     => $old['phone'],
                    ':email'     => $old['email'],
                    ':subject'   => $old['subject'],
                    ':message'   => $old['message'],
                ]);

                // Optional: send notification email to admin
                // mail(SITE_EMAIL, 'New Contact Message from '.$old['full_name'], $old['message']);

                $success = true;
                $old     = [];
            } catch (PDOException $e) {
                error_log('Contact insert error: ' . $e->getMessage());
                $errors[] = 'Could not send message. Please email us directly.';
            }
        }
    }
}

$csrf = generateCsrfToken();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Contact – Glow Beauty Parlour</title>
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
  .contact-section{padding:5rem 0;}
  .form-wrap{background:#fff;padding:3rem;border:1px solid var(--gold-light);}
  .form-label{font-family:'Jost',sans-serif;font-weight:500;font-size:0.82rem;letter-spacing:1px;text-transform:uppercase;color:var(--dark);margin-bottom:0.4rem;}
  .form-control{border:1px solid #e0cfd5;border-radius:0;padding:0.75rem 1rem;font-size:0.9rem;font-family:'Jost',sans-serif;color:var(--text);background:var(--cream);transition:border 0.3s;}
  .form-control:focus{border-color:var(--rose);box-shadow:0 0 0 3px rgba(232,160,176,0.15);background:#fff;outline:none;}
  .form-control.is-invalid{border-color:#dc3545;}
  .contact-info-card{background:#fff;border-top:4px solid var(--gold);padding:2rem;text-align:center;transition:all 0.3s;height:100%;}
  .contact-info-card:hover{transform:translateY(-6px);box-shadow:0 15px 40px rgba(201,100,126,0.12);}
  .ci-icon{width:56px;height:56px;background:var(--blush);border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:1.4rem;color:var(--deep-rose);margin:0 auto 1rem;}
  .contact-info-card h6{font-family:'Playfair Display',serif;font-size:1.05rem;color:var(--dark);}
  .contact-info-card p{font-size:0.88rem;color:#7a5a65;line-height:1.8;margin:0;}
  .contact-info-card a{color:var(--deep-rose);text-decoration:none;font-weight:500;}
  .map-placeholder{background:linear-gradient(135deg,#f0e6eb,#e8d5a3);height:350px;display:flex;align-items:center;justify-content:center;border:2px dashed var(--rose);position:relative;}
  .map-pin{font-size:3rem;color:var(--deep-rose);}
  .map-label{font-family:'Playfair Display',serif;font-size:1.2rem;color:var(--dark);margin-top:0.5rem;}
  .map-addr{font-size:0.85rem;color:#7a5a65;margin-top:0.3rem;}
  .success-msg{background:var(--blush);border-left:4px solid var(--deep-rose);padding:1.5rem;margin-top:1.5rem;}
  .error-box{background:#fff0f5;border-left:4px solid #dc3545;padding:1rem 1.5rem;margin-bottom:1.5rem;font-size:0.88rem;color:#dc3545;}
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
        <li class="nav-item"><a class="nav-link" href="price.php">Pricing</a></li>
        <li class="nav-item"><a class="nav-link active" href="contact.php">Contact</a></li>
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
        <li class="breadcrumb-item active">Contact</li>
      </ol>
    </nav>
    <h1>Get in <em>Touch</em></h1>
    <p style="color:rgba(255,255,255,0.7);font-family:'Cormorant Garamond',serif;font-size:1.2rem;margin-top:0.5rem;">We'd love to hear from you. Reach out anytime.</p>
  </div>
</section>

<!-- INFO CARDS -->
<section style="padding:4rem 0;background:var(--blush);">
  <div class="container">
    <div class="row g-4">
      <div class="col-md-3">
        <div class="contact-info-card">
          <div class="ci-icon"><i class="bi bi-geo-alt-fill"></i></div>
          <h6>Our Address</h6>
          <p>123 MG Road, Salem<br>Tamil Nadu – 636 001</p>
        </div>
      </div>
      <div class="col-md-3">
        <div class="contact-info-card">
          <div class="ci-icon"><i class="bi bi-telephone-fill"></i></div>
          <h6>Phone Numbers</h6>
          <p><a href="tel:+919876543210">+91 98765 43210</a><br><a href="tel:+919876543211">+91 98765 43211</a></p>
        </div>
      </div>
      <div class="col-md-3">
        <div class="contact-info-card">
          <div class="ci-icon"><i class="bi bi-envelope-fill"></i></div>
          <h6>Email Address</h6>
          <p><a href="mailto:glowbeauty@email.com">glowbeauty@email.com</a><br><a href="mailto:booking@glowbeauty.com">booking@glowbeauty.com</a></p>
        </div>
      </div>
      <div class="col-md-3">
        <div class="contact-info-card">
          <div class="ci-icon"><i class="bi bi-clock-fill"></i></div>
          <h6>Working Hours</h6>
          <p>Mon – Sat: 9 AM – 8 PM<br>Sunday: 10 AM – 6 PM</p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- CONTACT FORM + MAP -->
<section class="contact-section">
  <div class="container">
    <div class="row g-5">
      <div class="col-lg-7">
        <div class="form-wrap">
          <p class="section-label">Send a Message</p>
          <h2 class="section-title" style="font-size:2rem;">We're Here to <em>Help</em></h2>
          <div class="divider-gold"></div>

          <?php if ($success): ?>
          <div class="success-msg" id="cSuccess">
            <i class="bi bi-check-circle-fill me-2" style="color:var(--deep-rose)"></i>
            <strong>Message Sent!</strong><br>
            <span style="font-size:0.88rem;color:#7a5a65;">Thank you for reaching out. We'll get back to you within 24 hours.</span>
          </div>
          <?php else: ?>

          <?php if ($errors): ?>
          <div class="error-box">
            <i class="bi bi-exclamation-circle me-2"></i>
            <strong>Please fix the following:</strong>
            <ul class="mb-0 mt-1">
              <?php foreach ($errors as $err): ?>
                <li><?= e($err) ?></li>
              <?php endforeach; ?>
            </ul>
          </div>
          <?php endif; ?>

          <form method="POST" action="contact.php" novalidate>
            <input type="hidden" name="csrf_token" value="<?= e($csrf) ?>">
            <div class="row g-3">
              <div class="col-md-6">
                <label class="form-label">Your Name *</label>
                <input type="text" class="form-control <?= isset($old['full_name']) && $old['full_name']==='' ? 'is-invalid' : '' ?>"
                       name="full_name" placeholder="Full name" id="cName"
                       value="<?= e($old['full_name'] ?? '') ?>">
              </div>
              <div class="col-md-6">
                <label class="form-label">Phone Number</label>
                <input type="tel" class="form-control" name="phone"
                       placeholder="+91 XXXXX XXXXX" value="<?= e($old['phone'] ?? '') ?>">
              </div>
              <div class="col-12">
                <label class="form-label">Email Address *</label>
                <input type="email" class="form-control <?= isset($old['email']) && $old['email']==='' ? 'is-invalid' : '' ?>"
                       name="email" placeholder="your@email.com" id="cEmail"
                       value="<?= e($old['email'] ?? '') ?>">
              </div>
              <div class="col-12">
                <label class="form-label">Subject</label>
                <select class="form-control" name="subject">
                  <?php
                  $subjects = ['General Enquiry','Appointment Booking','Bridal Package Enquiry',
                               'Pricing Information','Feedback / Complaint','Career Opportunity'];
                  foreach ($subjects as $sub):
                      $sel = (($old['subject'] ?? 'General Enquiry') === $sub) ? 'selected' : '';
                  ?>
                  <option <?= $sel ?>><?= e($sub) ?></option>
                  <?php endforeach; ?>
                </select>
              </div>
              <div class="col-12">
                <label class="form-label">Message *</label>
                <textarea class="form-control <?= isset($old['message']) && $old['message']==='' ? 'is-invalid' : '' ?>"
                          name="message" rows="5" placeholder="How can we help you?" id="cMsg"><?= e($old['message'] ?? '') ?></textarea>
              </div>
              <div class="col-12">
                <button type="submit" class="btn btn-gold w-100" style="padding:1rem;letter-spacing:3px;">
                  <i class="bi bi-send me-2"></i>Send Message
                </button>
              </div>
            </div>
          </form>
          <?php endif; ?>
        </div>
      </div>

      <div class="col-lg-5">
        <p class="section-label">Find Us</p>
        <h2 class="section-title" style="font-size:2rem;">Our <em>Location</em></h2>
        <div class="divider-gold"></div>
        <p style="font-family:'Cormorant Garamond',serif;font-size:1.05rem;line-height:1.8;margin-bottom:1.5rem;">Conveniently located in the heart of Salem, Tamil Nadu. Easy to reach by bus, auto or car. Ample parking space available.</p>
        <div class="map-placeholder text-center">
          <div>
            <div class="map-pin"><i class="bi bi-geo-alt-fill"></i></div>
            <div class="map-label">Glow Beauty Parlour</div>
            <div class="map-addr">123 MG Road, Salem, Tamil Nadu</div>
            <a href="https://maps.google.com/?q=Salem,Tamil+Nadu" target="_blank" class="btn btn-gold mt-3" style="font-size:0.78rem;padding:0.6rem 1.5rem;">Open in Google Maps</a>
          </div>
        </div>
        <div class="row g-3 mt-3">
          <div class="col-4 text-center">
            <a href="#" class="social-icon d-block mx-auto mb-1" style="width:42px;height:42px;font-size:1.1rem;"><i class="bi bi-instagram"></i></a>
            <small style="font-size:0.72rem;color:#7a5a65;letter-spacing:1px;">Instagram</small>
          </div>
          <div class="col-4 text-center">
            <a href="#" class="social-icon d-block mx-auto mb-1" style="width:42px;height:42px;font-size:1.1rem;"><i class="bi bi-facebook"></i></a>
            <small style="font-size:0.72rem;color:#7a5a65;letter-spacing:1px;">Facebook</small>
          </div>
          <div class="col-4 text-center">
            <a href="#" class="social-icon d-block mx-auto mb-1" style="width:42px;height:42px;font-size:1.1rem;"><i class="bi bi-whatsapp"></i></a>
            <small style="font-size:0.72rem;color:#7a5a65;letter-spacing:1px;">WhatsApp</small>
          </div>
        </div>
      </div>
    </div>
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
  // Original JS validation kept
  function sendMessage() {
    const n = document.getElementById('cName').value;
    const e = document.getElementById('cEmail').value;
    const m = document.getElementById('cMsg').value;
    if (!n || !e || !m) { alert('Please fill in all required fields.'); return; }
  }
  <?php if ($success): ?>
  document.getElementById('cSuccess').scrollIntoView({behavior:'smooth',block:'center'});
  <?php endif; ?>
</script>
</body>
</html>
