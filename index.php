<?php
require 'config.php'; require 'includes/functions.php';
$pageTitle = 'Good food should not go to waste';
$stmt = $pdo->query("SELECT d.*, u.name AS donor_name FROM donations d JOIN users u ON u.id=d.donor_id WHERE d.status='available' AND d.safe_until > NOW() ORDER BY d.created_at DESC LIMIT 3");
$recent = $stmt->fetchAll();
$count = $pdo->query("SELECT COUNT(*) FROM donations WHERE status IN ('available','claimed','completed')")->fetchColumn();
$people = $pdo->query("SELECT COUNT(*) FROM users WHERE role IN ('ngo','volunteer') AND is_verified=1")->fetchColumn();
require 'includes/header.php';
?>
<section class="hero wrap">
 <div class="hero-copy"><span class="eyebrow"><i></i> A community food-sharing network</span>
  <h1>Good food<br>shouldn't go to <em>waste.</em></h1>
  <p class="lead">Have extra homemade vegetarian food? Share it with someone who needs it. Small acts can make a meaningful difference.</p>
  <div class="hero-actions"><a class="btn btn-primary" href="<?= is_logged_in() && current_user()['role']==='donor' ? 'donate.php' : 'register.php' ?>">Donate food <span>→</span></a><a class="btn btn-light" href="find-food.php">Find available food</a></div>
  <div class="trust-line"><span class="avatars">● ● ●</span> Neighbours helping neighbours</div>
 </div>
 <div class="hero-visual"><img src="https://images.unsplash.com/photo-1547592180-85f173990554?auto=format&fit=crop&w=1100&q=85" alt="Fresh homemade vegetarian meal"><div class="photo-note"><span class="note-icon">♡</span><span><strong>Made at home. Shared with care.</strong><small>Food from people, for people.</small></span></div><div class="floating-tag">100% vegetarian listings</div></div>
</section>
<section class="stats wrap"><div><strong><?= number_format((int)$count) ?>+</strong><span>Food listings shared</span></div><div><strong><?= number_format((int)$people) ?>+</strong><span>Verified community partners</span></div><div><strong>01</strong><span>Simple idea. Shared impact.</span></div></section>
<section class="section wrap"><div class="section-heading"><div><span class="eyebrow">How it works</span><h2>Good food finds<br><em>a new table.</em></h2></div><p>From a home kitchen to a community nearby. Three simple steps bring surplus food to people who can use it.</p></div>
 <div class="steps"><article class="step"><span>01</span><div class="step-icon">⌂</div><h3>Share what you have</h3><p>List extra homemade vegetarian food with its preparation time, safe-consumption deadline and pickup details.</p></article><article class="step"><span>02</span><div class="step-icon">↗</div><h3>Connect nearby</h3><p>Verified NGOs and volunteers can view suitable listings and request a pickup.</p></article><article class="step"><span>03</span><div class="step-icon">♡</div><h3>Pass kindness on</h3><p>Coordinate collection and help good food reach people who need it.</p></article></div>
</section>
<section class="section section-soft"><div class="wrap"><div class="section-heading"><div><span class="eyebrow">From our community</span><h2>Recently shared <em>food.</em></h2></div><a class="text-link" href="find-food.php">Explore all listings →</a></div>
 <div class="food-grid"><?php if (!$recent): ?><div class="empty-state">No food listings yet. Be the first to share a meal.</div><?php endif; ?>
 <?php foreach ($recent as $item): ?><article class="food-card"><div class="food-image"><?php if ($item['image_path']): ?><img src="<?= e($item['image_path']) ?>" alt="<?= e($item['food_name']) ?>"><?php else: ?><div class="food-placeholder">🥗</div><?php endif; ?><span class="pill"><?= e(food_status($item['safe_until'])) ?></span></div><div class="food-info"><div class="food-meta">VEGETARIAN · <?= e($item['area']) ?></div><h3><?= e($item['food_name']) ?></h3><p><?= e($item['quantity']) ?> portions · Prepared <?= e(date('d M, g:i a', strtotime($item['prepared_at']))) ?></p><a class="text-link" href="find-food.php">View details →</a></div></article><?php endforeach; ?></div>
</div></section>
<section class="closing wrap"><div><span class="eyebrow">A little extra can mean a lot</span><h2>Small act.<br><em>Big impact.</em></h2><p>Make sharing surplus food a simple part of everyday life.</p></div><a class="btn btn-coral" href="register.php">Join the community →</a></section>
<?php require 'includes/footer.php'; ?>
