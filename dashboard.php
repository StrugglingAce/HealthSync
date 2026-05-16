<?php
require_once __DIR__ . '/includes/auth.php';
requireLogin();
require_once __DIR__ . '/includes/db.php';

$user   = currentUser();
$userId = intval($user['id']);
$today  = date('Y-m-d');

// ── Today's log — fall back to most recent if nothing logged today ─────────────
$stmt = $pdo->prepare("SELECT * FROM daily_logs WHERE user_id = ? AND log_date = ? LIMIT 1");
$stmt->execute([$userId, $today]);
$log = $stmt->fetch() ?: [];

// If no log today, load the most recent one for context
$recentLog   = [];
$recentLabel = '';
if (empty($log)) {
    $stmtR = $pdo->prepare("SELECT * FROM daily_logs WHERE user_id = ? ORDER BY log_date DESC LIMIT 1");
    $stmtR->execute([$userId]);
    $recentLog   = $stmtR->fetch() ?: [];
    $recentLabel = !empty($recentLog) ? date('M j', strtotime($recentLog['log_date'])) : '';
}

$display  = !empty($log) ? $log : $recentLog; // use today's or fallback
$hasToday = !empty($log);

$steps    = intval($display['steps']        ?? 0);
$water_ml = intval($display['water_ml']     ?? 0);
$sleep_h  = floatval($display['sleep_hours']?? 0);
$calories = intval($display['calories']     ?? 0);
$weight   = $display['weight_kg']           ?? null;

// ── Goals ─────────────────────────────────────────────────────────────────────
$goalsRow = $pdo->prepare("SELECT * FROM user_goals WHERE user_id = ? LIMIT 1");
$goalsRow->execute([$userId]);
$goals = $goalsRow->fetch() ?: [];

$goal_steps    = intval($goals['goal_steps']     ?? 10000);
$goal_water    = intval($goals['goal_water_ml']  ?? 2500);
$goal_sleep    = floatval($goals['goal_sleep_h'] ?? 8);
$goal_calories = intval($goals['goal_calories']  ?? 2200);

$pct = fn($v, $g) => $g > 0 ? min(100, round($v / $g * 100)) : 0;

