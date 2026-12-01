<?php
require_once __DIR__ . "/includes/db_connect.php";
$pageTitle = "Table Reservation | Kivu Ember";
$success = "";
$error = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = trim($_POST["customer_name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $phone = trim($_POST["phone"] ?? "");
    $date = $_POST["reservation_date"] ?? "";
    $time = $_POST["reservation_time"] ?? "";
    $guests = filter_var($_POST["guests"] ?? null, FILTER_VALIDATE_INT);
    $dateObject = DateTime::createFromFormat("Y-m-d", $date);
    $validDate = $dateObject && $dateObject->format("Y-m-d") === $date;
    if ($name === "" || strlen($name) > 100 || !filter_var($email, FILTER_VALIDATE_EMAIL) ||
        strlen($email) > 100 || $phone === "" || strlen($phone) > 20 ||
        !$validDate || $date < date("Y-m-d") || !preg_match("/^\d{2}:\d{2}$/", $time) ||
        !$guests || $guests < 1 || $guests > 20) {
        $error = "Please check all fields. Use a valid email, a future date and a guest count between 1 and 20.";
    } else {
        try {
            $stmt = $pdo->prepare("INSERT INTO reservations (customer_name, email, phone, reservation_date, reservation_time, guests) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->execute([$name, $email, $phone, $date, $time, $guests]);
            $success = "Thank you, " . htmlspecialchars($name) . ". Your reservation request has been received.";
            $_POST = [];
        } catch (PDOException $e) {
            error_log("Reservation insert failed: " . $e->getMessage());
            $error = "We could not save your reservation. Please try again.";
        }
    }
}
include __DIR__ . "/includes/header.php";
?>
<section class="page-hero"><div class="container"><p class="eyebrow">SAVE YOUR SEAT</p><h1>Book a table</h1><p>Tell us when you would like to visit. We look forward to welcoming you.</p></div></section>
<section class="section container form-section">
  <div class="form-aside"><p class="eyebrow">PLAN YOUR VISIT</p><h2>Good times<br><em>start here.</em></h2><p>For groups larger than 20, please contact us directly so our team can assist.</p><p><b>Phone:</b> +250 788 123 456</p><p><b>Email:</b> hello@kivuember.rw</p></div>
  <form class="form-card" method="post" action="reservation.php" id="reservationForm">
    <?php if ($success): ?><div class="alert success"><?= $success ?></div><?php endif; ?>
    <?php if ($error): ?><div class="alert error"><?= htmlspecialchars($error) ?></div><?php endif; ?>
    <div class="form-grid">
      <label>Full name<input name="customer_name" maxlength="100" required value="<?= htmlspecialchars($_POST["customer_name"] ?? "") ?>"></label>
      <label>Email address<input type="email" name="email" maxlength="100" required value="<?= htmlspecialchars($_POST["email"] ?? "") ?>"></label>
      <label>Telephone number<input type="tel" name="phone" maxlength="20" required value="<?= htmlspecialchars($_POST["phone"] ?? "") ?>"></label>
      <label>Number of guests<select name="guests" required><?php for ($i=1;$i<=20;$i++): ?><option value="<?= $i ?>" <?= (($_POST["guests"] ?? "2") == $i) ? "selected" : "" ?>><?= $i ?> <?= $i===1?"guest":"guests" ?></option><?php endfor; ?></select></label>
      <label>Reservation date<input type="date" name="reservation_date" min="<?= date("Y-m-d") ?>" required value="<?= htmlspecialchars($_POST["reservation_date"] ?? "") ?>"></label>
      <label>Reservation time<input type="time" name="reservation_time" required value="<?= htmlspecialchars($_POST["reservation_time"] ?? "") ?>"></label>
    </div>
    <button class="btn btn-primary full-width" type="submit">Send reservation request</button>
    <p class="form-note">Your request will be stored securely. Our team may contact you to confirm availability.</p>
  </form>
</section>
<?php include __DIR__ . "/includes/footer.php"; ?>