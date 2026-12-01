<?php
require_once __DIR__ . "/includes/db_connect.php";
$pageTitle = "Contact Us | Kivu Ember";
$success = "";
$error = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = trim($_POST["customer_name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $subject = trim($_POST["subject"] ?? "");
    $message = trim($_POST["message"] ?? "");
    if ($name === "" || strlen($name) > 100 || !filter_var($email, FILTER_VALIDATE_EMAIL) ||
        strlen($email) > 100 || $subject === "" || strlen($subject) > 150 ||
        $message === "" || strlen($message) > 5000) {
        $error = "Please complete every field with valid information.";
    } else {
        try {
            $stmt = $pdo->prepare("INSERT INTO messages (customer_name, email, subject, message) VALUES (?, ?, ?, ?)");
            $stmt->execute([$name, $email, $subject, $message]);
            $success = "Thank you for contacting Kivu Ember. Your message has been received.";
            $_POST = [];
        } catch (PDOException $e) {
            error_log("Contact message insert failed: " . $e->getMessage());
            $error = "Your message could not be saved. Please try again.";
        }
    }
}
include __DIR__ . "/includes/header.php";
?>
<section class="page-hero"><div class="container"><p class="eyebrow">WE WOULD LOVE TO HEAR FROM YOU</p><h1>Get in touch</h1><p>Questions, feedback or a special request? Send our team a message.</p></div></section>
<section class="section container contact-grid">
  <div class="contact-details"><p class="eyebrow">FIND US</p><h2>Let's talk<br><em>over good food.</em></h2>
    <div class="contact-detail"><b>Address</b><span>KG 9 Avenue, Kigali, Rwanda</span></div>
    <div class="contact-detail"><b>Telephone</b><span>+250 788 123 456</span></div>
    <div class="contact-detail"><b>Email</b><span>hello@kivuember.rw</span></div>
    <div class="contact-detail"><b>Opening hours</b><span>Daily, from 9:00 AM (see About Us for details)</span></div>
  </div>
  <form class="form-card" method="post" action="contact.php" id="contactForm">
    <?php if ($success): ?><div class="alert success"><?= htmlspecialchars($success) ?></div><?php endif; ?>
    <?php if ($error): ?><div class="alert error"><?= htmlspecialchars($error) ?></div><?php endif; ?>
    <label>Your name<input name="customer_name" maxlength="100" required value="<?= htmlspecialchars($_POST["customer_name"] ?? "") ?>"></label>
    <label>Email address<input type="email" name="email" maxlength="100" required value="<?= htmlspecialchars($_POST["email"] ?? "") ?>"></label>
    <label>Subject<input name="subject" maxlength="150" required value="<?= htmlspecialchars($_POST["subject"] ?? "") ?>"></label>
    <label>Your message<textarea name="message" rows="5" maxlength="5000" required><?= htmlspecialchars($_POST["message"] ?? "") ?></textarea></label>
    <button class="btn btn-primary full-width" type="submit">Send message</button>
  </form>
</section>
<?php include __DIR__ . "/includes/footer.php"; ?>