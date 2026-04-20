<?php
require_once 'config.php';

// ── Process form submission ──────────────────────────────────
$errors      = [];
$success     = false;
$old         = [];   // repopulate fields on error

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // CSRF check
    if (!verifyCsrfToken($_POST['csrf_token'] ?? '')) {
        $errors[] = 'Invalid security token. Please refresh the page and try again.';
    } else {
        // Sanitise & validate
        $old['full_name']   = trim($_POST['full_name']   ?? '');
        $old['phone']       = trim($_POST['phone']       ?? '');
        $old['email']       = trim($_POST['email']       ?? '');
        $old['place']       = trim($_POST['place']       ?? '');
        $old['appt_date']   = trim($_POST['appt_date']   ?? '');
        $old['appt_time']   = trim($_POST['appt_time']   ?? '');
        $old['service']     = trim($_POST['service']     ?? '');
        $old['persons']     = trim($_POST['persons']     ?? '1 Person');
        $old['special_req'] = trim($_POST['special_req'] ?? '');
        $sms_consent        = isset($_POST['sms_consent']) ? 1 : 0;

        if ($old['full_name'] === '')  $errors[] = 'Full name is required.';
        if ($old['phone']     === '')  $errors[] = 'Phone number is required.';
        if ($old['place']     === '')  $errors[] = 'Place / City is required.';
        if ($old['appt_date'] === '')  $errors[] = 'Preferred date is required.';
        if ($old['appt_time'] === '')  $errors[] = 'Preferred time is required.';
        if ($old['service']   === '')  $errors[] = 'Please select a service.';

        if ($old['email'] !== '' && !filter_var($old['email'], FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Please enter a valid email address.';
        }

        if ($old['appt_date'] !== '') {
            $today = date('Y-m-d');
            if ($old['appt_date'] < $today) {
                $errors[] = 'Appointment date cannot be in the past.';
            }
        }

        if (!$errors) {
            try {
                $db  = getDB();
                $sql = "INSERT INTO appointments
                            (user_id, full_name, phone, email, place, appt_date,
                             appt_time, service, persons, special_req, sms_consent)
                        VALUES
                            (:user_id, :full_name, :phone, :email, :place, :appt_date,
                             :appt_time, :service, :persons, :special_req, :sms_consent)";

                $stmt = $db->prepare($sql);
                $stmt->execute([
                    ':user_id'     => isLoggedIn() ? $_SESSION['user_id'] : null,
                    ':full_name'   => $old['full_name'],
                    ':phone'       => $old['phone'],
                    ':email'       => $old['email'],
                    ':place'       => $old['place'],
                    ':appt_date'   => $old['appt_date'],
                    ':appt_time'   => $old['appt_time'],
                    ':service'     => $old['service'],
                    ':persons'     => $old['persons'],
                    ':special_req' => $old['special_req'],
                    ':sms_consent' => $sms_consent,
                ]);

                $success = true;
                $old     = [];   // clear fields after success

                // Optional: send confirmation email here with mail()

            } catch (PDOException $e) {
                error_log('Appointment insert error: ' . $e->getMessage());
                $errors[] = 'Unable to save appointment. Please call us directly.';
            }
        }
    }
}

