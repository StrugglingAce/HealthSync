<?php
require_once __DIR__ . '/includes/auth.php';
requireLogin();
require_once __DIR__ . '/includes/db.php';

$user  = currentUser();
$userId = intval($user['id']);
$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);

// ── View single session detail ────────────────────────────────────────────────
$viewSession  = null;
$viewExercises = [];
if (isset($_GET['session'])) {
    $sid = intval($_GET['session']);
    try {
        $stmtV = $pdo->prepare("SELECT * FROM training_sessions WHERE id = ? AND user_id = ? LIMIT 1");
        $stmtV->execute([$sid, $userId]);
        $viewSession = $stmtV->fetch() ?: null;

        if ($viewSession) {
            $stmtE = $pdo->prepare("SELECT * FROM exercises WHERE session_id = ? ORDER BY id ASC");
            $stmtE->execute([$sid]);
            $viewExercises = $stmtE->fetchAll();
        }
    } catch (PDOException $e) { $viewSession = null; }
}

// ── Save session (PRG: redirect after save) ───────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_session'])) {
    try {
        $name     = trim($_POST['session_name'] ?? '') ?: 'Workout';
        $date     = $_POST['session_date']       ?? date('Y-m-d');
        $duration = intval($_POST['duration']    ?? 0);
        $notes    = trim($_POST['session_notes'] ?? '');

        $stmt = $pdo->prepare("INSERT INTO training_sessions (user_id, name, session_date, duration_min, notes, created_at) VALUES (?, ?, ?, ?, ?, NOW())");
        $stmt->execute([$userId, $name, $date, $duration ?: null, $notes]);
        $session_id = $pdo->lastInsertId();

        $stmtEx = $pdo->prepare("INSERT INTO exercises (session_id, name, sets, reps, weight_kg) VALUES (?, ?, ?, ?, ?)");
        foreach (($_POST['ex_name'] ?? []) as $i => $exName) {
            if (trim($exName)) {
                $stmtEx->execute([
                    $session_id, trim($exName),
                    intval($_POST['ex_sets'][$i]   ?? 0) ?: null,
                    intval($_POST['ex_reps'][$i]   ?? 0) ?: null,
                    isset($_POST['ex_weight'][$i]) && $_POST['ex_weight'][$i] !== '' ? floatval($_POST['ex_weight'][$i]) : null,
                ]);
            }
        }
        $_SESSION['flash'] = ['type' => 'success', 'msg' => 'Training session saved!'];
    } catch (PDOException $e) {
        $_SESSION['flash'] = ['type' => 'error', 'msg' => 'Database error: ' . $e->getMessage()];
    }
    // PRG — always redirect after POST
    header('Location: ' . appUrl('training.php'));
    exit;
}

