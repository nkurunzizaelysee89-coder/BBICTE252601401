<?php
$page_title = "About Us";
$active = "about.php";
require 'includes/header.php';
?>
<section class="section narrow">
    <h1>About Savanna Bites</h1>

    <h2>Our history</h2>
    <p>Savanna Bites began in 2018 as a small lunch counter in Kimihurura, run by two cousins who
    wanted to sell the food their grandmothers cooked. Word spread quickly, and in 2021 we moved
    into our current dining room, with space for families, friends and office lunches.</p>

    <div class="two-col">
        <div>
            <h2>Our mission</h2>
            <p>To serve fresh, affordable Rwandan food and make every guest feel at home.</p>
        </div>
        <div>
            <h2>Our vision</h2>
            <p>To be the first place people in Kigali think of when they want a good local meal.</p>
        </div>
    </div>

    <h2>What we offer</h2>
    <ul class="plain-list">
        <li>Dine-in lunch and dinner</li>
        <li>Table reservations for groups of up to 20 people</li>
        <li>Takeaway orders</li>
        <li>Catering for small events and meetings</li>
    </ul>

    <h2>Photographs</h2>
    <div class="grid photos">
        <img src="images/dining-room.svg" alt="Our dining room">
        <img src="images/kitchen.svg" alt="Our kitchen team at work">
        <img src="images/terrace.svg" alt="The outdoor terrace">
    </div>

    <h2>Opening hours</h2>
    <table class="hours">
        <tr><th>Day</th><th>Opens</th><th>Closes</th></tr>
        <tr><td>Monday &ndash; Friday</td><td>10:00</td><td>22:00</td></tr>
        <tr><td>Saturday &ndash; Sunday</td><td>09:00</td><td>23:00</td></tr>
    </table>
</section>
<?php require 'includes/footer.php'; ?>