// ── Habits with streak count ──────────────────────────────────────────────────
$stmt2 = $pdo->prepare("
    SELECT h.id, h.name, h.icon,
           COUNT(hc.id) AS streak
    FROM habits h
    LEFT JOIN habit_completions hc
        ON hc.habit_id = h.id
        AND hc.completed_date >= DATE_SUB(CURDATE(), INTERVAL 7 DAY)
    WHERE h.user_id = ? AND h.is_archived = 0
    GROUP BY h.id, h.name, h.icon
    ORDER BY streak DESC
    LIMIT 3
");
$stmt2->execute([$userId]);
$habits = $stmt2->fetchAll();

// ── Recent training sessions (explicit columns — avoids GROUP BY name issue) ──
$stmt3 = $pdo->prepare("
    SELECT ts.id, ts.name, ts.session_date, ts.duration_min,
           COUNT(e.id) AS exercises_count
    FROM training_sessions ts
    LEFT JOIN exercises e ON e.session_id = ts.id
    WHERE ts.user_id = ?
    GROUP BY ts.id, ts.name, ts.session_date, ts.duration_min
    ORDER BY ts.session_date DESC
    LIMIT 3
");
$stmt3->execute([$userId]);
$sessions = $stmt3->fetchAll();

$page_title = 'Dashboard';
include __DIR__ . '/includes/head.php';
?>

<div style="display:flex;min-height:100vh;">
  <?php include __DIR__ . '/includes/sidebar.php'; ?>

  <main class="hs-main" style="flex:1;">

    <!-- Header -->
    <div class="hs-page-header">
      <div>
        <h1 class="hs-page-title">
          Good <?= date('G') < 12 ? 'morning' : (date('G') < 18 ? 'afternoon' : 'evening') ?>,
          <?= htmlspecialchars(explode(' ', $user['name'])[0]) ?> 👋
        </h1>
        <p class="hs-page-subtitle"><?= date('l, F j, Y') ?> — Here's your health snapshot</p>
      </div>
      <a href="<?= BASE_URL ?>/logs.php" class="hs-btn hs-btn-primary hs-btn-sm">
        <i class="bi bi-plus-lg"></i> Log Today
      </a>
    </div>

    <!-- Banner if showing yesterday's/past data -->
    <?php if (!$hasToday && !empty($recentLog)): ?>
    <div style="background:var(--blue-dim);border:1px solid rgba(59,130,246,.2);border-radius:var(--radius-sm);padding:10px 16px;font-size:13.5px;color:var(--blue);margin-bottom:20px;display:flex;align-items:center;justify-content:space-between;">
      <span>📅 Showing data from <strong><?= $recentLabel ?></strong> — you haven't logged today yet.</span>
      <a href="<?= BASE_URL ?>/logs.php" style="color:var(--blue);font-weight:600;">Log now →</a>
    </div>
    <?php elseif (!$hasToday): ?>
    <div style="background:var(--border);border-radius:var(--radius-sm);padding:10px 16px;font-size:13.5px;color:var(--text-secondary);margin-bottom:20px;">
      No logs yet. <a href="<?= BASE_URL ?>/logs.php" style="color:var(--accent);">Start logging your first day →</a>
    </div>
    <?php endif; ?>

    <!-- Stats Row -->
    <div class="row g-3 mb-4">
      <?php
      $statCards = [
        ['icon'=>'🚶','label'=>'Steps Today',      'val'=>number_format($steps),           'raw'=>$steps,    'goal'=>$goal_steps,    'color'=>'var(--accent)', 'unit'=>number_format($goal_steps)],
        ['icon'=>'💧','label'=>'Water Intake',      'val'=>round($water_ml/1000,1).'L',     'raw'=>$water_ml, 'goal'=>$goal_water,    'color'=>'var(--sky)',    'unit'=>$goal_water/1000 .'L'],
        ['icon'=>'😴','label'=>'Sleep Last Night',  'val'=>number_format($sleep_h,1).'h',   'raw'=>$sleep_h,  'goal'=>$goal_sleep,    'color'=>'var(--purple)', 'unit'=>$goal_sleep.'h goal'],
        ['icon'=>'🔥','label'=>'Calories',          'val'=>number_format($calories),        'raw'=>$calories, 'goal'=>$goal_calories, 'color'=>'var(--orange)', 'unit'=>number_format($goal_calories).' kcal'],
      ];
      foreach ($statCards as $sc):
        $p = $pct($sc['raw'], $sc['goal']);
      ?>
      <div class="col-6 col-lg-3">
        <div class="hs-card h-100">
          <div class="hs-stat-icon" style="background:color-mix(in srgb,<?= $sc['color'] ?> 15%,transparent);font-size:20px;margin-bottom:8px;">
            <?= $sc['icon'] ?>
          </div>
          <div style="font-family:var(--font-head);font-size:26px;font-weight:700;color:<?= $sc['color'] ?>;">
            <?= $sc['val'] ?>
          </div>
          <div style="font-size:12.5px;color:var(--text-secondary);margin-bottom:6px;"><?= $sc['label'] ?></div>
          <div class="hs-prog-bar">
            <div class="hs-prog-fill" data-pct="<?= $p ?>" style="background:<?= $sc['color'] ?>;"></div>
          </div>
          <div style="font-size:11px;color:var(--text-muted);margin-top:4px;"><?= $p ?>% of <?= $sc['unit'] ?></div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>

    <!-- Middle Row -->
    <div class="row g-3 mb-4">

      <!-- Weekly Steps Chart -->
      <div class="col-lg-6">
        <div class="hs-card">
          <div class="d-flex justify-content-between align-items-center mb-3">
            <div class="hs-card-title mb-0">Weekly Steps</div>
            <span class="hs-badge hs-badge-green">This Week</span>
          </div>
          <div class="hs-chart-wrap">
            <svg class="hs-chart-svg" viewBox="0 0 320 120" xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="none">
              <defs>
                <linearGradient id="gradSteps" x1="0" y1="0" x2="0" y2="1">
                  <stop offset="0%"   stop-color="var(--accent)" stop-opacity="0.4"/>
                  <stop offset="100%" stop-color="var(--accent)" stop-opacity="0"/>
                </linearGradient>
              </defs>
              <polygon points="0,120 0,80 46,60 92,70 138,40 184,55 230,30 276,45 320,35 320,120" fill="url(#gradSteps)"/>
              <polyline points="0,80 46,60 92,70 138,40 184,55 230,30 276,45 320,35"
                        fill="none" stroke="var(--accent)" stroke-width="2.5"
                        stroke-linejoin="round" stroke-linecap="round"/>
              <?php
              $days = ['Mon','Tue','Wed','Thu','Fri','Sat','Sun'];
              foreach ($days as $i => $d) {
                  $x = $i * 46;
                  echo "<text x='$x' y='118' font-size='9' fill='var(--text-muted)' text-anchor='middle' font-family='DM Sans,sans-serif'>$d</text>\n";
              }
              ?>
            </svg>
          </div>
        </div>
      </div>

      <!-- Goal Rings -->
      <div class="col-lg-6">
        <div class="hs-card h-100">
          <div class="hs-card-title">Today's Goals</div>
          <div class="d-flex justify-content-around align-items-center" style="padding:8px 0;">
            <?php
            $rings = [
              ['label'=>'Steps',   'pct'=>$pct($steps,$goal_steps),    'color'=>'var(--accent)',  'val'=>number_format($steps)],
              ['label'=>'Water',   'pct'=>$pct($water_ml,$goal_water),  'color'=>'var(--sky)',     'val'=>round($water_ml/1000,1).'L'],
              ['label'=>'Sleep',   'pct'=>$pct($sleep_h,$goal_sleep),   'color'=>'var(--purple)',  'val'=>$sleep_h.'h'],
              ['label'=>'Calories','pct'=>$pct($calories,$goal_calories),'color'=>'var(--orange)', 'val'=>number_format($calories)],
            ];
            $R = 35; $CIRC = 2 * M_PI * $R;
            foreach ($rings as $ring):
              $offset = $CIRC - ($ring['pct'] / 100) * $CIRC;
            ?>
            <div class="hs-ring-wrap">
              <div class="hs-ring" data-ring="<?= $ring['pct'] ?>" data-r="<?= $R ?>">
                <svg width="80" height="80" viewBox="0 0 80 80">
                  <circle cx="40" cy="40" r="<?= $R ?>" fill="none" stroke="var(--border)" stroke-width="6"/>
                  <circle cx="40" cy="40" r="<?= $R ?>" fill="none" stroke="<?= $ring['color'] ?>" stroke-width="6"
                          stroke-linecap="round"
                          stroke-dasharray="<?= round($CIRC, 2) ?>"
                          stroke-dashoffset="<?= round($CIRC, 2) ?>"
                          class="ring-fill"/>
                </svg>
                <div class="hs-ring-center"><?= $ring['val'] ?><span><?= $ring['pct'] ?>%</span></div>
              </div>
              <div style="font-size:11.5px;color:var(--text-secondary);"><?= $ring['label'] ?></div>
            </div>
            <?php endforeach; ?>
          </div>
        </div>
      </div>
    </div>

    <!-- Bottom Row -->
    <div class="row g-3">

      <!-- Recent Training -->
      <div class="col-lg-6">
        <div class="hs-card">
          <div class="d-flex justify-content-between align-items-center mb-3">
            <div class="hs-card-title mb-0">Recent Training</div>
            <a href="<?= BASE_URL ?>/training.php" class="hs-btn hs-btn-ghost hs-btn-sm">View all</a>
          </div>

          <?php if (empty($sessions)): ?>
            <div style="text-align:center;padding:30px;color:var(--text-muted);">
              <div style="font-size:32px;margin-bottom:8px;">🏋️</div>
              No sessions yet. <a href="<?= BASE_URL ?>/training.php?new=1" style="color:var(--accent);">Log one →</a>
            </div>
          <?php else: ?>
            <div class="hs-timeline">
              <?php foreach ($sessions as $s): ?>
              <a href="<?= BASE_URL ?>/training.php?session=<?= intval($s['id']) ?>"
                 style="text-decoration:none;display:block;" class="hs-tl-item">
                <div class="hs-tl-dot" style="background:var(--orange-dim);color:var(--orange);">🏋️</div>
                <div class="hs-tl-body">
                  <div class="hs-tl-title"><?= htmlspecialchars($s['name'] ?? 'Session') ?></div>
                  <div class="hs-tl-meta">
                    <?= date('M j', strtotime($s['session_date'])) ?> ·
                    <?= $s['duration_min'] ? $s['duration_min'].' min' : '?' ?> ·
                    <?= intval($s['exercises_count']) ?> exercises
                  </div>
                </div>
                <i class="bi bi-chevron-right" style="color:var(--text-muted);font-size:12px;margin-left:auto;"></i>
              </a>
              <?php endforeach; ?>
            </div>
          <?php endif; ?>
        </div>
      </div>

      <!-- Habits -->
      <div class="col-lg-6">
        <div class="hs-card">
          <div class="d-flex justify-content-between align-items-center mb-3">
            <div class="hs-card-title mb-0">Habits Today</div>
            <a href="<?= BASE_URL ?>/habits.php" class="hs-btn hs-btn-ghost hs-btn-sm">Manage</a>
          </div>

          <?php if (empty($habits)): ?>
            <div style="text-align:center;padding:30px;color:var(--text-muted);">
              <div style="font-size:32px;margin-bottom:8px;">🎯</div>
              No habits yet. <a href="<?= BASE_URL ?>/habits.php?new=1" style="color:var(--accent);">Add one →</a>
            </div>
          <?php else: ?>
            <?php foreach ($habits as $h): ?>
              <div class="hs-habit-row">
                <span style="font-size:18px;"><?= htmlspecialchars($h['icon'] ?? '⭐') ?></span>
                <span style="font-size:14px;flex:1;"><?= htmlspecialchars($h['name'] ?? '') ?></span>
                <span class="hs-badge hs-badge-orange"><?= intval($h['streak']) ?>🔥 streak</span>
              </div>
            <?php endforeach; ?>
          <?php endif; ?>

          <?php if ($weight): ?>
          <div style="margin-top:14px;padding-top:14px;border-top:1px solid var(--border);display:flex;align-items:center;justify-content:space-between;">
            <span style="font-size:13.5px;color:var(--text-secondary);">⚖️ Weight</span>
            <span style="font-family:var(--font-head);font-size:16px;font-weight:700;"><?= $weight ?> kg</span>
          </div>
          <?php endif; ?>
        </div>
      </div>

    </div><!-- /bottom row -->

  </main>
</div>

<?php include __DIR__ . '/includes/foot.php'; ?>