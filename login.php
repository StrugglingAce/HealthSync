<?php
require_once 'includes/auth.php';
redirectIfLoggedIn();

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_once 'includes/db.php';

    $email    = trim($_POST['email']    ?? '');
    $password = trim($_POST['password'] ?? '');

    if ($email && $password) {
        $stmt = $pdo->prepare("SELECT id, name, email, password_hash FROM users WHERE email = ? LIMIT 1");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password_hash'])) {
            loginUser($user);
            header('Location: dashboard.php');
            exit;
        }
    }
    $error = 'Invalid email or password.';
}

$page_title = 'Log In';
include 'includes/head.php';
?>

<div class="hs-auth-page">
  <div class="hs-auth-card">

    <!-- Logo -->
    <div class="text-center mb-4">
      <div style="width:44px;height:44px;background:var(--accent);border-radius:12px;display:flex;align-items:center;justify-content:center;font-size:22px;margin:0 auto 12px;">💚</div>
      <h1 style="font-family:var(--font-head);font-size:22px;font-weight:700;">Welcome back</h1>
      <p class="text-secondary" style="font-size:14px;">Log in to your Health Sync account</p>
    </div>

    <?php if ($error): ?>
      <div style="background:var(--rose-dim);border:1px solid rgba(244,63,94,0.2);border-radius:var(--radius-sm);padding:10px 14px;font-size:13.5px;color:var(--rose);margin-bottom:16px;">
        ⚠️ <?= htmlspecialchars($error) ?>
      </div>
    <?php endif; ?>

    <form method="POST" action="login.php">
      <div class="hs-form-group">
        <label class="hs-label" for="email">Email address</label>
        <input class="hs-input" type="email" id="email" name="email"
               placeholder="you@example.com" required
               value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
      </div>

      <div class="hs-form-group">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:6px;">
          <label class="hs-label" for="password" style="margin-bottom:0">Password</label>
          <a href="forgot.php" style="font-size:12px;color:var(--accent);">Forgot password?</a>
        </div>
        <input class="hs-input" type="password" id="password" name="password"
               placeholder="••••••••" required>
      </div>

      <button type="submit" class="hs-btn hs-btn-primary w-100" style="justify-content:center;padding:11px;">
        Log In →
      </button>
    </form>

    <div class="text-center mt-3" style="font-size:13.5px;color:var(--text-secondary);">
      Don't have an account?
      <a href="register.php" style="color:var(--accent);font-weight:500;">Sign up free</a>
    </div>

  </div>
</div>

<?php include 'includes/foot.php'; ?>