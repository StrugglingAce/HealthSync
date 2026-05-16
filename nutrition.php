<?php
require_once __DIR__ . '/includes/auth.php';
requireLogin();
require_once __DIR__ . '/includes/db.php';

$user  = currentUser();
$today = date('Y-m-d');
$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);

// ── Save meal (PRG) ───────────────────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_meal'])) {
    try {
        $stmt = $pdo->prepare("INSERT INTO meals (user_id, meal_date, meal_type, name, calories, protein_g, carbs_g, fat_g, notes) VALUES (?,?,?,?,?,?,?,?,?)");
        $stmt->execute([
            $user['id'],
            $_POST['meal_date']  ?? $today,
            $_POST['meal_type']  ?? 'other',
            trim($_POST['meal_name']  ?? ''),
            intval($_POST['calories'] ?? 0),
            floatval($_POST['protein_g'] ?? 0),
            floatval($_POST['carbs_g']   ?? 0),
            floatval($_POST['fat_g']     ?? 0),
            trim($_POST['meal_notes']    ?? ''),
        ]);
        $_SESSION['flash'] = ['type' => 'success', 'msg' => 'Meal logged!'];
    } catch (PDOException $e) {
        $_SESSION['flash'] = ['type' => 'error', 'msg' => 'Could not save meal: ' . $e->getMessage()];
    }
    header('Location: ' . appUrl('nutrition.php'));
    exit;
}

// ── Fasting start/stop (PRG) ──────────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['fast_action'])) {
    try {
        if ($_POST['fast_action'] === 'start') {
            $duration = intval($_POST['fast_duration'] ?? 16);
            $stmt = $pdo->prepare("INSERT INTO fasting_sessions (user_id, start_time, target_hours, status) VALUES (?, NOW(), ?, 'active')");
            $stmt->execute([$user['id'], $duration]);
            $_SESSION['flash'] = ['type' => 'success', 'msg' => 'Fast started! 💪'];
        } elseif ($_POST['fast_action'] === 'stop') {
            $stmt = $pdo->prepare("UPDATE fasting_sessions SET end_time = NOW(), status = 'completed' WHERE user_id = ? AND status = 'active'");
            $stmt->execute([$user['id']]);
            $_SESSION['flash'] = ['type' => 'success', 'msg' => 'Fast completed and saved!'];
        }
    } catch (PDOException $e) {
        $_SESSION['flash'] = ['type' => 'error', 'msg' => 'Error: ' . $e->getMessage()];
    }
    header('Location: ' . appUrl('nutrition.php'));
    exit;
}

// ── Load today's meals ────────────────────────────────────────────────────────
$meals  = [];
$totals = ['cal' => 0, 'prot' => 0, 'carbs' => 0, 'fat' => 0];
try {
    $stmt2 = $pdo->prepare("SELECT id, meal_type, name, calories, protein_g, carbs_g, fat_g, notes FROM meals WHERE user_id = ? AND meal_date = ? ORDER BY created_at ASC");
    $stmt2->execute([$user['id'], $today]);
    $meals = $stmt2->fetchAll();
    foreach ($meals as $m) {
        $totals['cal']   += intval($m['calories']  ?? 0);
        $totals['prot']  += floatval($m['protein_g'] ?? 0);
        $totals['carbs'] += floatval($m['carbs_g']   ?? 0);
        $totals['fat']   += floatval($m['fat_g']     ?? 0);
    }
} catch (PDOException $e) {}

// ── Active fast & history ─────────────────────────────────────────────────────
$activeFast  = null;
$recentFasts = [];
try {
    $stmt3 = $pdo->prepare("SELECT id, start_time, end_time, target_hours, status FROM fasting_sessions WHERE user_id = ? AND status = 'active' ORDER BY start_time DESC LIMIT 1");
    $stmt3->execute([$user['id']]);
    $activeFast = $stmt3->fetch() ?: null;

    $stmt4 = $pdo->prepare("SELECT id, start_time, end_time, target_hours, status FROM fasting_sessions WHERE user_id = ? ORDER BY start_time DESC LIMIT 5");
    $stmt4->execute([$user['id']]);
    $recentFasts = $stmt4->fetchAll();
} catch (PDOException $e) {}

