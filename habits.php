<?php
require_once __DIR__ . '/includes/auth.php';
requireLogin();
require_once __DIR__ . '/includes/db.php';

$user  = currentUser();
$today = date('Y-m-d');
$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);

// ── All POSTs redirect after handling (PRG) ───────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (isset($_POST['save_habit'])) {
        try {
            $name = trim($_POST['habit_name'] ?? '');
            if ($name) {
                $stmt = $pdo->prepare("INSERT INTO habits (user_id, name, icon, color, frequency, created_at) VALUES (?,?,?,?,?,NOW())");
                $stmt->execute([$user['id'], $name, trim($_POST['habit_icon'] ?? '⭐') ?: '⭐', $_POST['habit_color'] ?? 'accent', $_POST['habit_frequency'] ?? 'daily']);
                $_SESSION['flash'] = ['type' => 'success', 'msg' => 'Habit created!'];
            }
        } catch (PDOException $e) {
            $_SESSION['flash'] = ['type' => 'error', 'msg' => 'Could not create habit: ' . $e->getMessage()];
        }

    } elseif (isset($_POST['toggle_habit'])) {
        try {
            $habit_id = intval($_POST['habit_id'] ?? 0);
            $date     = $_POST['toggle_date'] ?? $today;
            // Verify ownership
            $check = $pdo->prepare("SELECT id FROM habits WHERE id = ? AND user_id = ?");
            $check->execute([$habit_id, $user['id']]);
            if ($check->fetch()) {
                $exists = $pdo->prepare("SELECT id FROM habit_completions WHERE habit_id = ? AND completed_date = ?");
                $exists->execute([$habit_id, $date]);
                if ($exists->fetch()) {
                    $pdo->prepare("DELETE FROM habit_completions WHERE habit_id = ? AND completed_date = ?")->execute([$habit_id, $date]);
                } else {
                    $pdo->prepare("INSERT INTO habit_completions (habit_id, completed_date) VALUES (?,?)")->execute([$habit_id, $date]);
                }
            }
        } catch (PDOException $e) {
            $_SESSION['flash'] = ['type' => 'error', 'msg' => 'Could not update habit.'];
        }

    } elseif (isset($_POST['delete_habit'])) {
        try {
            $pdo->prepare("DELETE FROM habits WHERE id = ? AND user_id = ?")->execute([intval($_POST['habit_id'] ?? 0), $user['id']]);
            $_SESSION['flash'] = ['type' => 'success', 'msg' => 'Habit deleted.'];
        } catch (PDOException $e) {
            $_SESSION['flash'] = ['type' => 'error', 'msg' => 'Could not delete habit.'];
        }
    }

    header('Location: ' . appUrl('habits.php'));
    exit;
}

// ── Load habits ───────────────────────────────────────────────────────────────
$habits  = [];
$dbError = '';
try {
    $stmt2 = $pdo->prepare("SELECT id, name, icon, color, frequency FROM habits WHERE user_id = ? AND is_archived = 0 ORDER BY created_at ASC");
    $stmt2->execute([$user['id']]);
    $habits = $stmt2->fetchAll();
} catch (PDOException $e) { $dbError = $e->getMessage(); }

// Last 7 days
$dates = [];
for ($i = 6; $i >= 0; $i--) $dates[] = date('Y-m-d', strtotime("-{$i} days"));

// Completions
$completions = [];
if (!empty($habits)) {
    try {
        $ids  = array_column($habits, 'id');
        $phs  = implode(',', array_fill(0, count($ids), '?'));
        $args = array_merge($ids, [$dates[0], $today]);
        $stmtC = $pdo->prepare("SELECT habit_id, completed_date FROM habit_completions WHERE habit_id IN ($phs) AND completed_date BETWEEN ? AND ?");
        $stmtC->execute($args);
        foreach ($stmtC->fetchAll() as $c) $completions[$c['habit_id']][$c['completed_date']] = true;
    } catch (PDOException $e) {}
}

// Streaks
$streaks = [];
foreach ($habits as $h) {
    $streak = 0;
    for ($i = 0; $i < 30; $i++) {
        $d = date('Y-m-d', strtotime("-{$i} days"));
        if (!empty($completions[$h['id']][$d])) $streak++;
        else break;
    }
    $streaks[$h['id']] = $streak;
}

$showForm = isset($_GET['new']);
$colorMap = ['accent'=>'var(--accent)','blue'=>'var(--blue)','purple'=>'var(--purple)','orange'=>'var(--orange)','rose'=>'var(--rose)','sky'=>'var(--sky)'];
$dimMap   = ['accent'=>'var(--accent-dim)','blue'=>'var(--blue-dim)','purple'=>'var(--purple-dim)','orange'=>'var(--orange-dim)','rose'=>'var(--rose-dim)','sky'=>'var(--sky-dim)'];

