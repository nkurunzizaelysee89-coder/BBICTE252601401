<?php
require 'includes/db_connect.php';
$page_title = "Home";
$active = "index.php";

// Featured meals: the first three items from the database.
$featured = $conn->query("SELECT * FROM menu_items ORDER BY id LIMIT 3");
require 'includes/header.php';
?>
<section class="hero">
    <div class="hero-text">
        <h1>Welcome to Savanna Bites</h1>
        <p>Fresh, honest Rwandan food made from local ingredients. Come hungry, leave happy.</p>
        <a class="btn" href="reservation.php">Book a table</a>
        <a class="btn btn-outline" href="menu.php">See the menu</a>
    </div>
</section>

<section class="section narrow">
    <h2>A kitchen with a story</h2>
    <p>Savanna Bites serves the dishes we grew up with: charcoal brochettes, slow-cooked isombe and
    fresh juices pressed to order. Our team buys vegetables and fish from nearby farmers and
    markets every morning, so what reaches your plate is as fresh as we can make it.</p>
</section>

<section class="section">
    <h2>Featured meals</h2>
    <div class="grid">
        <?php while ($row = $featured->fetch_assoc()): ?>
            <article class="card">
                <img src="images/<?= e($row['image']) ?>" alt="<?= e($row['item_name']) ?>">
                <div class="card-body">
                    <h3><?= e($row['item_name']) ?></h3>
                    <p><?= e($row['description']) ?></p>
                    <p class="price"><?= number_format($row['price'], 0) ?> RWF</p>
                </div>
            </article>
        <?php endwhile; ?>
    </div>
</section>
<?php require 'includes/footer.php'; ?>