$csrf = generateCsrfToken();
$today = date('Y-m-d');
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Book Appointment – Glow Beauty Parlour</title>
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
  .appt-section{padding:5rem 0;}
  .form-wrap{background:#fff;border:1px solid var(--gold-light);padding:3rem;}
  .form-label{font-family:'Jost',sans-serif;font-weight:500;font-size:0.82rem;letter-spacing:1px;text-transform:uppercase;color:var(--dark);margin-bottom:0.4rem;}
  .form-control,.form-select{border:1px solid #e0cfd5;border-radius:0;padding:0.75rem 1rem;font-size:0.9rem;font-family:'Jost',sans-serif;color:var(--text);background:var(--cream);transition:border 0.3s;}
  .form-control:focus,.form-select:focus{border-color:var(--rose);box-shadow:0 0 0 3px rgba(232,160,176,0.15);background:#fff;outline:none;}
  .form-control.is-invalid,.form-select.is-invalid{border-color:#dc3545;}
  .section-label{font-family:'Jost',sans-serif;font-weight:300;letter-spacing:5px;text-transform:uppercase;color:var(--gold);font-size:0.78rem;margin-bottom:0.5rem;}
  .section-title{font-family:'Playfair Display',serif;font-size:clamp(1.8rem,3.5vw,2.8rem);color:var(--dark);line-height:1.2;}
  .section-title em{color:var(--deep-rose);font-style:italic;}
  .divider-gold{width:60px;height:2px;background:var(--gold);margin:1.2rem 0 2rem;}
  .info-card{background:var(--dark);padding:2rem;color:#fff;height:100%;}
  .info-card h5{font-family:'Playfair Display',serif;font-size:1.3rem;color:var(--gold-light);}
  .info-item{display:flex;gap:0.8rem;margin-bottom:1.5rem;align-items:flex-start;}
  .info-icon{width:38px;height:38px;background:rgba(201,164,76,0.15);border-radius:50%;display:flex;align-items:center;justify-content:center;color:var(--gold);font-size:1rem;flex-shrink:0;}
  .info-item p{color:rgba(255,255,255,0.75);font-size:0.85rem;line-height:1.6;margin:0;}
  .info-item strong{display:block;color:#fff;font-size:0.85rem;margin-bottom:0.2rem;}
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
        <li class="nav-item"><a class="nav-link" href="contact.php">Contact</a></li>
        <li class="nav-item ms-lg-2"><a class="btn btn-gold text-decoration-none active" href="appointment.php">Book Now</a></li>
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
        <li class="breadcrumb-item active">Book Appointment</li>
      </ol>
    </nav>
    <h1>Book Your <em>Appointment</em></h1>
    <p style="color:rgba(255,255,255,0.7);font-family:'Cormorant Garamond',serif;font-size:1.2rem;margin-top:0.5rem;">Reserve your spot for a luxurious beauty experience.</p>
  </div>
</section>

<section class="appt-section">
  <div class="container">
    <div class="row g-4">
      <!-- FORM -->
      <div class="col-lg-8">
        <div class="form-wrap">
          <p class="section-label">Book Online</p>
          <h2 class="section-title" style="font-size:2rem;">Fill in Your <em>Details</em></h2>
          <div class="divider-gold"></div>

          <?php if ($success): ?>
          <div class="success-msg" id="successMsg">
            <i class="bi bi-check-circle-fill me-2" style="color:var(--deep-rose)"></i>
            <strong>Appointment Request Submitted!</strong><br>
            <span style="font-size:0.88rem;color:#7a5a65;">Thank you! We'll confirm your appointment via phone within 2 hours. See you soon! ✨</span>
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

          <form method="POST" action="appointment.php" novalidate>
            <input type="hidden" name="csrf_token" value="<?= e($csrf) ?>">
            <div class="row g-3">
              <div class="col-md-6">
                <label class="form-label">Full Name *</label>
                <input type="text" class="form-control <?= isset($old['full_name']) && $old['full_name']==='' ? 'is-invalid' : '' ?>"
                       name="full_name" placeholder="Your full name" id="nameInput"
                       value="<?= e($old['full_name'] ?? '') ?>">
              </div>
              <div class="col-md-6">
                <label class="form-label">Phone Number *</label>
                <input type="tel" class="form-control <?= isset($old['phone']) && $old['phone']==='' ? 'is-invalid' : '' ?>"
                       name="phone" placeholder="+91 XXXXX XXXXX" id="phoneInput"
                       value="<?= e($old['phone'] ?? '') ?>">
              </div>
              <div class="col-md-6">
                <label class="form-label">Email Address</label>
                <input type="email" class="form-control" name="email"
                       placeholder="your@email.com" value="<?= e($old['email'] ?? '') ?>">
              </div>
              <div class="col-md-6">
                <label class="form-label">Place / City *</label>
                <input type="text" class="form-control <?= isset($old['place']) && $old['place']==='' ? 'is-invalid' : '' ?>"
                       name="place" placeholder="Your city or area" id="placeInput"
                       value="<?= e($old['place'] ?? '') ?>">
              </div>
              <div class="col-md-6">
                <label class="form-label">Preferred Date *</label>
                <input type="date" class="form-control" name="appt_date" id="dateInput"
                       min="<?= $today ?>" value="<?= e($old['appt_date'] ?? '') ?>">
              </div>
              <div class="col-md-6">
                <label class="form-label">Preferred Time *</label>
                <select class="form-select" name="appt_time" id="timeInput">
                  <option value="">Select a time slot</option>
                  <?php
                  $slots = ['9:00 AM – 10:00 AM','10:00 AM – 11:00 AM','11:00 AM – 12:00 PM',
                            '12:00 PM – 1:00 PM','2:00 PM – 3:00 PM','3:00 PM – 4:00 PM',
                            '4:00 PM – 5:00 PM','5:00 PM – 6:00 PM','6:00 PM – 7:00 PM'];
                  foreach ($slots as $slot):
                      $sel = (($old['appt_time'] ?? '') === $slot) ? 'selected' : '';
                  ?>
                  <option <?= $sel ?>><?= e($slot) ?></option>
                  <?php endforeach; ?>
                </select>
              </div>
              <div class="col-md-6">
                <label class="form-label">Service Type *</label>
                <select class="form-select" name="service" id="serviceInput">
                  <option value="">Select a service</option>
                  <?php
                  $serviceGroups = [
                    'Hair Services'       => ['Hair Cut & Styling','Hair Spa','Hair Colouring','Hair Straightening'],
                    'Skincare'            => ['Classic Facial','Gold Facial','Deep Cleanup','Acne Treatment','De-Tan Treatment'],
                    'Nail Services'       => ['Manicure','Pedicure','Nail Art','Gel Nails'],
                    'Bridal & Special'    => ['Bridal Makeup','Party Makeup','Bridal Package'],
                    'Other'               => ['Threading / Waxing','Head Massage','Body Spa'],
                  ];
                  foreach ($serviceGroups as $group => $services):
                  ?>
                  <optgroup label="<?= e($group) ?>">
                    <?php foreach ($services as $svc):
                        $sel = (($old['service'] ?? '') === $svc) ? 'selected' : '';
                    ?>
                    <option <?= $sel ?>><?= e($svc) ?></option>
                    <?php endforeach; ?>
                  </optgroup>
                  <?php endforeach; ?>
                </select>
              </div>
              <div class="col-md-6">
                <label class="form-label">Number of Persons</label>
                <select class="form-select" name="persons">
                  <?php
                  $personOpts = ['1 Person','2 Persons','3 Persons','4+ Persons (Group)'];
                  foreach ($personOpts as $p):
                      $sel = (($old['persons'] ?? '1 Person') === $p) ? 'selected' : '';
                  ?>
                  <option <?= $sel ?>><?= e($p) ?></option>
                  <?php endforeach; ?>
                </select>
              </div>
              <div class="col-12">
                <label class="form-label">Reason / Special Request</label>
                <textarea class="form-control" name="special_req" rows="4"
                          placeholder="Any special requests, occasion details, skin concerns, etc."><?= e($old['special_req'] ?? '') ?></textarea>
              </div>
              <div class="col-12">
                <div class="form-check">
                  <input class="form-check-input" type="checkbox" name="sms_consent" id="agreeCheck"
                         style="border-radius:0;" <?= ($old['sms_consent'] ?? 0) ? 'checked' : '' ?>>
                  <label class="form-check-label" for="agreeCheck" style="font-size:0.85rem;color:#7a5a65;">
                    I agree to receive appointment confirmations via SMS/WhatsApp.
                  </label>
                </div>
              </div>
              <div class="col-12">
                <button type="submit" class="btn btn-gold w-100" style="padding:1rem;font-size:0.9rem;letter-spacing:3px;">
                  <i class="bi bi-calendar-check me-2"></i>Confirm Appointment
                </button>
              </div>
            </div>
          </form>
          <?php endif; ?>
        </div>
      </div>

      <!-- SIDEBAR -->
      <div class="col-lg-4">
        <div class="info-card">
          <h5 class="mb-4">Appointment Info</h5>
          <div class="info-item">
            <div class="info-icon"><i class="bi bi-clock"></i></div>
            <div><strong>Working Hours</strong><p>Mon – Sat: 9:00 AM – 8:00 PM<br>Sunday: 10:00 AM – 6:00 PM</p></div>
          </div>
          <div class="info-item">
            <div class="info-icon"><i class="bi bi-telephone"></i></div>
            <div><strong>Call Us</strong><p>+91 98765 43210<br>+91 98765 43211</p></div>
          </div>
          <div class="info-item">
            <div class="info-icon"><i class="bi bi-whatsapp"></i></div>
            <div><strong>WhatsApp</strong><p>+91 98765 43210<br>Available 9 AM – 8 PM</p></div>
          </div>
          <div class="info-item">
            <div class="info-icon"><i class="bi bi-geo-alt"></i></div>
            <div><strong>Parlour Address</strong><p>123 MG Road, Salem<br>Tamil Nadu – 636 001</p></div>
          </div>
          <hr style="border-color:rgba(255,255,255,0.1);margin:1.5rem 0;">
          <h5 class="mb-3" style="font-size:1rem;">Booking Policy</h5>
          <ul style="list-style:none;padding:0;">
            <li style="color:rgba(255,255,255,0.65);font-size:0.82rem;line-height:2.2;"><i class="bi bi-check2 me-2" style="color:var(--gold)"></i>Advance booking preferred</li>
            <li style="color:rgba(255,255,255,0.65);font-size:0.82rem;line-height:2.2;"><i class="bi bi-check2 me-2" style="color:var(--gold)"></i>Walk-ins welcome (subject to availability)</li>
            <li style="color:rgba(255,255,255,0.65);font-size:0.82rem;line-height:2.2;"><i class="bi bi-check2 me-2" style="color:var(--gold)"></i>Bridal bookings: 3–4 weeks advance</li>
            <li style="color:rgba(255,255,255,0.65);font-size:0.82rem;line-height:2.2;"><i class="bi bi-check2 me-2" style="color:var(--gold)"></i>Cancellation: 24 hours notice</li>
          </ul>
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
  // Client-side validation (kept from original)
  function submitForm() {
    const name    = document.getElementById('nameInput').value;
    const phone   = document.getElementById('phoneInput').value;
    const place   = document.getElementById('placeInput').value;
    const date    = document.getElementById('dateInput').value;
    const time    = document.getElementById('timeInput').value;
    const service = document.getElementById('serviceInput').value;
    if (!name || !phone || !place || !date || !time || !service) {
      alert('Please fill in all required fields marked with *');
      return;
    }
  }
  <?php if ($success): ?>
  document.getElementById('successMsg').scrollIntoView({behavior:'smooth',block:'center'});
  <?php endif; ?>
</script>
</body>
</html>
