<?php
$page_title = 'Your Health, Synced';
include 'includes/head.php';
?>

<div class="hs-landing">

  <!-- ═══════════════ HERO ═══════════════ -->
  <section class="hs-hero">
    <div class="hs-hero-bg"></div>
    <div class="hs-hero-grid"></div>

    <!-- Top Nav -->
    <nav class="hs-landing-nav">
      <div class="hs-landing-logo">
        <div class="hs-landing-logo-icon">💚</div>
        Health Sync
      </div>
      <div class="hs-landing-links d-none d-md-flex">
        <a href="#features">Features</a>
        <a href="#how-it-works">How It Works</a>
        <a href="login.php" class="hs-btn hs-btn-ghost hs-btn-sm">Log In</a>
        <a href="register.php" class="hs-btn hs-btn-primary hs-btn-sm">Get Started</a>
      </div>
      <div class="d-flex d-md-none gap-2">
        <a href="login.php"    class="hs-btn hs-btn-ghost hs-btn-sm">Log In</a>
        <a href="register.php" class="hs-btn hs-btn-primary hs-btn-sm">Sign Up</a>
      </div>
    </nav>

    <!-- Hero Content -->
    <div class="hs-hero-content">
      <div class="hs-hero-badge">✨ Your health companion</div>

      <h1 class="hs-hero-title">
        Track Every <span class="accent">Rep, Step</span><br>
        and Bite You Take
      </h1>

      <p class="hs-hero-sub">
        Health Sync brings your fitness, nutrition, sleep, and habits into one beautiful dashboard — built for your phone and desktop.
      </p>

      <div class="hs-hero-cta">
        <a href="register.php" class="hs-btn hs-btn-primary" style="padding:12px 28px;font-size:15px;">
          Start for Free →
        </a>
        <a href="login.php" class="hs-btn hs-btn-ghost" style="padding:12px 28px;font-size:15px;">
          I have an account
        </a>
      </div>
    </div>

    <!-- Mock Phone UI -->
    <div class="hs-hero-phones pb-5">
      <div style="
        width:220px; height:420px;
        background:var(--bg-card);
        border:1px solid var(--border);
        border-radius:28px;
        overflow:hidden;
        box-shadow:0 40px 80px rgba(0,0,0,0.5);
        position:relative;
      ">
        <!-- Phone status bar -->
        <div style="height:32px;background:var(--bg-card-2);display:flex;align-items:center;justify-content:space-between;padding:0 16px;font-size:10px;color:var(--text-muted);">
          <span>9:41</span><span>●●●</span>
        </div>
        <!-- Phone content mini dashboard -->
        <div style="padding:14px;display:flex;flex-direction:column;gap:10px;">
          <div style="font-family:var(--font-head);font-size:14px;font-weight:700;">Good morning, Alex 👋</div>
          <!-- Mini stats row -->
          <div style="display:flex;gap:8px;">
            <div style="flex:1;background:var(--accent-dim);border-radius:10px;padding:10px;text-align:center;">
              <div style="font-size:9px;color:var(--accent);">STEPS</div>
              <div style="font-family:var(--font-head);font-size:16px;font-weight:700;">7,420</div>
            </div>
            <div style="flex:1;background:var(--blue-dim);border-radius:10px;padding:10px;text-align:center;">
              <div style="font-size:9px;color:var(--blue);">SLEEP</div>
              <div style="font-family:var(--font-head);font-size:16px;font-weight:700;">7.2h</div>
            </div>
            <div style="flex:1;background:var(--sky-dim);border-radius:10px;padding:10px;text-align:center;">
              <div style="font-size:9px;color:var(--sky);">WATER</div>
              <div style="font-family:var(--font-head);font-size:16px;font-weight:700;">1.6L</div>
            </div>
          </div>
          <!-- Mini progress -->
          <div style="background:var(--bg-card-2);border-radius:10px;padding:12px;">
            <div style="font-size:10px;color:var(--text-secondary);margin-bottom:6px;">Daily Calories</div>
            <div style="font-family:var(--font-head);font-size:18px;font-weight:700;color:var(--accent);">1,840 <span style="font-size:12px;color:var(--text-muted)">/ 2,200</span></div>
            <div class="hs-prog-bar" style="margin-top:6px;">
              <div class="hs-prog-fill" style="width:83%;background:var(--accent);"></div>
            </div>
          </div>
          <!-- Mini habits -->
          <div style="background:var(--bg-card-2);border-radius:10px;padding:12px;">
            <div style="font-size:10px;color:var(--text-secondary);margin-bottom:8px;">Today's Habits</div>
            <div style="display:flex;flex-direction:column;gap:6px;">
              <div style="display:flex;align-items:center;justify-content:space-between;font-size:11px;">
                <span>💧 Drink 2L water</span>
                <span style="color:var(--accent)">✓</span>
              </div>
              <div style="display:flex;align-items:center;justify-content:space-between;font-size:11px;">
                <span>🏃 Morning run</span>
                <span style="color:var(--accent)">✓</span>
              </div>
              <div style="display:flex;align-items:center;justify-content:space-between;font-size:11px;">
                <span>📖 Read 20 min</span>
                <span style="color:var(--text-muted)">○</span>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ═══════════════ FEATURES ═══════════════ -->
  <section class="hs-feature-section" id="features">
    <h2 class="hs-feature-section-title">Everything in One Place</h2>
    <p class="hs-feature-section-sub">From your morning run to your last meal — Health Sync logs it all.</p>

    <div class="row g-4">
      <div class="col-md-6 col-lg-4">
        <div class="hs-feature-card">
          <div class="hs-feature-icon" style="background:var(--accent-dim)">📊</div>
          <div class="hs-feature-title">Smart Dashboard</div>
          <p class="hs-feature-desc">A real-time snapshot of your steps, sleep, calories, water intake and active goals — all at a glance.</p>
        </div>
      </div>
      <div class="col-md-6 col-lg-4">
        <div class="hs-feature-card">
          <div class="hs-feature-icon" style="background:var(--blue-dim)">📋</div>
          <div class="hs-feature-title">Daily Logs</div>
          <p class="hs-feature-desc">Log steps, water, sleep, mood and weight daily. See your history in clean weekly summaries.</p>
        </div>
      </div>
      <div class="col-md-6 col-lg-4">
        <div class="hs-feature-card">
          <div class="hs-feature-icon" style="background:var(--orange-dim)">🏋️</div>
          <div class="hs-feature-title">Training Tracker</div>
          <p class="hs-feature-desc">Log workout sessions with exercises, sets, reps and weight. Track your strength progress over time.</p>
        </div>
      </div>
      <div class="col-md-6 col-lg-4">
        <div class="hs-feature-card">
          <div class="hs-feature-icon" style="background:var(--purple-dim)">🥗</div>
          <div class="hs-feature-title">Nutrition & Fasting</div>
          <p class="hs-feature-desc">Log meals, track macros, run a fasting timer and discover healthy recipes curated for your goals.</p>
        </div>
      </div>
      <div class="col-md-6 col-lg-4">
        <div class="hs-feature-card">
          <div class="hs-feature-icon" style="background:var(--rose-dim)">🎯</div>
          <div class="hs-feature-title">Habit Tracker</div>
          <p class="hs-feature-desc">Build lasting habits with streaks, visual calendars and daily check-ins. Don't break the chain.</p>
        </div>
      </div>
      <div class="col-md-6 col-lg-4">
        <div class="hs-feature-card">
          <div class="hs-feature-icon" style="background:var(--sky-dim)">📱</div>
          <div class="hs-feature-title">Mobile Ready</div>
          <p class="hs-feature-desc">Designed mobile-first. Log on the go from the app, or manage everything from the web dashboard.</p>
        </div>
      </div>
    </div>
  </section>

  <!-- ═══════════════ CTA ═══════════════ -->
  <section class="hs-cta-section">
    <div class="hs-cta-box">
      <h2 class="hs-feature-section-title" style="margin-bottom:12px">Ready to sync your health?</h2>
      <p style="color:var(--text-secondary);font-size:16px;margin-bottom:32px;max-width:400px;margin-inline:auto;">
        Join thousands of people tracking their way to a healthier life.
      </p>
      <a href="register.php" class="hs-btn hs-btn-primary" style="padding:13px 36px;font-size:15px;">
        Create Free Account →
      </a>
    </div>
  </section>

  <!-- Footer -->
  <footer style="padding:30px 60px;border-top:1px solid var(--border);display:flex;align-items:center;justify-content:space-between;color:var(--text-muted);font-size:13px;flex-wrap:wrap;gap:12px;">
    <div class="hs-landing-logo" style="opacity:0.5">
      <div class="hs-landing-logo-icon" style="width:24px;height:24px;font-size:12px;border-radius:6px;">💚</div>
      Health Sync
    </div>
    <div>© <?= date('Y') ?> Health Sync. Built for your Capstone.</div>
  </footer>

</div>

<?php include 'includes/foot.php'; ?>