<?php
require_once 'config.php';

// If already logged in, redirect home
if (isLoggedIn()) {
    redirect('index.php');
}

$errors   = [];
$old_user = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!verifyCsrfToken($_POST['csrf_token'] ?? '')) {
        $errors[] = 'Invalid security token. Please refresh and try again.';
    } else {
        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';
        $remember = isset($_POST['remember']);
        $old_user = $username;

        if ($username === '' || $password === '') {
            $errors[] = 'Please enter both username/email and password.';
        } else {
            try {
                $db   = getDB();
                $stmt = $db->prepare(
                    "SELECT id, username, email, password, full_name, role
                     FROM users
                     WHERE username = :u OR email = :u
                     LIMIT 1"
                );
                $stmt->execute([':u' => $username]);
                $user = $stmt->fetch();

                if ($user && password_verify($password, $user['password'])) {
                    // Regenerate session ID to prevent fixation
                    session_regenerate_id(true);

                    $_SESSION['user_id']   = $user['id'];
                    $_SESSION['username']  = $user['username'];
                    $_SESSION['full_name'] = $user['full_name'];
                    $_SESSION['role']      = $user['role'];
                    $_SESSION['login_time'] = time();

                    // Persistent cookie (30 days) if "Remember me" checked
                    if ($remember) {
                        $token = bin2hex(random_bytes(32));
                        setcookie('remember_token', $token, time() + 30 * 86400, '/', '', false, true);
                        // Store token in DB for production remember-me feature
                    }

                    setFlash('success', 'Welcome back, ' . $user['full_name'] . '!');
                    redirect('index.php');
                } else {
                    $errors[] = 'Incorrect username or password. Please try again.';
                }
            } catch (PDOException $e) {
                error_log('Login error: ' . $e->getMessage());
                $errors[] = 'Login failed. Please try again later.';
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
<title>Login – Glow Beauty Parlour</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,700;1,400&family=Cormorant+Garamond:wght@300;400;600&family=Jost:wght@300;400;500&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
<style>
  :root{--rose:#e8a0b0;--deep-rose:#c9647e;--blush:#f9e8ee;--gold:#c9a84c;--gold-light:#e8d5a3;--cream:#fdf6f0;--dark:#2c1a1f;--text:#4a3040;}
  *{margin:0;padding:0;box-sizing:border-box;}
  body{font-family:'Jost',sans-serif;background:var(--dark);min-height:100vh;display:flex;flex-direction:column;}
  .login-wrapper{flex:1;display:flex;min-height:100vh;}
  .left-panel{background:url('https://images.unsplash.com/photo-1560066984-138dadb4c035?w=900') center/cover no-repeat;flex:1;position:relative;display:flex;align-items:flex-end;padding:3rem;}
  .left-panel::before{content:'';position:absolute;inset:0;background:linear-gradient(to top,rgba(44,26,31,0.95) 0%,rgba(44,26,31,0.3) 60%);}
  .left-content{position:relative;z-index:2;}
  .left-brand{font-family:'Playfair Display',serif;font-size:2rem;color:#fff;}
  .left-brand span{color:var(--gold);}
  .left-content p{font-family:'Cormorant Garamond',serif;color:rgba(255,255,255,0.75);font-size:1.05rem;line-height:1.8;margin-top:0.5rem;max-width:340px;}
  .feature-tag{display:inline-block;background:rgba(201,164,76,0.15);border:1px solid rgba(201,164,76,0.3);color:var(--gold-light);font-size:0.75rem;letter-spacing:2px;padding:0.4rem 0.9rem;text-transform:uppercase;margin-bottom:1rem;}
  .right-panel{width:480px;background:var(--cream);display:flex;align-items:center;justify-content:center;padding:3rem 2.5rem;}
  .login-box{width:100%;}
  .login-box .brand{font-family:'Playfair Display',serif;font-size:1.6rem;color:var(--deep-rose);margin-bottom:0.3rem;}
  .login-box .brand span{color:var(--gold);}
  .login-box h2{font-family:'Playfair Display',serif;font-size:1.8rem;color:var(--dark);margin-bottom:0.3rem;}
  .login-box h2 em{color:var(--deep-rose);font-style:italic;}
  .login-box .sub{font-family:'Cormorant Garamond',serif;color:#7a5a65;font-size:1rem;margin-bottom:2rem;}
  .divider-gold{width:50px;height:2px;background:var(--gold);margin:1rem 0 1.5rem;}
  .form-label{font-family:'Jost',sans-serif;font-weight:500;font-size:0.78rem;letter-spacing:1.5px;text-transform:uppercase;color:var(--dark);margin-bottom:0.4rem;}
  .form-control{border:1px solid #e0cfd5;border-radius:0;padding:0.85rem 1rem;font-size:0.9rem;font-family:'Jost',sans-serif;color:var(--text);background:#fff;transition:border 0.3s;}
  .form-control:focus{border-color:var(--rose);box-shadow:0 0 0 3px rgba(232,160,176,0.15);background:#fff;outline:none;}
  .input-group .btn{border:1px solid #e0cfd5;border-left:none;background:#fff;border-radius:0;color:#aaa;transition:color 0.3s;}
  .input-group .btn:hover{color:var(--deep-rose);background:#fff;}
  .input-group .form-control{border-radius:0;}
  .btn-gold-full{background:var(--gold);color:#fff;border:none;width:100%;padding:1rem;font-family:'Jost',sans-serif;font-weight:500;letter-spacing:3px;text-transform:uppercase;font-size:0.82rem;transition:all 0.3s;border-radius:0;margin-top:0.5rem;}
  .btn-gold-full:hover{background:var(--deep-rose);color:#fff;}
  .divider-text{position:relative;text-align:center;margin:1.5rem 0;}
  .divider-text::before,.divider-text::after{content:'';position:absolute;top:50%;width:40%;height:1px;background:#e0cfd5;}
  .divider-text::before{left:0;}
  .divider-text::after{right:0;}
  .divider-text span{font-size:0.78rem;color:#aaa;letter-spacing:1px;text-transform:uppercase;}
  .social-login-btn{width:100%;border:1px solid #e0cfd5;background:#fff;padding:0.75rem;font-size:0.85rem;font-family:'Jost',sans-serif;color:var(--text);transition:all 0.3s;border-radius:0;display:flex;align-items:center;justify-content:center;gap:0.6rem;text-decoration:none;}
  .social-login-btn:hover{border-color:var(--rose);color:var(--deep-rose);}
  .login-footer{margin-top:2rem;text-align:center;font-size:0.82rem;color:#7a5a65;}
  .login-footer a{color:var(--deep-rose);text-decoration:none;font-weight:500;}
  .login-footer a:hover{color:var(--gold);}
  .remember-row{display:flex;justify-content:space-between;align-items:center;margin-bottom:1rem;}
  .form-check-label{font-size:0.82rem;color:#7a5a65;}
  .forgot-link{font-size:0.82rem;color:var(--deep-rose);text-decoration:none;}
  .forgot-link:hover{color:var(--gold);}
  .error-box{background:#fff0f5;border-left:3px solid var(--deep-rose);padding:0.8rem;font-size:0.85rem;color:var(--deep-rose);margin-bottom:1rem;}
  @media (max-width: 768px) {
    .left-panel{display:none;}
    .right-panel{width:100%;padding:2rem 1.5rem;}
    .login-wrapper{display:block;}
  }
</style>
</head>
<body>

<div class="login-wrapper">
  <!-- LEFT VISUAL PANEL -->
  <div class="left-panel">
    <div class="left-content">
      <span class="feature-tag">✦ Members Area</span>
      <div class="left-brand">✦ Glow <span>Beauty</span></div>
      <p>Sign in to your account to view appointment history, manage bookings and access exclusive member offers.</p>
    </div>
  </div>

  <!-- RIGHT LOGIN PANEL -->
  <div class="right-panel">
    <div class="login-box">
      <div class="brand">✦ Glow <span>Beauty</span></div>
      <h2>Welcome <em>Back</em></h2>
      <p class="sub">Sign in to your account</p>
      <div class="divider-gold"></div>

      <?php if ($errors): ?>
      <div class="error-box" id="loginError">
        <i class="bi bi-exclamation-circle me-2"></i>
        <?= e($errors[0]) ?>
      </div>
      <?php endif; ?>

      <form method="POST" action="login.php" novalidate>
        <input type="hidden" name="csrf_token" value="<?= e($csrf) ?>">

        <div class="mb-3">
          <label class="form-label">Username or Email</label>
          <input type="text" class="form-control" name="username"
                 placeholder="Enter your username or email"
                 id="loginUser" value="<?= e($old_user) ?>" autocomplete="username">
        </div>

        <div class="mb-3">
          <label class="form-label">Password</label>
          <div class="input-group">
            <input type="password" class="form-control" name="password"
                   placeholder="Enter your password" id="loginPass" autocomplete="current-password">
            <button class="btn" type="button" onclick="togglePass()">
              <i class="bi bi-eye" id="eyeIcon"></i>
            </button>
          </div>
        </div>

        <div class="remember-row">
          <div class="form-check">
            <input class="form-check-input" type="checkbox" name="remember" id="remember" style="border-radius:0;">
            <label class="form-check-label" for="remember">Remember me</label>
          </div>
          <a href="#" class="forgot-link">Forgot password?</a>
        </div>

        <button type="submit" class="btn-gold-full">
          <i class="bi bi-box-arrow-in-right me-2"></i>Sign In
        </button>
      </form>

      <div class="divider-text my-4"><span>or continue with</span></div>

      <div class="row g-2 mb-3">
        <div class="col-6">
          <a href="#" class="social-login-btn">
            <i class="bi bi-google" style="color:#ea4335;"></i> Google
          </a>
        </div>
        <div class="col-6">
          <a href="#" class="social-login-btn">
            <i class="bi bi-facebook" style="color:#1877f2;"></i> Facebook
          </a>
        </div>
      </div>

      <div class="login-footer">
        <p>Don't have an account? <a href="appointment.php">Register here</a></p>
        <p class="mt-1"><a href="index.php">← Back to Home</a></p>
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
  // Toggle password visibility (original JS kept)
  function togglePass() {
    const p = document.getElementById('loginPass');
    const i = document.getElementById('eyeIcon');
    if (p.type === 'password') { p.type = 'text'; i.className = 'bi bi-eye-slash'; }
    else { p.type = 'password'; i.className = 'bi bi-eye'; }
  }
  // Original doLogin kept for JS-only fallback
  function doLogin() {
    const u = document.getElementById('loginUser').value;
    const p = document.getElementById('loginPass').value;
    if (!u || !p) { document.getElementById('loginError').style.display = 'block'; return; }
  }
</script>
</body>
</html>
