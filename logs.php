<?php
require_once 'includes/auth.php';
requireLogin();
require_once 'includes/db.php';

$user  = currentUser();
$today = date('Y-m-d');
$date  = $_GET['date'] ?? $today;

$success = '';
$error   = '';

// ── Save log ─────────────────────────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fields = [
        'steps'       => intval($_POST['steps']       ?? 0),
        'water_ml'    => intval($_POST['water_ml']     ?? 0),
        'sleep_hours' => floatval($_POST['sleep_hours'] ?? 0),
        'calories'    => intval($_POST['calories']     ?? 0),
        'weight_kg'   => !empty($_POST['weight_kg']) ? floatval($_POST['weight_kg']) : null,
        'mood'        => $_POST['mood']       ?? null,
        'notes'       => trim($_POST['notes'] ?? ''),
        'log_date'    => $date,
        'user_id'     => $user['id'],
    ];

    // Upsert
    $stmt = $pdo->prepare("
        INSERT INTO daily_logs (user_id, log_date, steps, water_ml, sleep_hours, calories, weight_kg, mood, notes)
        VALUES (:user_id, :log_date, :steps, :water_ml, :sleep_hours, :calories, :weight_kg, :mood, :notes)
        ON DUPLICATE KEY UPDATE
            steps = VALUES(steps),
            water_ml = VALUES(water_ml),
            sleep_hours = VALUES(sleep_hours),
            calories = VALUES(calories),
            weight_kg = VALUES(weight_kg),
            mood = VALUES(mood),
            notes = VALUES(notes)
    ");
    $stmt->execute($fields);
    $success = 'Log saved!';
}

// ── Load current log ──────────────────────────────────────────────────────────
$stmt = $pdo->prepare("SELECT * FROM daily_logs WHERE user_id = ? AND log_date = ? LIMIT 1");
$stmt->execute([$user['id'], $date]);
$log = $stmt->fetch() ?: [];

// ── Load history (last 7 days) ────────────────────────────────────────────────
$stmt2 = $pdo->prepare("SELECT * FROM daily_logs WHERE user_id = ? ORDER BY log_date DESC LIMIT 7");
$stmt2->execute([$user['id']]);
$history = $stmt2->fetchAll();

$page_title = 'Daily Logs';
include 'includes/head.php';
?>

