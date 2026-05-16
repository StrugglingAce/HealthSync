<?php
ini_set("display_errors", 1);
ini_set("display_startup_errors", 1);
error_reporting(E_ALL);

require_once __DIR__ . '/includes/auth.php';
redirectIfLoggedIn();

$error   = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_once __DIR__ . '/includes/db.php';

    $name     = trim($_POST['name']     ?? '');
    $email    = trim($_POST['email']    ?? '');
    $password = trim($_POST['password'] ?? '');
    $confirm  = trim($_POST['confirm']  ?? '');

    if (!$name || !$email || !$password) {
        $error = 'Please fill in all fields.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Enter a valid email address.';
    } elseif (strlen($password) < 8) {
        $error = 'Password must be at least 8 characters.';
    } elseif ($password !== $confirm) {
        $error = 'Passwords do not match.';
    } else {
        // Check email exists
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ? LIMIT 1");
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            $error = 'This email is already registered.';
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO users (name, email, password_hash, created_at) VALUES (?, ?, ?, NOW())");
            $stmt->execute([$name, $email, $hash]);
            $userId = $pdo->lastInsertId();

            loginUser(['id' => $userId, 'name' => $name, 'email' => $email]);
            header('Location: dashboard.php');
            exit;
        }
    }
}

$page_title = 'Create Account';
include __DIR__ . '/includes/head.php';
?>

<div class="hs-auth-page">
  <div class="hs-auth-card">

    <div class="text-center mb-4">
      <div style="width:44px;height:44px;background:var(--accent);border-radius:12px;display:flex;align-items:center;justify-content:center;font-size:22px;margin:0 auto 12px;">💚</div>
      <h1 style="font-family:var(--font-head);font-size:22px;font-weight:700;">Create your account</h1>
      <p class="text-secondary" style="font-size:14px;">Start syncing your health today</p>
    </div>

    <?php if ($error): ?>
      <div style="background:var(--rose-dim);border:1px solid rgba(244,63,94,0.2);border-radius:var(--radius-sm);padding:10px 14px;font-size:13.5px;color:var(--rose);margin-bottom:16px;">
        ⚠️ <?= htmlspecialchars($error) ?>
      </div>
    <?php endif; ?>

    <form method="POST" action="register.php">
      <div class="hs-form-group">
        <label class="hs-label" for="name">Full name</label>
        <input class="hs-input" type="text" id="name" name="name"
               placeholder="Alex Johnson" required
               value="<?= htmlspecialchars($_POST['name'] ?? '') ?>">
      </div>

      <div class="hs-form-group">
        <label class="hs-label" for="email">Email address</label>
        <input class="hs-input" type="email" id="email" name="email"
               placeholder="you@example.com" required
               value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
      </div>

      <div class="row g-3">
        <div class="col-6">
          <div class="hs-form-group mb-0">
            <label class="hs-label" for="password">Password</label>
            <input class="hs-input" type="password" id="password" name="password"
                   placeholder="Min 8 chars" required>
          </div>
        </div>
        <div class="col-6">
          <div class="hs-form-group mb-0">
            <label class="hs-label" for="confirm">Confirm</label>
            <input class="hs-input" type="password" id="confirm" name="confirm"
                   placeholder="Repeat" required>
          </div>
        </div>
      </div>

      <div class="mt-3">
        <p style="font-size:12px;color:var(--text-muted);margin-bottom:12px;">
          By signing up, you agree to our Terms of Service and Privacy Policy.
        </p>
        <button type="submit" class="hs-btn hs-btn-primary w-100" style="justify-content:center;padding:11px;">
          Create Account →
        </button>
      </div>
    </form>

    <div class="text-center mt-3" style="font-size:13.5px;color:var(--text-secondary);">
      Already have an account?
      <a href="login.php" style="color:var(--accent);font-weight:500;">Log in</a>
    </div>

  </div>
</div>

<?php include __DIR__ . '/includes/foot.php'; ?>