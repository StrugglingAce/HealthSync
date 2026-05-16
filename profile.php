<?php
require_once 'includes/auth.php';
requireLogin();
require_once 'includes/db.php';

$user    = currentUser();
$success = '';
$error   = '';

// ── Update profile ────────────────────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_profile'])) {
    $name     = trim($_POST['name']       ?? '');
    $bio      = trim($_POST['bio']        ?? '');
    $dob      = $_POST['dob']             ?? null;
    $height   = floatval($_POST['height'] ?? 0);
    $gender   = $_POST['gender']          ?? null;

    if (!$name) {
        $error = 'Name is required.';
    } else {
        $stmt = $pdo->prepare("
            UPDATE users SET name=?, bio=?, date_of_birth=?, height_cm=?, gender=?, updated_at=NOW()
            WHERE id=?
        ");
        $stmt->execute([$name, $bio, $dob ?: null, $height ?: null, $gender, $user['id']]);
        $_SESSION['user_name'] = $name;
        $user['name'] = $name;
        $success = 'Profile updated!';
    }
}

// ── Update goals ──────────────────────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_goals'])) {
    $stmt = $pdo->prepare("
        INSERT INTO user_goals (user_id, goal_steps, goal_water_ml, goal_sleep_h, goal_calories, goal_weight_kg)
        VALUES (?, ?, ?, ?, ?, ?)
        ON DUPLICATE KEY UPDATE
            goal_steps = VALUES(goal_steps),
            goal_water_ml = VALUES(goal_water_ml),
            goal_sleep_h = VALUES(goal_sleep_h),
            goal_calories = VALUES(goal_calories),
            goal_weight_kg = VALUES(goal_weight_kg)
    ");
    $stmt->execute([
        $user['id'],
        intval($_POST['goal_steps']   ?? 10000),
        intval($_POST['goal_water']   ?? 2500),
        floatval($_POST['goal_sleep'] ?? 8),
        intval($_POST['goal_calories']?? 2200),
        !empty($_POST['goal_weight']) ? floatval($_POST['goal_weight']) : null,
    ]);
    $success = 'Goals saved!';
}

// ── Change password ───────────────────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['change_password'])) {
    $current = $_POST['current_password'] ?? '';
    $new     = $_POST['new_password']     ?? '';
    $confirm = $_POST['confirm_password'] ?? '';

    $stmt = $pdo->prepare("SELECT password_hash FROM users WHERE id = ?");
    $stmt->execute([$user['id']]);
    $row = $stmt->fetch();

    if (!password_verify($current, $row['password_hash'])) {
        $error = 'Current password is incorrect.';
    } elseif (strlen($new) < 8) {
        $error = 'New password must be at least 8 characters.';
    } elseif ($new !== $confirm) {
        $error = 'New passwords do not match.';
    } else {
        $hash = password_hash($new, PASSWORD_DEFAULT);
        $pdo->prepare("UPDATE users SET password_hash = ? WHERE id = ?")->execute([$hash, $user['id']]);
        $success = 'Password changed!';
    }
}

// ── Load full user data ───────────────────────────────────────────────────────
$stmt2 = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt2->execute([$user['id']]);
$fullUser = $stmt2->fetch() ?: [];

// ── Load goals ────────────────────────────────────────────────────────────────
$stmt3 = $pdo->prepare("SELECT * FROM user_goals WHERE user_id = ? LIMIT 1");
$stmt3->execute([$user['id']]);
$goals = $stmt3->fetch() ?: [];

// ── Account stats ────────────────────────────────────────────────────────────
$stmt4 = $pdo->prepare("SELECT COUNT(*) as cnt FROM daily_logs WHERE user_id = ?");
$stmt4->execute([$user['id']]);
$logCount = $stmt4->fetchColumn();

$stmt5 = $pdo->prepare("SELECT COUNT(*) as cnt FROM training_sessions WHERE user_id = ?");
$stmt5->execute([$user['id']]);
$sessionCount = $stmt5->fetchColumn();

$stmt6 = $pdo->prepare("SELECT COUNT(*) as cnt FROM habits WHERE user_id = ?");
$stmt6->execute([$user['id']]);
$habitCount = $stmt6->fetchColumn();

