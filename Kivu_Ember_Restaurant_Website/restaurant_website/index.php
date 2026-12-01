<?php
require_once __DIR__ . "/includes/db_connect.php";
$pageTitle = "Home | Kivu Ember";
$featured = $pdo->query("SELECT id, item_name, description, price, image FROM menu_items ORDER BY id DESC LIMIT 3")->fetchAll();
include __DIR__ . "/includes/header.php";
?>
<section class="hero">
  <div class="container hero-content">
    <p class="eyebrow">GOOD FOOD • GOOD MOOD</p>
    <h1>A little taste of<br><em>something wonderful.</em></h1>
    <p>Discover fresh ingredients, bold flavours and warm Kigali hospitality at Kivu Ember.</p>
    <div class="hero-actions"><a class="btn btn-primary" href="menu.php">Explore our menu</a><a class="btn btn-outline" href="reservation.php">Book a table</a></div>
  </div>
</section>
<section class="section container intro-row">
  <div><p class="eyebrow">WELCOME TO KIVU EMBER</p><h2>Made with care.<br><em>Served with joy.</em></h2></div>
  <p class="lead">We bring people together around satisfying meals prepared with fresh ingredients. Whether it is a quick lunch, a family dinner or a special celebration, there is always a seat waiting for you.</p>
</section>
<section class="section soft-bg"><div class="container">
  <div class="section-heading"><div><p class="eyebrow">A FEW FAVOURITES</p><h2>Popular on our table</h2></div><a class="text-link" href="menu.php">View full menu →</a></div>
  <div class="cards">
  <?php foreach ($featured as $item): ?>
    <article class="food-card">
      <img src="<?= htmlspecialchars($item["image"]) ?>" alt="<?= htmlspecialchars($item["item_name"]) ?>" onerror="this.src='images/meal-placeholder.svg'">
      <div class="food-card-body"><h3><?= htmlspecialchars($item["item_name"]) ?></h3><p><?= htmlspecialchars($item["description"]) ?></p><strong><?= number_format((float)$item["price"], 0) ?> RWF</strong></div>
    </article>
  <?php endforeach; ?>
  <?php if (!$featured): ?><p>Our featured dishes will appear here soon.</p><?php endif; ?>
  </div>
</div></section>
<section class="cta-band container"><div><p class="eyebrow">YOUR TABLE IS WAITING</p><h2>Make time for a good meal.</h2></div><a class="btn btn-light" href="reservation.php">Reserve now</a></section>
<?php include __DIR__ . "/includes/footer.php"; ?>