$showMealForm = isset($_GET['meal']);
$page_title   = 'Nutrition';
include __DIR__ . '/includes/head.php';
?>
<div style="display:flex;min-height:100vh;">
  <?php include __DIR__ . '/includes/sidebar.php'; ?>
  <main class="hs-main" style="flex:1;">

    <div class="hs-page-header">
      <div><h1 class="hs-page-title">Nutrition</h1><p class="hs-page-subtitle">Track meals, macros and fasting windows</p></div>
      <a href="<?= BASE_URL ?>/nutrition.php?meal=1" class="hs-btn hs-btn-primary"><i class="bi bi-plus-lg"></i> Log Meal</a>
    </div>

    <?php if ($flash): ?>
      <div style="background:<?= $flash['type']==='success'?'var(--accent-dim)':'var(--rose-dim)' ?>;border:1px solid <?= $flash['type']==='success'?'rgba(0,212,170,.2)':'rgba(244,63,94,.2)' ?>;border-radius:var(--radius-sm);padding:12px 16px;color:<?= $flash['type']==='success'?'var(--accent)':'var(--rose)' ?>;margin-bottom:20px;">
        <?= $flash['type']==='success'?'✅':'⚠️' ?> <?= htmlspecialchars($flash['msg']) ?>
      </div>
    <?php endif; ?>

    <!-- Log Meal Form -->
    <?php if ($showMealForm): ?>
    <div class="hs-card mb-4">
      <div class="d-flex align-items-center justify-content-between mb-3">
        <div class="hs-card-title mb-0">🥗 Log a Meal</div>
        <a href="<?= BASE_URL ?>/nutrition.php" class="hs-btn hs-btn-ghost hs-btn-sm">✕ Cancel</a>
      </div>
      <form method="POST" action="<?= BASE_URL ?>/nutrition.php">
        <input type="hidden" name="save_meal" value="1">
        <div class="row g-3">
          <div class="col-md-6">
            <label class="hs-label">Food / Meal Name</label>
            <input class="hs-input" type="text" name="meal_name" placeholder="e.g. Grilled Chicken Salad" required>
          </div>
          <div class="col-md-3">
            <label class="hs-label">Meal Type</label>
            <select class="hs-select" name="meal_type">
              <option value="breakfast">🌅 Breakfast</option>
              <option value="lunch">☀️ Lunch</option>
              <option value="dinner">🌙 Dinner</option>
              <option value="snack">🍎 Snack</option>
              <option value="other">🍽️ Other</option>
            </select>
          </div>
          <div class="col-md-3">
            <label class="hs-label">Date</label>
            <input class="hs-input" type="date" name="meal_date" value="<?= $today ?>">
          </div>
          <div class="col-md-3">
            <label class="hs-label">Calories (kcal)</label>
            <input class="hs-input" type="number" name="calories" min="0" placeholder="0">
          </div>
          <div class="col-md-3">
            <label class="hs-label">Protein (g)</label>
            <input class="hs-input" type="number" name="protein_g" min="0" step="0.5" placeholder="0">
          </div>
          <div class="col-md-3">
            <label class="hs-label">Carbs (g)</label>
            <input class="hs-input" type="number" name="carbs_g" min="0" step="0.5" placeholder="0">
          </div>
          <div class="col-md-3">
            <label class="hs-label">Fat (g)</label>
            <input class="hs-input" type="number" name="fat_g" min="0" step="0.5" placeholder="0">
          </div>
          <div class="col-12">
            <label class="hs-label">Notes (optional)</label>
            <input class="hs-input" type="text" name="meal_notes" placeholder="e.g. from meal prep Sunday">
          </div>
        </div>
        <div class="d-flex gap-2 mt-4">
          <button type="submit" class="hs-btn hs-btn-primary">💾 Log Meal</button>
          <a href="<?= BASE_URL ?>/nutrition.php" class="hs-btn hs-btn-ghost">Cancel</a>
        </div>
      </form>
    </div>
    <?php endif; ?>

    <div class="row g-3 mb-4">

      <!-- Macros -->
      <div class="col-lg-7">
        <div class="hs-card">
          <div class="d-flex justify-content-between align-items-center mb-3">
            <div class="hs-card-title mb-0">Today's Macros</div>
            <span style="font-family:var(--font-head);font-size:22px;font-weight:700;color:var(--orange);">
              <?= number_format($totals['cal']) ?> <span style="font-size:13px;color:var(--text-muted);">/ 2,200 kcal</span>
            </span>
          </div>
          <?php
          $total_macros = ($totals['prot'] + $totals['carbs'] + $totals['fat']) ?: 1;
          $pPct = round($totals['prot']  / $total_macros * 100);
          $cPct = round($totals['carbs'] / $total_macros * 100);
          $fPct = max(0, 100 - $pPct - $cPct);
          ?>
          <div class="hs-macro-bar">
            <div style="flex:<?= $pPct ?>;background:var(--blue);"></div>
            <div style="flex:<?= $cPct ?>;background:var(--orange);"></div>
            <div style="flex:<?= $fPct ?>;background:var(--rose);"></div>
          </div>
          <div class="hs-macro-legend mt-2">
            <div class="hs-macro-legend-item"><div class="hs-macro-dot" style="background:var(--blue)"></div>Protein <?= number_format($totals['prot'],1) ?>g</div>
            <div class="hs-macro-legend-item"><div class="hs-macro-dot" style="background:var(--orange)"></div>Carbs <?= number_format($totals['carbs'],1) ?>g</div>
            <div class="hs-macro-legend-item"><div class="hs-macro-dot" style="background:var(--rose)"></div>Fat <?= number_format($totals['fat'],1) ?>g</div>
          </div>
          <div class="row g-3 mt-2">
            <?php foreach ([['Protein',$totals['prot'],150,'var(--blue)'],['Carbs',$totals['carbs'],250,'var(--orange)'],['Fat',$totals['fat'],70,'var(--rose)']] as [$label,$val,$goal,$color]):
              $pct = $goal > 0 ? min(100, round($val/$goal*100)) : 0; ?>
            <div class="col-4">
              <div style="font-size:12px;color:var(--text-secondary);margin-bottom:4px;"><?= $label ?></div>
              <div style="font-family:var(--font-head);font-size:18px;font-weight:700;color:<?= $color ?>;"><?= number_format($val,1) ?>g</div>
              <div class="hs-prog-bar"><div class="hs-prog-fill" data-pct="<?= $pct ?>" style="background:<?= $color ?>;"></div></div>
              <div style="font-size:10px;color:var(--text-muted);">Goal: <?= $goal ?>g</div>
            </div>
            <?php endforeach; ?>
          </div>
        </div>
      </div>

      <!-- Fasting Timer -->
      <div class="col-lg-5">
        <div class="hs-card">
          <div class="hs-card-title">⏱️ Fasting Timer</div>
          <div class="hs-fast-timer">
            <div class="hs-fast-ring">
              <svg width="160" height="160" viewBox="0 0 160 160">
                <circle cx="80" cy="80" r="68" fill="none" stroke="var(--border)" stroke-width="8"/>
                <circle cx="80" cy="80" r="68" fill="none"
                        stroke="<?= $activeFast ? 'var(--accent)' : 'var(--border-light)' ?>"
                        stroke-width="8" stroke-linecap="round"
                        stroke-dasharray="<?= round(2*M_PI*68, 2) ?>"
                        stroke-dashoffset="<?= round(2*M_PI*68, 2) ?>"
                        id="fastRingFill"/>
              </svg>
              <div class="hs-fast-ring-center">
                <div class="hs-fast-time" id="fastTimerDisplay"><?= $activeFast ? '00:00:00' : '--:--:--' ?></div>
                <div class="hs-fast-label"><?= $activeFast ? htmlspecialchars('/ ' . ($activeFast['target_hours'] ?? 16) . 'h window') : 'Not fasting' ?></div>
              </div>
            </div>

            <?php if ($activeFast): ?>
              <p style="font-size:13px;color:var(--text-secondary);margin-bottom:16px;">
                Started: <?= date('g:i A', strtotime($activeFast['start_time'])) ?>
              </p>
              <form method="POST" action="<?= BASE_URL ?>/nutrition.php">
                <input type="hidden" name="fast_action" value="stop">
                <button type="submit" class="hs-btn hs-btn-ghost" style="color:var(--rose);">⏹ End Fast</button>
              </form>
            <?php else: ?>
              <form method="POST" action="<?= BASE_URL ?>/nutrition.php" style="display:flex;gap:8px;align-items:center;justify-content:center;flex-wrap:wrap;">
                <input type="hidden" name="fast_action" value="start">
                <select class="hs-select" name="fast_duration" style="width:auto;">
                  <option value="12">12h Fast</option>
                  <option value="14">14h Fast</option>
                  <option value="16" selected>16:8 Fast</option>
                  <option value="18">18h Fast</option>
                  <option value="20">20h Fast</option>
                  <option value="24">24h Fast</option>
                </select>
                <button type="submit" class="hs-btn hs-btn-primary">▶ Start Fast</button>
              </form>
            <?php endif; ?>
          </div>

          <?php if (!empty($recentFasts)): ?>
          <div style="border-top:1px solid var(--border);margin-top:16px;padding-top:16px;">
            <div style="font-size:12px;color:var(--text-muted);margin-bottom:8px;">RECENT FASTS</div>
            <?php foreach (array_slice($recentFasts, 0, 3) as $f):
              // Safe duration calc — only when end_time is a real non-empty string
              $endTime   = !empty($f['end_time']) ? $f['end_time'] : null;
              $startTime = !empty($f['start_time']) ? $f['start_time'] : null;
              $dur = ($endTime && $startTime)
                   ? round((strtotime($endTime) - strtotime($startTime)) / 3600, 1)
                   : null;
              $isCompleted = ($f['status'] ?? '') === 'completed';
            ?>
              <div style="display:flex;justify-content:space-between;align-items:center;padding:7px 0;border-bottom:1px solid var(--border);font-size:13px;">
                <span><?= $startTime ? date('M j', strtotime($startTime)) : '—' ?></span>
                <span class="hs-badge <?= $isCompleted ? 'hs-badge-green' : 'hs-badge-orange' ?>">
                  <?= $dur !== null ? $dur . 'h' : 'Active' ?>
                </span>
              </div>
            <?php endforeach; ?>
          </div>
          <?php endif; ?>
        </div>
      </div>
    </div>

    <!-- Meals List -->
    <div class="hs-card">
      <div class="d-flex justify-content-between align-items-center mb-3">
        <div class="hs-card-title mb-0">Today's Meals</div>
        <a href="<?= BASE_URL ?>/nutrition.php?meal=1" class="hs-btn hs-btn-ghost hs-btn-sm">+ Add Meal</a>
      </div>
      <?php if (empty($meals)): ?>
        <div style="text-align:center;padding:40px;color:var(--text-muted);">
          <div style="font-size:36px;margin-bottom:8px;">🥗</div>
          No meals logged yet. <a href="<?= BASE_URL ?>/nutrition.php?meal=1" style="color:var(--accent);">Log your first →</a>
        </div>
      <?php else: ?>
        <?php $mealIcons = ['breakfast'=>'🌅','lunch'=>'☀️','dinner'=>'🌙','snack'=>'🍎','other'=>'🍽️'];
        foreach ($meals as $m): ?>
        <div class="hs-exercise-row">
          <div class="hs-exercise-icon" style="background:var(--purple-dim);font-size:18px;"><?= $mealIcons[$m['meal_type'] ?? 'other'] ?? '🍽️' ?></div>
          <div class="hs-exercise-info">
            <div class="hs-exercise-name"><?= htmlspecialchars($m['name'] ?? 'Unnamed Meal') ?></div>
            <div class="hs-exercise-sets"><?= ucfirst($m['meal_type'] ?? 'other') ?> &nbsp;·&nbsp; P: <?= number_format(floatval($m['protein_g'] ?? 0), 1) ?>g &nbsp;C: <?= number_format(floatval($m['carbs_g'] ?? 0), 1) ?>g &nbsp;F: <?= number_format(floatval($m['fat_g'] ?? 0), 1) ?>g</div>
          </div>
          <span class="hs-badge hs-badge-orange"><?= number_format(intval($m['calories'] ?? 0)) ?> kcal</span>
        </div>
        <?php endforeach; ?>
      <?php endif; ?>
    </div>

  </main>
