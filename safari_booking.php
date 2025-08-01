<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
?>


<?php


// --- Handle form submission ---
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // DB connection (update with your real credentials)
    
    // Get and sanitize
    $name    = htmlspecialchars($_POST['name'] ?? '', ENT_QUOTES, 'UTF-8');
    $phone   = htmlspecialchars($_POST['phone'] ?? '', ENT_QUOTES, 'UTF-8');
    $persons = (int)($_POST['persons'] ?? 1);

    // Save to DB
    $stmt = $conn->prepare("INSERT INTO safari_bookings (name, phone, persons) VALUES (?, ?, ?)");
    $stmt->bind_param("ssi", $name, $phone, $persons);
    $stmt->execute();

    // Send Email
    $to = "tadobaonestepsolution@gmail.in";
    $to ="vaibhavdanao07@gmail.com";
    $subject = "New Safari Booking";
    $message = "Name: $name\nPhone: $phone\nNumber of Persons: $persons";
    $headers = "From: noreply@yourdomain.com";

    mail($to, $subject, $message, $headers);

    echo "<script>alert('Booking submitted successfully!'); window.location.href=window.location.href;</script>";
    exit();
}
?>

<!-- ✅ Safari Form Modal -->
<div id="safariFormModal" style="
  display: none;
  position: fixed;
  top: 0; left: 0; right: 0; bottom: 0;
  background: rgba(0, 0, 0, 0.7);
  z-index: 9999;
  justify-content: center;
  align-items: center;
">
  <div style="
    background: white;
    padding: 2rem;
    border-radius: 10px;
    width: 100%;
    max-width: 400px;
    position: relative;
    box-shadow: 0 5px 15px rgba(0,0,0,0.3);
  ">
    <!-- ❌ Close Button -->
    <button onclick="closeSafariForm()" style="
      position: absolute;
      top: 10px;
      right: 15px;
      background: transparent;
      border: none;
      font-size: 1.5rem;
      cursor: pointer;
    ">&times;</button>

    <form method="post">
      <h4 class="mb-3 text-center">Book Safari with Us</h4>

      <label>Name:</label>
      <input type="text" name="name" required class="form-control mb-2">

      <label>Phone Number:</label>
      <input type="tel" name="phone" pattern="[0-9]{10}" required class="form-control mb-2">

      <label>Number of Persons:</label>
      <select name="persons" required class="form-control mb-3">
        <?php for ($i = 1; $i <= 10; $i++) echo "<option>$i</option>"; ?>
      </select>

      <button type="submit" class="btn btn-success w-100">Submit</button>
    </form>
  </div>
</div>

<!-- ✅ Script to control modal -->
<script>
  function openSafariForm() {
    document.getElementById('safariFormModal').style.display = 'flex';
  }
  function closeSafariForm() {
    document.getElementById('safariFormModal').style.display = 'none';
  }
</script>
