<?php
// BASE_URL is defined in head.php which is always included before sidebar.php
$user         = currentUser();
$current_page = basename($_SERVER['PHP_SELF'], '.php');
$base         = BASE_URL;

$nav_items = [
    ['id' => 'dashboard', 'icon' => '⚡',  'label' => 'Dashboard',  'href' => "$base/dashboard.php"],
    ['id' => 'logs',      'icon' => '📋',  'label' => 'Daily Logs', 'href' => "$base/logs.php"],
    ['id' => 'training',  'icon' => '🏋️', 'label' => 'Training',   'href' => "$base/training.php"],
    ['id' => 'nutrition', 'icon' => '🥗',  'label' => 'Nutrition',  'href' => "$base/nutrition.php"],
    ['id' => 'habits',    'icon' => '🎯',  'label' => 'Habits',     'href' => "$base/habits.php"],
    ['id' => 'profile',   'icon' => '👤',  'label' => 'Profile',    'href' => "$base/profile.php"],
];
?>
<aside class="hs-sidebar" id="hsSidebar">

  <div class="hs-logo">
    <div class="hs-logo-icon">💚</div>
    <span class="hs-logo-text">Health Sync</span>
  </div>

  <nav class="hs-nav">
    <?php foreach ($nav_items as $item): ?>
      <?php $is_active = ($current_page === $item['id']); ?>
      <a href="<?= $item['href'] ?>" class="hs-nav-item <?= $is_active ? 'active' : '' ?>">
        <span class="hs-nav-icon"><?= $item['icon'] ?></span>
        <span class="hs-nav-label"><?= $item['label'] ?></span>
      </a>
    <?php endforeach; ?>

    <div class="hs-nav-divider"></div>

    <a href="<?= $base ?>/logout.php" class="hs-nav-item">
      <span class="hs-nav-icon">🚪</span>
      <span class="hs-nav-label">Logout</span>
    </a>
  </nav>

  <div class="hs-sidebar-bottom">
    <a href="<?= $base ?>/profile.php" class="hs-avatar-wrap">
      <div class="hs-avatar"><?= htmlspecialchars($user['initials']) ?></div>
      <div class="hs-avatar-info">
        <div class="hs-avatar-name"><?= htmlspecialchars($user['name']) ?></div>
        <div class="hs-avatar-role">View Profile</div>
      </div>
    </a>
  </div>

</aside>