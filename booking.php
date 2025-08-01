<?php 
include("db/db.php");

$errors = [];
$success = false;

// Get resort info from POST   
$resort_id = isset($_POST['resort_id']) ? (int)$_POST['resort_id'] : 0;
$resort_name = 'Selected Resort';

if ($resort_id > 0) {
  $res = $conn->query("SELECT name FROM resorts WHERE id = $resort_id LIMIT 1");
  if ($res && $res->num_rows > 0) {
    $data = $res->fetch_assoc();
    $resort_name = $data['name'];
  }
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_booking'])) {
  $name     = trim($_POST['name']);
  $phone    = trim($_POST['phone']);
  $persons  = (int)$_POST['persons'];
  $checkin  = $_POST['checkin_date'] ?? '';
  $checkout = $_POST['checkout_date'] ?? '';

  if (empty($name)) $errors[] = "Name is required.";
  if (empty($phone)) $errors[] = "Phone number is required.";
  elseif (!preg_match("/^[0-9]{10}$/", $phone)) $errors[] = "Phone number must be 10 digits.";
  if ($persons <= 0) $errors[] = "Please select number of persons.";
  if (empty($checkin)) $errors[] = "Check-in date is required.";
  if (empty($checkout)) $errors[] = "Check-out date is required.";

  if (empty($errors)) {
    $stmt = $conn->prepare("INSERT INTO resort_booking (resort_id, name, phone, persons, checkin_date, checkout_date) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ississ", $resort_id, $name, $phone, $persons, $checkin, $checkout);
    $stmt->execute();

    // Email
    $to = "tadobaonestepsolution@gmail.in";
    $to ="vaibhavdanao07@gmail.com";
    $subject = "New Resort Booking";
    $message = "Name: $name\nPhone: $phone\nResort: $resort_name\nPersons: $persons\nCheck-in: $checkin\nCheck-out: $checkout";
    $headers = "From: noreply@yourdomain.com";

    mail($to, $subject, $message, $headers);

    $success = true;
  }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Resort Booking</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background: #f4f4f4;
      padding-top: 50px;
    }
    .modal-content {
      border-radius: 10px;
    }
    .modal-header {
      border-bottom: none;
    }
    .modal-body {
      padding: 30px;
    }
    .form-control::placeholder {
      color: #888;
    }
    .modal-title {
      font-weight: bold;
      font-size: 1.5rem;
    }
    .btn-close {
      font-size: 1.5rem;
      color: #000;
    }
  </style>
</head>
<body>

<!-- Button to open the modal -->
<a href="javascript:void(0)" class="btn btn-success btn-book" data-bs-toggle="modal" data-bs-target="#bookingModal">Book Now</a>

<!-- Modal -->
<div class="modal fade" id="bookingModal" tabindex="-1" aria-labelledby="bookingModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="bookingModalLabel">Book Now <span style="color:red;">Limited Seats available..!</span></h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <!-- Booking Form -->
        <?php if ($success): ?>
          <div class="alert alert-success">Booking submitted successfully!</div>
        <?php endif; ?>

        <?php if (!empty($errors)): ?>
          <div class="alert alert-danger">
            <ul class="mb-0">
              <?php foreach ($errors as $error): ?>
                <li><?= htmlspecialchars($error) ?></li>
              <?php endforeach; ?>
            </ul>
          </div>
        <?php endif; ?>

        <form method="POST" action="">
  <input type="hidden" name="resort_id" value="<?= $resort_id ?>">

  <div class="mb-3">
    <input type="text" name="name" id="name" class="form-control" placeholder="Enter your name" required>
  </div>

  <div class="mb-3">
    <input type="tel" name="phone" id="phone" class="form-control" pattern="[0-9]{10}" placeholder="Enter your phone number" required>
  </div>

  <div class="mb-3">
    <select name="persons" id="persons" class="form-control" required>
      <option value="">Number of Persons</option>
      <?php for ($i = 1; $i <= 10; $i++) echo "<option value='$i'>$i</option>"; ?>
    </select>
  </div>

  <div class="mb-3">
    <label>Check In </label>
    <input type="date" name="checkin_date" id="checkin_date" class="form-control" placeholder="Check-in Date" required>
  </div>

  <div class="mb-3">
    <label> Check In</lable>
    <input type="date" name="checkout_date" id="checkout_date" class="form-control" placeholder="Check-out Date" required>
  </div>

  <button type="submit" name="submit_booking" class="btn btn-success w-100">Submit Booking</button>
</form>

      </div>
    </div>
  </div>
</div>

<!-- Bootstrap JS, Popper.js, and jQuery (needed for modal functionality) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
