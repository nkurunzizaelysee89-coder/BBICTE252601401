<?php
require 'includes/db_connect.php';
$page_title = "Our Menu";
$active = "menu.php";

// Get every menu item, grouped by category in the order we want to show them.
$items = $conn->query("SELECT * FROM menu_items ORDER BY FIELD(category,'Starters','Main Dishes','Desserts','Drinks'), item_name");
$cats  = $conn->query("SELECT DISTINCT category FROM menu_items ORDER BY category");
require 'includes/header.php';
?>
<section class="section">
    <h1>Our Menu</h1>
    <div class="menu-tools">
        <input type="search" id="menuSearch" placeholder="Search for a dish..." aria-label="Search menu">
        <div class="filters">
            <button class="filter-btn active" data-category="all">All</button>
            <?php while ($c = $cats->fetch_assoc()): ?>
                <button class="filter-btn" data-category="<?= e($c['category']) ?>"><?= e($c['category']) ?></button>
            <?php endwhile; ?>
        </div>
    </div>

    <div class="grid" id="menuGrid">
        <?php while ($row = $items->fetch_assoc()): ?>
            <article class="card menu-card" data-category="<?= e($row['category']) ?>"
                     data-name="<?= e(strtolower($row['item_name'] . ' ' . $row['description'])) ?>">
                <img src="images/<?= e($row['image']) ?>" alt="<?= e($row['item_name']) ?>">
                <div class="card-body">
                    <span class="tag"><?= e($row['category']) ?></span>
                    <h3><?= e($row['item_name']) ?></h3>
                    <p><?= e($row['description']) ?></p>
                    <p class="price"><?= number_format($row['price'], 0) ?> RWF</p>
                </div>
            </article>
        <?php endwhile; ?>
    </div>
    <p id="noResults" class="notice" hidden>No dishes match your search.</p>
</section>
<?php require 'includes/footer.php'; ?>
