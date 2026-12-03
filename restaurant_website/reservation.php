<?php
require 'includes/db_connect.php';
$page_title = "Table Reservation";
$active = "reservation.php";

$errors = [];
$success = false;
$name = $email = $phone = $date = $time = $guests = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // 1. Read and clean the input
    $name   = trim($_POST['customer_name'] ?? '');
    $email  = trim($_POST['email'] ?? '');
    $phone  = trim($_POST['phone'] ?? '');
    $date   = $_POST['reservation_date'] ?? '';
    $time   = $_POST['reservation_time'] ?? '';
    $guests = $_POST['guests'] ?? '';

    // 2. Validate on the server (JavaScript can be bypassed, so PHP must check too)
    if (strlen($name) < 3 || strlen($name) > 100) {
        $errors[] = "Please enter your full name (3 to 100 characters).";
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Please enter a valid email address.";
    }
    if (!preg_match('/^\+?[0-9 ]{9,15}$/', $phone)) {
        $errors[] = "Please enter a valid phone number, for example 0788 000 000.";
    }
    $d = DateTime::createFromFormat('Y-m-d', $date);
    if (!$d || $d->format('Y-m-d') !== $date) {
        $errors[] = "Please choose a reservation date.";
    } elseif ($date < date('Y-m-d')) {
        $errors[] = "The reservation date cannot be in the past.";
    }
    if (!preg_match('/^\d{2}:\d{2}$/', $time) || $time < '09:00' || $time > '22:00') {
        $errors[] = "Please choose a time between 09:00 and 22:00.";
    }
    if (!ctype_digit((string)$guests) || (int)$guests < 1 || (int)$guests > 20) {
        $errors[] = "Number of guests must be between 1 and 20.";
    }

    // 3. Save with a prepared statement (protects against SQL injection)
    if (!$errors) {
        $stmt = $conn->prepare(
            "INSERT INTO reservations (customer_name, email, phone, reservation_date, reservation_time, guests)
             VALUES (?, ?, ?, ?, ?, ?)"
        );
        $g = (int)$guests;
        $stmt->bind_param("sssssi", $name, $email, $phone, $date, $time, $g);
        if ($stmt->execute()) {
            $success = true;
            $name = $email = $phone = $date = $time = $guests = "";
        } else {
            $errors[] = "Something went wrong while saving. Please try again.";
        }
        $stmt->close();
    }
}
require 'includes/header.php';
?>
<section class="section narrow">
    <h1>Reserve a table</h1>

    <?php if ($success): ?>
        <div class="alert success">Thank you! Your reservation has been received. We look forward to seeing you.</div>
    <?php endif; ?>
    <?php if ($errors): ?>
        <div class="alert error">
            <ul><?php foreach ($errors as $err): ?><li><?= e($err) ?></li><?php endforeach; ?></ul>
        </div>
    <?php endif; ?>

    <form method="post" action="reservation.php" class="form validate-form" novalidate>
        <label for="customer_name">Full name</label>
        <input type="text" id="customer_name" name="customer_name" value="<?= e($name) ?>" required>

        <label for="email">Email address</label>
        <input type="email" id="email" name="email" value="<?= e($email) ?>" required>

        <label for="phone">Telephone number</label>
        <input type="tel" id="phone" name="phone" value="<?= e($phone) ?>" required>

        <div class="form-row">
            <div>
                <label for="reservation_date">Date</label>
                <input type="date" id="reservation_date" name="reservation_date" value="<?= e($date) ?>" required>
            </div>
            <div>
                <label for="reservation_time">Time</label>
                <input type="time" id="reservation_time" name="reservation_time" value="<?= e($time) ?>" min="09:00" max="22:00" required>
            </div>
            <div>
                <label for="guests">Guests</label>
                <input type="number" id="guests" name="guests" min="1" max="20" value="<?= e($guests) ?>" required>
            </div>
        </div>
        <button type="submit" class="btn">Book table</button>
    </form>
</section>
<?php require 'includes/footer.php'; ?>
