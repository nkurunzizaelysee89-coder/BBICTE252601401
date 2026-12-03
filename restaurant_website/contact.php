<?php
require 'includes/db_connect.php';
$page_title = "Contact Us";
$active = "contact.php";

$errors = [];
$success = false;
$name = $email = $subject = $message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name    = trim($_POST['customer_name'] ?? '');
    $email   = trim($_POST['email'] ?? '');
    $subject = trim($_POST['subject'] ?? '');
    $message = trim($_POST['message'] ?? '');

    if (strlen($name) < 3 || strlen($name) > 100) {
        $errors[] = "Please enter your name (3 to 100 characters).";
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Please enter a valid email address.";
    }
    if ($subject === '' || strlen($subject) > 150) {
        $errors[] = "Please enter a subject (up to 150 characters).";
    }
    if (strlen($message) < 10) {
        $errors[] = "Your message should be at least 10 characters long.";
    }

    if (!$errors) {
        $stmt = $conn->prepare("INSERT INTO messages (customer_name, email, subject, message) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $name, $email, $subject, $message);
        if ($stmt->execute()) {
            $success = true;
            $name = $email = $subject = $message = "";
        } else {
            $errors[] = "Your message could not be saved. Please try again.";
        }
        $stmt->close();
    }
}
require 'includes/header.php';
?>
<section class="section narrow">
    <h1>Contact us</h1>

    <div class="contact-info">
        <p><strong>Address:</strong> KG 11 Ave, Kimihurura, Kigali, Rwanda</p>
        <p><strong>Telephone:</strong> +250 788 000 000</p>
        <p><strong>Email:</strong> hello@savannabites.rw</p>
    </div>

    <?php if ($success): ?>
        <div class="alert success">Thank you for your message. We will reply as soon as we can.</div>
    <?php endif; ?>
    <?php if ($errors): ?>
        <div class="alert error">
            <ul><?php foreach ($errors as $err): ?><li><?= e($err) ?></li><?php endforeach; ?></ul>
        </div>
    <?php endif; ?>

    <form method="post" action="contact.php" class="form validate-form" novalidate>
        <label for="customer_name">Your name</label>
        <input type="text" id="customer_name" name="customer_name" value="<?= e($name) ?>" required>

        <label for="email">Email address</label>
        <input type="email" id="email" name="email" value="<?= e($email) ?>" required>

        <label for="subject">Subject</label>
        <input type="text" id="subject" name="subject" value="<?= e($subject) ?>" required>

        <label for="message">Message</label>
        <textarea id="message" name="message" rows="5" required><?= e($message) ?></textarea>

        <button type="submit" class="btn">Send message</button>
    </form>
</section>
<?php require 'includes/footer.php'; ?>