$page_title = 'Profile';
include 'includes/head.php';
?>

<div style="display:flex;min-height:100vh;">
  <?php include 'includes/sidebar.php'; ?>

  <main class="hs-main" style="flex:1;">

    <div class="hs-page-header">
      <div>
        <h1 class="hs-page-title">Profile</h1>
        <p class="hs-page-subtitle">Manage your account and health goals</p>
      </div>
      <a href="logout.php" class="hs-btn hs-btn-ghost hs-btn-sm" style="color:var(--rose);">
        <i class="bi bi-box-arrow-right"></i> Logout
      </a>
    </div>

    <?php if ($success): ?>
      <div style="background:var(--accent-dim);border:1px solid rgba(0,212,170,0.2);border-radius:var(--radius-sm);padding:10px 16px;font-size:13.5px;color:var(--accent);margin-bottom:20px;">
        ✅ <?= $success ?>
      </div>
    <?php endif; ?>

    <?php if ($error): ?>
      <div style="background:var(--rose-dim);border:1px solid rgba(244,63,94,0.2);border-radius:var(--radius-sm);padding:10px 16px;font-size:13.5px;color:var(--rose);margin-bottom:20px;">
        ⚠️ <?= htmlspecialchars($error) ?>
      </div>
    <?php endif; ?>

    <div class="row g-3">

      <!-- Profile Card -->
      <div class="col-lg-4">

        <div class="hs-card" style="padding:0;overflow:hidden;">
          <!-- Banner -->
          <div class="hs-profile-banner">
            <div class="hs-profile-avatar">
              <?= strtoupper(substr($fullUser['name'] ?? 'U', 0, 2)) ?>
            </div>
          </div>
          <div style="padding:50px 24px 24px;">
            <div style="font-family:var(--font-head);font-size:20px;font-weight:700;">
              <?= htmlspecialchars($fullUser['name'] ?? '') ?>
            </div>
            <div style="font-size:13.5px;color:var(--text-secondary);margin-bottom:10px;">
              <?= htmlspecialchars($fullUser['email'] ?? '') ?>
            </div>
            <?php if ($fullUser['bio'] ?? ''): ?>
              <p style="font-size:13.5px;color:var(--text-secondary);line-height:1.5;">
                <?= htmlspecialchars($fullUser['bio']) ?>
              </p>
            <?php endif; ?>

            <div style="display:flex;gap:12px;margin-top:16px;padding-top:16px;border-top:1px solid var(--border);">
              <div class="text-center" style="flex:1;">
                <div style="font-family:var(--font-head);font-size:20px;font-weight:700;color:var(--accent);"><?= $logCount ?></div>
                <div style="font-size:11px;color:var(--text-muted);">Days Logged</div>
              </div>
              <div class="text-center" style="flex:1;">
                <div style="font-family:var(--font-head);font-size:20px;font-weight:700;color:var(--orange);"><?= $sessionCount ?></div>
                <div style="font-size:11px;color:var(--text-muted);">Workouts</div>
              </div>
              <div class="text-center" style="flex:1;">
                <div style="font-family:var(--font-head);font-size:20px;font-weight:700;color:var(--purple);"><?= $habitCount ?></div>
                <div style="font-size:11px;color:var(--text-muted);">Habits</div>
              </div>
            </div>

          </div>
        </div>

        <!-- Change password -->
        <div class="hs-card mt-3">
          <div class="hs-card-title">Change Password</div>
          <form method="POST" action="profile.php">
            <input type="hidden" name="change_password" value="1">
            <div class="hs-form-group">
              <label class="hs-label">Current Password</label>
              <input class="hs-input" type="password" name="current_password" placeholder="••••••••" required>
            </div>
            <div class="hs-form-group">
              <label class="hs-label">New Password</label>
              <input class="hs-input" type="password" name="new_password" placeholder="Min 8 chars" required>
            </div>
            <div class="hs-form-group">
              <label class="hs-label">Confirm New</label>
              <input class="hs-input" type="password" name="confirm_password" placeholder="Repeat" required>
            </div>
            <button type="submit" class="hs-btn hs-btn-ghost w-100" style="justify-content:center;">
              Update Password
            </button>
          </form>
        </div>

      </div>

      <!-- Edit Profile + Goals -->
      <div class="col-lg-8">

        <!-- Edit Profile -->
        <div class="hs-card mb-3">
          <div class="hs-card-title">Personal Information</div>
          <form method="POST" action="profile.php">
            <input type="hidden" name="save_profile" value="1">
            <div class="row g-3">
              <div class="col-6">
                <label class="hs-label">Full Name</label>
                <input class="hs-input" type="text" name="name" required
                       value="<?= htmlspecialchars($fullUser['name'] ?? '') ?>">
              </div>
              <div class="col-6">
                <label class="hs-label">Date of Birth</label>
                <input class="hs-input" type="date" name="dob"
                       value="<?= htmlspecialchars($fullUser['date_of_birth'] ?? '') ?>">
              </div>
              <div class="col-6">
                <label class="hs-label">Height (cm)</label>
                <input class="hs-input" type="number" name="height" min="50" max="250" step="0.5"
                       placeholder="e.g. 175"
                       value="<?= $fullUser['height_cm'] ?? '' ?>">
              </div>
              <div class="col-6">
                <label class="hs-label">Gender</label>
                <select class="hs-select" name="gender">
                  <option value="">Prefer not to say</option>
                  <option value="male"   <?= ($fullUser['gender']??'')==='male'  ?'selected':'' ?>>Male</option>
                  <option value="female" <?= ($fullUser['gender']??'')==='female'?'selected':'' ?>>Female</option>
                  <option value="other"  <?= ($fullUser['gender']??'')==='other' ?'selected':'' ?>>Other</option>
                </select>
              </div>
              <div class="col-12">
                <label class="hs-label">Bio</label>
                <textarea class="hs-input hs-textarea" name="bio" rows="2"
                          placeholder="Tell us a bit about yourself and your goals..."
                          style="resize:vertical;"><?= htmlspecialchars($fullUser['bio'] ?? '') ?></textarea>
              </div>
            </div>
            <div class="mt-3">
              <button type="submit" class="hs-btn hs-btn-primary">Save Profile</button>
            </div>
          </form>
        </div>

        <!-- Goals -->
        <div class="hs-card">
          <div class="hs-card-title">Daily Goals</div>
          <form method="POST" action="profile.php">
            <input type="hidden" name="save_goals" value="1">
            <div class="row g-3">
              <div class="col-6">
                <label class="hs-label">🚶 Daily Steps</label>
                <input class="hs-input" type="number" name="goal_steps" min="1000" step="500"
                       value="<?= $goals['goal_steps'] ?? 10000 ?>">
              </div>
              <div class="col-6">
                <label class="hs-label">💧 Water (ml)</label>
                <input class="hs-input" type="number" name="goal_water" min="500" step="250"
                       value="<?= $goals['goal_water_ml'] ?? 2500 ?>">
              </div>
              <div class="col-6">
                <label class="hs-label">😴 Sleep (hours)</label>
                <input class="hs-input" type="number" name="goal_sleep" min="4" max="12" step="0.5"
                       value="<?= $goals['goal_sleep_h'] ?? 8 ?>">
              </div>
              <div class="col-6">
                <label class="hs-label">🔥 Calories (kcal)</label>
                <input class="hs-input" type="number" name="goal_calories" min="1000" step="50"
                       value="<?= $goals['goal_calories'] ?? 2200 ?>">
              </div>
              <div class="col-6">
                <label class="hs-label">⚖️ Target Weight (kg)</label>
                <input class="hs-input" type="number" name="goal_weight" min="30" max="300" step="0.5"
                       placeholder="Optional"
                       value="<?= $goals['goal_weight_kg'] ?? '' ?>">
              </div>
            </div>
            <div class="mt-3">
              <button type="submit" class="hs-btn hs-btn-primary">Save Goals</button>
            </div>
          </form>
        </div>

      </div>

    </div><!-- /row -->

  </main>
</div>

<?php include 'includes/foot.php'; ?>