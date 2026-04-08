<?php
$pageTitle = 'Login';
require_once 'includes/functions.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        if ($_POST['action'] === 'login') {
            $email = $_POST['email'] ?? '';
            $password = $_POST['password'] ?? '';
            // Demo login
            if ($email && $password) {
                $_SESSION['user_id'] = 1;
                $_SESSION['user_name'] = 'Priya Sharma';
                $_SESSION['user_email'] = $email;
                $redirect = $_GET['redirect'] ?? 'dashboard.php';
                header('Location: ' . $redirect);
                exit();
            } else {
                $error = 'Please enter email and password';
            }
        } elseif ($_POST['action'] === 'register') {
            $name = $_POST['reg_name'] ?? '';
            $email = $_POST['reg_email'] ?? '';
            if ($name && $email) {
                $_SESSION['user_id'] = 1;
                $_SESSION['user_name'] = $name;
                $_SESSION['user_email'] = $email;
                $success = 'Account created! Welcome to BreadBliss 🎉';
                header('Location: dashboard.php');
                exit();
            }
        }
    }
}
?>
<?php include 'includes/header.php'; ?>

<style>
.auth-page {
  min-height: 80vh;
  display: flex;
  align-items: center;
  justify-content: center;
  padding: 48px 24px;
  background: linear-gradient(135deg, var(--cream), var(--cream-dark));
}

.auth-card {
  background: white;
  border-radius: 24px;
  box-shadow: var(--shadow-lg);
  width: 100%;
  max-width: 460px;
  overflow: hidden;
}

.auth-tabs {
  display: grid;
  grid-template-columns: 1fr 1fr;
  background: var(--cream-dark);
}

.auth-tab {
  padding: 16px;
  text-align: center;
  cursor: pointer;
  font-weight: 600;
  font-size: 15px;
  transition: var(--transition);
}

.auth-tab.active { background: white; color: var(--primary); }
.auth-tab.inactive { color: var(--gray); }

.auth-form { padding: 32px; }
.auth-form-panel { display: none; }
.auth-form-panel.active { display: block; }

.auth-logo {
  text-align: center;
  margin-bottom: 28px;
}

.divider {
  display: flex;
  align-items: center;
  gap: 12px;
  margin: 20px 0;
  color: var(--gray);
  font-size: 13px;
}

.divider::before, .divider::after {
  content: '';
  flex: 1;
  height: 1px;
  background: var(--border);
}

.social-login { display: flex; gap: 12px; margin-bottom: 24px; }
.social-login-btn {
  flex: 1;
  padding: 11px;
  border: 2px solid var(--border);
  border-radius: 10px;
  background: none;
  font-family: 'DM Sans', sans-serif;
  font-size: 14px;
  font-weight: 600;
  cursor: pointer;
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 8px;
  transition: var(--transition);
}

.social-login-btn:hover { border-color: var(--primary); background: rgba(200,96,10,0.04); }
</style>

