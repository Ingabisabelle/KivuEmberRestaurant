<?php
require_once __DIR__ . "/includes/db_connect.php";
$pageTitle = "Our Menu | Kivu Ember";
$items = $pdo->query("SELECT id, item_name, category, description, price, image FROM menu_items ORDER BY category, item_name")->fetchAll();
$categories = array_values(array_unique(array_column($items, "category")));
include __DIR__ . "/includes/header.php";
?>
<section class="page-hero"><div class="container"><p class="eyebrow">FRESH FROM OUR KITCHEN</p><h1>Our Menu</h1><p>Find a new favourite, from comforting classics to fresh, flavourful plates.</p></div></section>
<section class="section container">
  <div class="menu-tools"><label class="search-box">⌕ <input id="menuSearch" type="search" placeholder="Search dishes..." aria-label="Search menu items"></label>
    <div class="filter-row"><button class="filter-btn active" data-filter="all">All</button>
    <?php foreach ($categories as $category): ?><button class="filter-btn" data-filter="<?= htmlspecialchars(strtolower($category)) ?>"><?= htmlspecialchars($category) ?></button><?php endforeach; ?></div>
  </div>
  <div class="menu-grid" id="menuGrid">
  <?php foreach ($items as $item): ?>
    <article class="food-card menu-item" data-category="<?= htmlspecialchars(strtolower($item["category"])) ?>" data-name="<?= htmlspecialchars(strtolower($item["item_name"])) ?>">
      <img src="<?= htmlspecialchars($item["image"]) ?>" alt="<?= htmlspecialchars($item["item_name"]) ?>" onerror="this.src='images/meal-placeholder.svg'">
      <div class="food-card-body"><span class="category-tag"><?= htmlspecialchars($item["category"]) ?></span><h3><?= htmlspecialchars($item["item_name"]) ?></h3><p><?= htmlspecialchars($item["description"]) ?></p><strong><?= number_format((float)$item["price"], 0) ?> RWF</strong></div>
    </article>
  <?php endforeach; ?>
  </div>
  <p id="noResults" class="notice" hidden>No dishes match your search. Try another name or category.</p>
</section>
<?php include __DIR__ . "/includes/footer.php"; ?>