<div style="display:flex;min-height:100vh;">
  <?php include 'includes/sidebar.php'; ?>

  <main class="hs-main" style="flex:1;">

    <div class="hs-page-header">
      <div>
        <h1 class="hs-page-title">Daily Logs</h1>
        <p class="hs-page-subtitle">Log your health data for <?= date('l, M j', strtotime($date)) ?></p>
      </div>
      <!-- Date picker -->
      <div class="hs-topbar-actions">
        <input type="date" class="hs-input" style="width:auto;"
               value="<?= $date ?>"
               onchange="window.location='logs.php?date='+this.value"
               max="<?= $today ?>">
      </div>
    </div>

    <?php if ($success): ?>
      <div style="background:var(--accent-dim);border:1px solid rgba(0,212,170,0.2);border-radius:var(--radius-sm);padding:10px 16px;font-size:13.5px;color:var(--accent);margin-bottom:20px;">
        ✅ <?= $success ?>
      </div>
    <?php endif; ?>

    <div class="row g-3">

      <!-- Log Form -->
      <div class="col-lg-7">
        <div class="hs-card">
          <div class="hs-card-title">Today's Entries</div>

          <form method="POST" action="logs.php?date=<?= $date ?>">

            <div class="row g-3">

              <!-- Steps -->
              <div class="col-6">
                <div class="hs-form-group mb-0">
                  <label class="hs-label">🚶 Steps</label>
                  <input class="hs-input" type="number" name="steps" min="0" max="99999"
                         placeholder="0" value="<?= $log['steps'] ?? '' ?>">
                </div>
              </div>

              <!-- Calories -->
              <div class="col-6">
                <div class="hs-form-group mb-0">
                  <label class="hs-label">🔥 Calories (kcal)</label>
                  <input class="hs-input" type="number" name="calories" min="0"
                         placeholder="0" value="<?= $log['calories'] ?? '' ?>">
                </div>
              </div>

              <!-- Water -->
              <div class="col-12">
                <div class="hs-form-group mb-0">
                  <label class="hs-label">💧 Water Intake (ml)</label>
                  <div style="display:flex;gap:8px;align-items:center;">
                    <input class="hs-input" type="number" name="water_ml" id="waterInput"
                           min="0" placeholder="0 ml" value="<?= $log['water_ml'] ?? '' ?>"
                           style="flex:1;">
                    <button type="button" class="hs-btn hs-btn-ghost hs-btn-sm" onclick="addWater(250)">+250</button>
                    <button type="button" class="hs-btn hs-btn-ghost hs-btn-sm" onclick="addWater(500)">+500</button>
                  </div>
                  <div style="font-size:11px;color:var(--text-muted);margin-top:4px;">Goal: 2,500 ml per day</div>
                </div>
              </div>

              <!-- Sleep -->
              <div class="col-6">
                <div class="hs-form-group mb-0">
                  <label class="hs-label">😴 Sleep (hours)</label>
                  <input class="hs-input" type="number" name="sleep_hours"
                         min="0" max="24" step="0.5"
                         placeholder="0.0" value="<?= $log['sleep_hours'] ?? '' ?>">
                </div>
              </div>

              <!-- Weight -->
              <div class="col-6">
                <div class="hs-form-group mb-0">
                  <label class="hs-label">⚖️ Weight (kg)</label>
                  <input class="hs-input" type="number" name="weight_kg"
                         min="20" max="300" step="0.1"
                         placeholder="Optional" value="<?= $log['weight_kg'] ?? '' ?>">
                </div>
              </div>

              <!-- Mood -->
              <div class="col-12">
                <div class="hs-form-group mb-0">
                  <label class="hs-label">😊 Mood</label>
                  <div style="display:flex;gap:8px;flex-wrap:wrap;">
                    <?php
                    $moods = ['😄'=>'great','🙂'=>'good','😐'=>'okay','😕'=>'bad','😞'=>'terrible'];
                    foreach($moods as $emoji => $val):
                      $checked = ($log['mood'] ?? '') === $val ? 'checked' : '';
                    ?>
                    <label style="cursor:pointer;">
                      <input type="radio" name="mood" value="<?= $val ?>" <?= $checked ?> style="display:none;">
                      <span class="hs-badge <?= $checked ? 'hs-badge-green' : 'hs-badge-sky' ?>"
                            style="font-size:18px;padding:6px 10px;cursor:pointer;"
                            onclick="this.closest('label').querySelector('input').checked=true;document.querySelectorAll('.mood-badge').forEach(b=>b.style.background='');this.style.background='var(--accent-dim)';">
                        <?= $emoji ?>
                      </span>
                    </label>
                    <?php endforeach; ?>
                  </div>
                </div>
              </div>

              <!-- Notes -->
              <div class="col-12">
                <div class="hs-form-group mb-0">
                  <label class="hs-label">📝 Notes (optional)</label>
                  <textarea class="hs-input hs-textarea" name="notes" rows="3"
                            placeholder="How are you feeling? Any highlights today..."
                            style="resize:vertical;"><?= htmlspecialchars($log['notes'] ?? '') ?></textarea>
                </div>
              </div>

            </div>

            <div class="mt-4 d-flex gap-2">
              <button type="submit" class="hs-btn hs-btn-primary">
                <i class="bi bi-check-lg"></i> Save Log
              </button>
              <a href="dashboard.php" class="hs-btn hs-btn-ghost">Cancel</a>
            </div>

          </form>
        </div>
      </div>

      <!-- Recent History -->
      <div class="col-lg-5">
        <div class="hs-card">
          <div class="hs-card-title">Recent History</div>

          <?php if (empty($history)): ?>
            <div style="text-align:center;padding:30px;color:var(--text-muted);">
              No logs yet. Start today!
            </div>
          <?php else: ?>
            <div style="overflow-x:auto;">
              <table class="hs-table">
                <thead>
                  <tr>
                    <th>Date</th>
                    <th>Steps</th>
                    <th>Water</th>
                    <th>Sleep</th>
                  </tr>
                </thead>
                <tbody>
                  <?php foreach($history as $h): ?>
                  <tr style="cursor:pointer;" onclick="window.location='logs.php?date=<?= $h['log_date'] ?>'">
                    <td>
                      <div style="font-weight:500;"><?= date('M j', strtotime($h['log_date'])) ?></div>
                      <div style="font-size:11px;color:var(--text-muted);"><?= date('D', strtotime($h['log_date'])) ?></div>
                    </td>
                    <td>
                      <span class="text-accent fw-head"><?= number_format($h['steps']) ?></span>
                    </td>
                    <td><?= round($h['water_ml']/1000,1) ?>L</td>
                    <td><?= $h['sleep_hours'] ?>h</td>
                  </tr>
                  <?php endforeach; ?>
                </tbody>
              </table>
            </div>
          <?php endif; ?>
        </div>

        <!-- Quick Stats Card -->
        <div class="hs-card mt-3">
          <div class="hs-card-title">This Week Average</div>
          <?php
          $stmt3 = $pdo->prepare("
              SELECT AVG(steps) as avg_steps, AVG(water_ml) as avg_water,
                     AVG(sleep_hours) as avg_sleep, AVG(calories) as avg_cal
              FROM daily_logs
              WHERE user_id = ? AND log_date >= DATE_SUB(CURDATE(), INTERVAL 7 DAY)
          ");
          $stmt3->execute([$user['id']]);
          $avg = $stmt3->fetch();
          ?>
          <div class="row g-2 text-center">
            <div class="col-6">
              <div style="background:var(--bg-base);border-radius:var(--radius-sm);padding:12px;">
                <div class="fw-head" style="font-size:20px;font-weight:700;color:var(--accent);"><?= number_format($avg['avg_steps'] ?? 0) ?></div>
                <div style="font-size:11px;color:var(--text-muted);">Avg Steps</div>
              </div>
            </div>
            <div class="col-6">
              <div style="background:var(--bg-base);border-radius:var(--radius-sm);padding:12px;">
                <div class="fw-head" style="font-size:20px;font-weight:700;color:var(--sky);"><?= round(($avg['avg_water'] ?? 0)/1000,1) ?>L</div>
                <div style="font-size:11px;color:var(--text-muted);">Avg Water</div>
              </div>
            </div>
            <div class="col-6">
              <div style="background:var(--bg-base);border-radius:var(--radius-sm);padding:12px;">
                <div class="fw-head" style="font-size:20px;font-weight:700;color:var(--purple);"><?= number_format($avg['avg_sleep'] ?? 0, 1) ?>h</div>
                <div style="font-size:11px;color:var(--text-muted);">Avg Sleep</div>
              </div>
            </div>
            <div class="col-6">
              <div style="background:var(--bg-base);border-radius:var(--radius-sm);padding:12px;">
                <div class="fw-head" style="font-size:20px;font-weight:700;color:var(--orange);"><?= number_format($avg['avg_cal'] ?? 0) ?></div>
                <div style="font-size:11px;color:var(--text-muted);">Avg Calories</div>
              </div>
            </div>
          </div>
        </div>
      </div>

    </div><!-- /row -->

  </main>
</div>

<?php include 'includes/foot.php'; ?>