// ── Load data ─────────────────────────────────────────────────────────────────
$sessions = [];
$dbError  = '';
try {
    $stmt2 = $pdo->prepare("
        SELECT ts.id, ts.name, ts.session_date, ts.duration_min, ts.notes,
               COUNT(e.id) AS exercises_count
        FROM training_sessions ts
        LEFT JOIN exercises e ON e.session_id = ts.id
        WHERE ts.user_id = ?
        GROUP BY ts.id, ts.name, ts.session_date, ts.duration_min, ts.notes
        ORDER BY ts.session_date DESC
        LIMIT 20
    ");
    $stmt2->execute([$userId]);
    $sessions = $stmt2->fetchAll();
} catch (PDOException $e) { $dbError = $e->getMessage(); }

$totalSessions = 0; $totalMin = 0; $weekCount = 0;
try {
    $s = $pdo->prepare("SELECT COUNT(*) AS total, COALESCE(SUM(duration_min),0) AS total_min FROM training_sessions WHERE user_id = ?");
    $s->execute([$userId]); $row = $s->fetch();
    $totalSessions = $row['total']; $totalMin = $row['total_min'];

    $w = $pdo->prepare("SELECT COUNT(*) FROM training_sessions WHERE user_id = ? AND YEARWEEK(session_date,1) = YEARWEEK(CURDATE(),1)");
    $w->execute([$userId]); $weekCount = $w->fetchColumn();
} catch (PDOException $e) {}

$showForm   = isset($_GET['new']);
$page_title = 'Training';
include __DIR__ . '/includes/head.php';
?>
<div style="display:flex;min-height:100vh;">
  <?php include __DIR__ . '/includes/sidebar.php'; ?>
  <main class="hs-main" style="flex:1;">

    <div class="hs-page-header">
      <div><h1 class="hs-page-title">Training</h1><p class="hs-page-subtitle">Log and track your workout sessions</p></div>
      <a href="<?= BASE_URL ?>/training.php?new=1" class="hs-btn hs-btn-primary"><i class="bi bi-plus-lg"></i> New Session</a>
    </div>

    <?php if ($flash): ?>
      <div style="background:<?= $flash['type']==='success' ? 'var(--accent-dim)' : 'var(--rose-dim)' ?>;border:1px solid <?= $flash['type']==='success' ? 'rgba(0,212,170,.2)' : 'rgba(244,63,94,.2)' ?>;border-radius:var(--radius-sm);padding:12px 16px;color:<?= $flash['type']==='success' ? 'var(--accent)' : 'var(--rose)' ?>;margin-bottom:20px;">
        <?= $flash['type']==='success' ? '✅' : '⚠️' ?> <?= htmlspecialchars($flash['msg']) ?>
      </div>
    <?php endif; ?>
    <?php if ($dbError): ?>
      <div style="background:var(--rose-dim);border:1px solid rgba(244,63,94,.2);border-radius:var(--radius-sm);padding:12px 16px;color:var(--rose);margin-bottom:20px;">⚠️ <?= htmlspecialchars($dbError) ?></div>
    <?php endif; ?>

    <!-- Stats -->
    <div class="row g-3 mb-4">
      <div class="col-4"><div class="hs-card text-center"><div class="hs-stat-val text-orange"><?= $totalSessions ?></div><div class="hs-stat-label">Total Sessions</div></div></div>
      <div class="col-4"><div class="hs-card text-center"><div class="hs-stat-val text-accent"><?= $weekCount ?></div><div class="hs-stat-label">This Week</div></div></div>
      <div class="col-4"><div class="hs-card text-center"><div class="hs-stat-val text-blue"><?= round($totalMin/60,1) ?>h</div><div class="hs-stat-label">Total Time</div></div></div>
    </div>

    <!-- New Session Form -->
    <?php if ($showForm): ?>
    <div class="hs-card mb-4">
      <div class="d-flex align-items-center justify-content-between mb-4">
        <div class="hs-card-title mb-0">🏋️ Log New Session</div>
        <a href="<?= BASE_URL ?>/training.php" class="hs-btn hs-btn-ghost hs-btn-sm">✕ Cancel</a>
      </div>
      <form method="POST" action="<?= BASE_URL ?>/training.php">
        <input type="hidden" name="save_session" value="1">
        <div class="row g-3 mb-4">
          <div class="col-md-5">
            <label class="hs-label">Session Name</label>
            <input class="hs-input" type="text" name="session_name" placeholder="e.g. Upper Body, Leg Day" required>
          </div>
          <div class="col-md-3">
            <label class="hs-label">Date</label>
            <input class="hs-input" type="date" name="session_date" value="<?= date('Y-m-d') ?>" required>
          </div>
          <div class="col-md-2">
            <label class="hs-label">Duration (min)</label>
            <input class="hs-input" type="number" name="duration" min="1" placeholder="45">
          </div>
          <div class="col-md-2">
            <label class="hs-label">Notes</label>
            <input class="hs-input" type="text" name="session_notes" placeholder="Optional">
          </div>
        </div>

        <div style="display:grid;grid-template-columns:1fr 70px 70px 80px 36px;gap:8px;margin-bottom:8px;">
          <span class="hs-label mb-0">Exercise</span>
          <span class="hs-label mb-0">Sets</span>
          <span class="hs-label mb-0">Reps</span>
          <span class="hs-label mb-0">kg</span>
          <span></span>
        </div>
        <div id="exerciseList">
          <?php for ($i = 0; $i < 3; $i++): ?>
          <div class="ex-row" style="display:grid;grid-template-columns:1fr 70px 70px 80px 36px;gap:8px;margin-bottom:8px;">
            <input class="hs-input" type="text"   name="ex_name[]"   placeholder="e.g. Bench Press">
            <input class="hs-input" type="number" name="ex_sets[]"   placeholder="3"  min="1">
            <input class="hs-input" type="number" name="ex_reps[]"   placeholder="10" min="1">
            <input class="hs-input" type="number" name="ex_weight[]" placeholder="0"  min="0" step="0.5">
            <button type="button" class="hs-btn hs-btn-ghost hs-btn-icon hs-btn-sm" onclick="this.closest('.ex-row').remove()" style="color:var(--rose)">✕</button>
          </div>
          <?php endfor; ?>
        </div>
        <button type="button" class="hs-btn hs-btn-ghost hs-btn-sm mb-4" onclick="addRow()">+ Add Exercise</button>
        <div class="d-flex gap-2">
          <button type="submit" class="hs-btn hs-btn-primary">💾 Save Session</button>
          <a href="<?= BASE_URL ?>/training.php" class="hs-btn hs-btn-ghost">Cancel</a>
        </div>
      </form>
    </div>
    <?php endif; ?>

    <!-- Session Detail View -->
    <?php if ($viewSession): ?>
    <div class="hs-card mb-4" style="border-color:var(--border-light);">
      <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
          <div style="font-family:var(--font-head);font-size:18px;font-weight:700;">
            🏋️ <?= htmlspecialchars($viewSession['name'] ?? 'Session') ?>
          </div>
          <div style="font-size:13px;color:var(--text-secondary);margin-top:3px;">
            <?= date('l, M j, Y', strtotime($viewSession['session_date'])) ?>
            <?php if ($viewSession['duration_min']): ?>
              · <?= $viewSession['duration_min'] ?> min
            <?php endif; ?>
          </div>
        </div>
        <a href="<?= BASE_URL ?>/training.php" class="hs-btn hs-btn-ghost hs-btn-sm">✕ Close</a>
      </div>

      <?php if ($viewSession['notes']): ?>
        <div style="background:var(--bg-base);border-radius:var(--radius-sm);padding:10px 14px;font-size:13.5px;color:var(--text-secondary);margin-bottom:16px;">
          📝 <?= htmlspecialchars($viewSession['notes']) ?>
        </div>
      <?php endif; ?>

      <?php if (empty($viewExercises)): ?>
        <div style="text-align:center;padding:24px;color:var(--text-muted);">No exercises recorded for this session.</div>
      <?php else: ?>
        <!-- Exercise table -->
        <div style="display:grid;grid-template-columns:1fr 60px 60px 80px;gap:0;border-radius:var(--radius-sm);overflow:hidden;border:1px solid var(--border);">
          <!-- Header -->
          <div style="background:var(--bg-base);padding:10px 14px;font-size:11px;font-weight:500;color:var(--text-muted);text-transform:uppercase;letter-spacing:.6px;">Exercise</div>
          <div style="background:var(--bg-base);padding:10px 8px;font-size:11px;font-weight:500;color:var(--text-muted);text-transform:uppercase;letter-spacing:.6px;text-align:center;">Sets</div>
          <div style="background:var(--bg-base);padding:10px 8px;font-size:11px;font-weight:500;color:var(--text-muted);text-transform:uppercase;letter-spacing:.6px;text-align:center;">Reps</div>
          <div style="background:var(--bg-base);padding:10px 14px;font-size:11px;font-weight:500;color:var(--text-muted);text-transform:uppercase;letter-spacing:.6px;text-align:right;">Weight</div>

          <?php foreach ($viewExercises as $i => $ex):
            $rowBg = $i % 2 === 0 ? 'var(--bg-card)' : 'var(--bg-card-2)';
          ?>
          <div style="background:<?= $rowBg ?>;padding:12px 14px;font-size:14px;font-weight:500;border-top:1px solid var(--border);">
            <?= htmlspecialchars($ex['name'] ?? '') ?>
          </div>
          <div style="background:<?= $rowBg ?>;padding:12px 8px;font-size:14px;color:var(--accent);text-align:center;border-top:1px solid var(--border);font-family:var(--font-head);font-weight:700;">
            <?= $ex['sets'] ?? '—' ?>
          </div>
          <div style="background:<?= $rowBg ?>;padding:12px 8px;font-size:14px;color:var(--blue);text-align:center;border-top:1px solid var(--border);font-family:var(--font-head);font-weight:700;">
            <?= $ex['reps'] ?? '—' ?>
          </div>
          <div style="background:<?= $rowBg ?>;padding:12px 14px;font-size:14px;color:var(--orange);text-align:right;border-top:1px solid var(--border);font-family:var(--font-head);font-weight:700;">
            <?= $ex['weight_kg'] ? $ex['weight_kg'].' kg' : 'BW' ?>
          </div>
          <?php endforeach; ?>
        </div>

        <!-- Volume summary -->
        <?php
        $totalSets   = array_sum(array_column($viewExercises, 'sets'));
        $totalReps   = array_sum(array_column($viewExercises, 'reps'));
        $totalWeight = array_sum(array_map(fn($e) => ($e['sets'] ?? 0) * ($e['reps'] ?? 0) * ($e['weight_kg'] ?? 0), $viewExercises));
        ?>
        <div style="display:flex;gap:16px;margin-top:14px;flex-wrap:wrap;">
          <div class="hs-badge hs-badge-green"><?= count($viewExercises) ?> exercises</div>
          <div class="hs-badge hs-badge-blue"><?= $totalSets ?> total sets</div>
          <div class="hs-badge hs-badge-orange"><?= number_format($totalWeight) ?> kg total volume</div>
        </div>
      <?php endif; ?>
    </div>
    <?php endif; ?>

    <!-- Session History -->
    <?php if (empty($sessions) && !$showForm): ?>
      <div class="hs-card" style="text-align:center;padding:60px;">
        <div style="font-size:48px;margin-bottom:12px;">🏋️</div>
        <div style="font-family:var(--font-head);font-size:18px;margin-bottom:8px;">No sessions yet</div>
        <p style="color:var(--text-secondary);margin-bottom:20px;">Log your first workout to start tracking progress.</p>
        <a href="<?= BASE_URL ?>/training.php?new=1" class="hs-btn hs-btn-primary">Log First Session</a>
      </div>
    <?php elseif (!empty($sessions)): ?>
      <div class="hs-card">
        <div class="d-flex justify-content-between align-items-center mb-3">
          <div class="hs-card-title mb-0">Session History</div>
          <a href="<?= BASE_URL ?>/training.php?new=1" class="hs-btn hs-btn-ghost hs-btn-sm">+ New</a>
        </div>
        <table class="hs-table">
          <thead><tr><th>Session</th><th>Date</th><th>Duration</th><th>Exercises</th><th></th></tr></thead>
          <tbody>
            <?php foreach ($sessions as $s): ?>
            <tr style="cursor:pointer;" onclick="window.location='<?= BASE_URL ?>/training.php?session=<?= intval($s['id']) ?>'">
              <td>
                <div style="font-weight:500;"><?= htmlspecialchars($s['name'] ?? 'Session') ?></div>
                <?php if (!empty($s['notes'])): ?>
                  <div style="font-size:11px;color:var(--text-muted);"><?= htmlspecialchars(substr($s['notes'], 0, 60)) ?></div>
                <?php endif; ?>
              </td>
              <td><?= date('M j, Y', strtotime($s['session_date'])) ?></td>
              <td><?= $s['duration_min'] ? $s['duration_min'] . ' min' : '—' ?></td>
              <td>
                <span class="hs-badge hs-badge-orange"><?= intval($s['exercises_count']) ?> exercises</span>
              </td>
              <td style="color:var(--text-muted);font-size:12px;">›</td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php endif; ?>

  </main>
</div>

<script>
function addRow() {
  const list = document.getElementById('exerciseList');
  const row  = document.createElement('div');
  row.className = 'ex-row';
  row.style.cssText = 'display:grid;grid-template-columns:1fr 70px 70px 80px 36px;gap:8px;margin-bottom:8px;';
  row.innerHTML = `
    <input class="hs-input" type="text"   name="ex_name[]"   placeholder="e.g. Squat">
    <input class="hs-input" type="number" name="ex_sets[]"   placeholder="3"  min="1">
    <input class="hs-input" type="number" name="ex_reps[]"   placeholder="10" min="1">
    <input class="hs-input" type="number" name="ex_weight[]" placeholder="0"  min="0" step="0.5">
    <button type="button" class="hs-btn hs-btn-ghost hs-btn-icon hs-btn-sm"
            onclick="this.closest('.ex-row').remove()" style="color:var(--rose)">✕</button>`;
  list.appendChild(row);
}
</script>
<?php include __DIR__ . '/includes/foot.php'; ?>