<div class="auth-page">
  <div class="auth-card">
    <div class="auth-tabs">
      <div class="auth-tab active" id="loginTab" onclick="switchAuth('login')">Sign In</div>
      <div class="auth-tab inactive" id="registerTab" onclick="switchAuth('register')">Create Account</div>
    </div>

    <div class="auth-form">
      <!-- LOGIN -->
      <div class="auth-form-panel active" id="loginPanel">
        <div class="auth-logo">
          <div style="font-size:48px">🍞</div>
          <h2 style="font-family:'Playfair Display',serif;font-size:22px;font-weight:700;margin-top:8px">Welcome back!</h2>
          <p style="color:var(--gray);font-size:14px">Sign in to your BreadBliss account</p>
        </div>

        <?php if ($error): ?>
        <div class="alert alert-error">⚠️ <?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form method="POST">
          <input type="hidden" name="action" value="login">
          <div class="form-group">
            <label class="form-label">Email Address</label>
            <input class="form-control" name="email" type="email" required placeholder="your@email.com" autofocus>
          </div>
          <div class="form-group">
            <label class="form-label">Password</label>
            <input class="form-control" name="password" type="password" required placeholder="••••••••">
          </div>
          <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:20px">
            <label style="display:flex;align-items:center;gap:8px;font-size:14px;cursor:pointer">
              <input type="checkbox"> Remember me
            </label>
            <a href="#" style="color:var(--primary);font-size:14px">Forgot password?</a>
          </div>
          <button type="submit" class="btn btn-primary" style="width:100%;justify-content:center;font-size:16px;padding:14px">
            Sign In 🚀
          </button>
        </form>

        <div class="divider">or continue with</div>
        <div class="social-login">
          <button class="social-login-btn">🔵 Google</button>
          <button class="social-login-btn">📘 Facebook</button>
        </div>

        <p style="text-align:center;font-size:14px;color:var(--gray)">
          New to BreadBliss?
          <a href="#" onclick="switchAuth('register')" style="color:var(--primary);font-weight:600">Create an account</a>
        </p>

        <div style="margin-top:16px;background:var(--cream);border-radius:8px;padding:12px;font-size:12px;color:var(--gray);text-align:center">
          🎯 Demo: Enter any email + password to login
        </div>
      </div>

      <!-- REGISTER -->
      <div class="auth-form-panel" id="registerPanel">
        <div class="auth-logo">
          <div style="font-size:48px">🎂</div>
          <h2 style="font-family:'Playfair Display',serif;font-size:22px;font-weight:700;margin-top:8px">Join BreadBliss!</h2>
          <p style="color:var(--gray);font-size:14px">Create your account and get 20% off first order</p>
        </div>

        <form method="POST">
          <input type="hidden" name="action" value="register">
          <div class="form-group">
            <label class="form-label">Full Name</label>
            <input class="form-control" name="reg_name" required placeholder="Your full name">
          </div>
          <div class="form-group">
            <label class="form-label">Email Address</label>
            <input class="form-control" name="reg_email" type="email" required placeholder="your@email.com">
          </div>
          <div class="form-group">
            <label class="form-label">Phone Number</label>
            <input class="form-control" name="reg_phone" type="tel" placeholder="+91 98765 43210">
          </div>
          <div class="form-group">
            <label class="form-label">Password</label>
            <input class="form-control" name="reg_password" type="password" required placeholder="Create a strong password">
          </div>
          <div style="margin-bottom:20px">
            <label style="display:flex;align-items:flex-start;gap:8px;font-size:13px;color:var(--gray);cursor:pointer">
              <input type="checkbox" required style="margin-top:2px">
              I agree to the <a href="#" style="color:var(--primary)">Terms of Service</a> and <a href="#" style="color:var(--primary)">Privacy Policy</a>
            </label>
          </div>
          <button type="submit" class="btn btn-primary" style="width:100%;justify-content:center;font-size:16px;padding:14px">
            Create Account 🎉
          </button>
        </form>

        <p style="text-align:center;font-size:14px;color:var(--gray);margin-top:16px">
          Already have an account?
          <a href="#" onclick="switchAuth('login')" style="color:var(--primary);font-weight:600">Sign in</a>
        </p>
      </div>
    </div>
  </div>
</div>

<script>
function switchAuth(tab) {
  document.getElementById('loginPanel').classList.toggle('active', tab === 'login');
  document.getElementById('registerPanel').classList.toggle('active', tab === 'register');
  document.getElementById('loginTab').classList.toggle('active', tab === 'login');
  document.getElementById('loginTab').classList.toggle('inactive', tab !== 'login');
  document.getElementById('registerTab').classList.toggle('active', tab === 'register');
  document.getElementById('registerTab').classList.toggle('inactive', tab !== 'register');
}
</script>

<?php include 'includes/footer.php'; ?>