</div>

<?php if ($activeFast && !empty($activeFast['start_time'])): ?>
<script>
document.addEventListener('DOMContentLoaded', () => {
  const start   = <?= strtotime($activeFast['start_time']) * 1000 ?>;
  const totalMs = <?= intval($activeFast['target_hours'] ?? 16) ?> * 3600000;
  const display = document.getElementById('fastTimerDisplay');
  const ring    = document.getElementById('fastRingFill');
  const CIRC    = 2 * Math.PI * 68;
  ring.style.strokeDasharray = CIRC;
  function tick() {
    const elapsed = Date.now() - start;
    const remain  = Math.max(0, totalMs - elapsed);
    const pct     = Math.min(1, elapsed / totalMs);
    const h = Math.floor(remain / 3600000);
    const m = Math.floor((remain % 3600000) / 60000);
    const s = Math.floor((remain % 60000) / 1000);
    display.textContent = `${String(h).padStart(2,'0')}:${String(m).padStart(2,'0')}:${String(s).padStart(2,'0')}`;
    ring.style.strokeDashoffset = CIRC - pct * CIRC;
    if (remain <= 0) { display.textContent = 'Complete! 🎉'; clearInterval(t); }
  }
  tick();
  const t = setInterval(tick, 1000);
});
</script>
<?php endif; ?>

<?php include __DIR__ . '/includes/foot.php'; ?>