$page_title = 'Habits';
include __DIR__ . '/includes/head.php';
?>
<div style="display:flex;min-height:100vh;">
  <?php include __DIR__ . '/includes/sidebar.php'; ?>
  <main class="hs-main" style="flex:1;">

    <div class="hs-page-header">
      <div><h1 class="hs-page-title">Habit Tracker</h1><p class="hs-page-subtitle">Build consistency, one day at a time</p></div>
      <a href="<?= BASE_URL ?>/habits.php?new=1" class="hs-btn hs-btn-primary"><i class="bi bi-plus-lg"></i> New Habit</a>
    </div>

    <?php if ($flash): ?>
      <div style="background:<?= $flash['type']==='success'?'var(--accent-dim)':'var(--rose-dim)' ?>;border:1px solid <?= $flash['type']==='success'?'rgba(0,212,170,.2)':'rgba(244,63,94,.2)' ?>;border-radius:var(--radius-sm);padding:12px 16px;color:<?= $flash['type']==='success'?'var(--accent)':'var(--rose)' ?>;margin-bottom:20px;">
        <?= $flash['type']==='success'?'✅':'⚠️' ?> <?= htmlspecialchars($flash['msg'] ?? '') ?>
      </div>
    <?php endif; ?>
    <?php if ($dbError): ?>
      <div style="background:var(--rose-dim);border:1px solid rgba(244,63,94,.2);border-radius:var(--radius-sm);padding:12px 16px;color:var(--rose);margin-bottom:20px;">⚠️ <?= htmlspecialchars($dbError) ?></div>
    <?php endif; ?>

    <!-- New Habit Form -->
    <?php if ($showForm): ?>
    <div class="hs-card mb-4">
      <div class="d-flex align-items-center justify-content-between mb-3">
        <div class="hs-card-title mb-0">🎯 New Habit</div>
        <a href="<?= BASE_URL ?>/habits.php" class="hs-btn hs-btn-ghost hs-btn-sm">✕ Cancel</a>
      </div>
      <form method="POST" action="<?= BASE_URL ?>/habits.php">
        <input type="hidden" name="save_habit" value="1">
        <div class="row g-3">
          <div class="col-md-5">
            <label class="hs-label">Habit Name</label>
            <input class="hs-input" type="text" name="habit_name" placeholder="e.g. Drink 2L water" required>
          </div>
          <div class="col-md-2">
            <label class="hs-label">Icon (emoji)</label>
            <input class="hs-input" type="text" name="habit_icon" placeholder="💧" maxlength="4" value="⭐">
          </div>
          <div class="col-md-3">
            <label class="hs-label">Frequency</label>
            <select class="hs-select" name="habit_frequency">
              <option value="daily">Daily</option>
              <option value="weekdays">Weekdays</option>
              <option value="weekly">Weekly</option>
            </select>
          </div>
          <div class="col-md-2">
            <label class="hs-label">Color</label>
            <select class="hs-select" name="habit_color">
              <option value="accent">🟢 Green</option>
              <option value="blue">🔵 Blue</option>
              <option value="purple">🟣 Purple</option>
              <option value="orange">🟠 Orange</option>
              <option value="rose">🔴 Red</option>
              <option value="sky">🩵 Sky</option>
            </select>
          </div>
        </div>
        <div class="d-flex gap-2 mt-3">
          <button type="submit" class="hs-btn hs-btn-primary">✅ Create Habit</button>
          <a href="<?= BASE_URL ?>/habits.php" class="hs-btn hs-btn-ghost">Cancel</a>
        </div>
      </form>
    </div>
    <?php endif; ?>

    <?php if (empty($habits) && !$showForm): ?>
      <div class="hs-card" style="text-align:center;padding:70px;">
        <div style="font-size:52px;margin-bottom:12px;">🎯</div>
        <div style="font-family:var(--font-head);font-size:20px;margin-bottom:8px;">No habits yet</div>
        <p style="color:var(--text-secondary);margin-bottom:24px;">Create habits to build streaks and track your consistency.</p>
        <a href="<?= BASE_URL ?>/habits.php?new=1" class="hs-btn hs-btn-primary">Create First Habit</a>
      </div>
    <?php else: ?>

      <?php
      $doneToday  = count(array_filter($habits, fn($h) => !empty($completions[$h['id']][$today])));
      $total      = count($habits);
      $pct        = $total > 0 ? round($doneToday / $total * 100) : 0;
      $bestStreak = $habits ? max(array_map(fn($h) => $streaks[$h['id']] ?? 0, $habits)) : 0;
      ?>
      <div class="hs-card mb-3">
        <div class="row g-3 align-items-center">
          <div class="col-auto">
            <div style="font-family:var(--font-head);font-size:36px;font-weight:800;color:var(--accent);"><?= $pct ?>%</div>
            <div style="font-size:13px;color:var(--text-secondary);">Done today</div>
          </div>
          <div class="col">
            <div class="hs-prog-bar" style="height:10px;"><div class="hs-prog-fill" data-pct="<?= $pct ?>" style="background:var(--accent);"></div></div>
            <div style="font-size:12px;color:var(--text-muted);margin-top:6px;"><?= $doneToday ?> of <?= $total ?> completed today</div>
          </div>
          <div class="col-auto text-center">
            <div style="font-family:var(--font-head);font-size:28px;font-weight:700;color:var(--orange);"><?= $bestStreak ?>🔥</div>
            <div style="font-size:12px;color:var(--text-secondary);">Best streak</div>
          </div>
        </div>
      </div>

      <div class="hs-card">
        <!-- Day headers -->
        <div style="display:flex;align-items:center;gap:10px;padding-bottom:12px;border-bottom:1px solid var(--border);margin-bottom:4px;">
          <div style="flex:1;font-size:12px;color:var(--text-muted);">HABIT</div>
          <div style="display:flex;gap:5px;">
            <?php foreach ($dates as $d): ?>
              <div style="width:34px;text-align:center;">
                <div style="font-size:10px;color:var(--text-muted);"><?= date('D', strtotime($d)) ?></div>
                <div style="font-size:11px;font-weight:<?= $d===$today?700:400 ?>;color:<?= $d===$today?'var(--accent)':'var(--text-secondary)' ?>;"><?= date('j', strtotime($d)) ?></div>
              </div>
            <?php endforeach; ?>
          </div>
          <div style="width:40px;"></div>
        </div>

        <?php foreach ($habits as $h):
          $hId      = intval($h['id'] ?? 0);
          $hName    = $h['name']  ?? 'Unnamed Habit';
          $hIcon    = $h['icon']  ?? '⭐';
          $hColor   = $h['color'] ?? 'accent';
          $color    = $colorMap[$hColor]  ?? 'var(--accent)';
          $dimColor = $dimMap[$hColor]    ?? 'var(--accent-dim)';
          $streak   = $streaks[$hId]      ?? 0;
        ?>
        <div class="hs-habit-row">
          <div style="flex:1;display:flex;align-items:center;gap:10px;min-width:0;">
            <span style="font-size:20px;"><?= htmlspecialchars($hIcon) ?></span>
            <div style="min-width:0;">
              <div style="font-size:14px;font-weight:500;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">
                <?= htmlspecialchars($hName) ?>
              </div>
              <?php if ($streak > 0): ?>
                <div style="font-size:11px;color:var(--orange);">🔥 <?= $streak ?>-day streak</div>
              <?php endif; ?>
            </div>
          </div>

          <!-- Toggle dots -->
          <div class="hs-habit-dots" style="flex-shrink:0;">
            <?php foreach ($dates as $d):
              $done = !empty($completions[$hId][$d]);
            ?>
            <form method="POST" action="<?= BASE_URL ?>/habits.php" style="display:contents;">
              <input type="hidden" name="toggle_habit" value="1">
              <input type="hidden" name="habit_id"    value="<?= $hId ?>">
              <input type="hidden" name="toggle_date" value="<?= $d ?>">
              <button type="submit"
                style="width:34px;height:34px;border-radius:8px;border:none;cursor:pointer;font-size:13px;transition:all .15s;
                       background:<?= $done ? $dimColor : 'var(--border)' ?>;
                       color:<?= $done ? $color : 'transparent' ?>;"
                title="<?= $d ?>">✓</button>
            </form>
            <?php endforeach; ?>
          </div>

          <!-- Delete -->
          <form method="POST" action="<?= BASE_URL ?>/habits.php" onsubmit="return confirm('Delete this habit and all its history?')" style="margin-left:6px;">
            <input type="hidden" name="delete_habit" value="1">
            <input type="hidden" name="habit_id"     value="<?= $hId ?>">
            <button type="submit" class="hs-btn hs-btn-ghost hs-btn-icon hs-btn-sm" style="color:var(--rose);">
              <i class="bi bi-trash"></i>
            </button>
          </form>
        </div>
        <?php endforeach; ?>

        <div class="mt-3 pt-3" style="border-top:1px solid var(--border);">
          <a href="<?= BASE_URL ?>/habits.php?new=1" class="hs-btn hs-btn-ghost hs-btn-sm">+ Add Another Habit</a>
        </div>
      </div>
    <?php endif; ?>

  </main>
</div>
<?php include __DIR__ . '/includes/foot.php'; ?>