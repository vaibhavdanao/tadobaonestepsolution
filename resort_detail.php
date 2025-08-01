<?php
include("db/db.php");

$resortId = $_GET['id'] ?? null;

if ($resortId) {
  $resortQuery = mysqli_query($conn, "SELECT * FROM resorts WHERE id = $resortId");
  $resort = mysqli_fetch_assoc($resortQuery);

  $amenityQuery = mysqli_query($conn, "SELECT * FROM amenity WHERE resort_id = $resortId");
  $amenity = mysqli_fetch_assoc($amenityQuery);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?php echo $resort ? htmlspecialchars($resort['name']) : 'Resort Not Found'; ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
  <style>
    body {
      font-family: 'Inter', sans-serif;
      background-color: #f8f9fa;
      color: #333;
    }
    .hero {
      background: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)),
                  url('images/<?php echo pathinfo($resort['image_url'] ?? '', PATHINFO_FILENAME); ?>.webp') center/cover no-repeat;
      color: white;
      padding: 100px 20px;
      text-align: center;
    }
    .hero h1 {
      font-size: 2.5rem;
      font-weight: 700;
    }
    .hero p {
      font-size: 1.2rem;
    }
    .stay-type {
      font-size: 1rem;
      background-color: #fff3cd;
      padding: 10px 15px;
      border-left: 5px solid #ffc107;
      border-radius: 4px;
      margin-bottom: 25px;
    }
    .amenities {
      background: #fff;
      padding: 25px;
      border-radius: 10px;
      box-shadow: 0 0 10px rgba(0,0,0,0.08);
    }
    .amenity-icon {
      font-size: 1.5rem;
      margin-right: 10px;
    }
    .gallery img {
      width: 100%;
      height: auto;
      border-radius: 12px;
    }
    .section-title {
      font-size: 1.75rem;
      margin-top: 40px;
      font-weight: 600;
      border-bottom: 2px solid #ccc;
      padding-bottom: 10px;
    }
    .booking-section {
      background: #e9f7ef;
      padding: 40px;
      text-align: center;
      border-radius: 12px;
      margin-top: 50px;
    }
    .btn-book {
      font-size: 1.25rem;
      padding: 10px 30px;
    }
  </style>
</head>
<body>

<?php include("navigation.php"); ?>

<?php if ($resort): ?>

  <!-- Hero -->
  <section class="hero">
    <h1><?php echo htmlspecialchars($resort['name']); ?></h1>
    
  </section>

  <div class="container py-5">

    <!-- Stay Type -->
    <div class="stay-type">
      <strong>Stay Type:</strong> <?php echo htmlspecialchars($resort['stay_type'] ?? 'N/A'); ?>
    </div>

    <!-- Resort Description -->
    <div class="row mb-4 align-items-center">
      <div class="col-md-6">
        <h2 class="section-title">About the Resort</h2>
        <p><strong>Price:</strong> ₹<?php echo number_format($resort['price']); ?></p>
        <p><?php echo nl2br(htmlspecialchars($resort['description'] ?? 'No description available.')); ?></p>
      </div>
    </div>

    <!-- Amenities -->
    <?php if ($amenity): ?>
      <div class="amenities mb-5">
        <h2 class="section-title">Amenities</h2>
        <div class="row row-cols-2 row-cols-md-3 g-3">
          <?php
          $amenityList = [
            "wifi" => "Wi-Fi",
            "parking" => "Parking",
            "pool" => "Swimming Pool",
            "gym" => "Gym",
            "spa" => "Spa",
            "restaurant" => "Restaurant",
            "bar" => "Bar",
            "air_conditioning" => "Air Conditioning",
            "pet_friendly" => "Pet Friendly"
          ];

          foreach ($amenityList as $key => $label) {
            if (isset($amenity[$key])) {
              $icon = $amenity[$key] ? '✅' : '❌';
              echo '<div class="col"><span class="amenity-icon">' . $icon . '</span>' . $label . '</div>';
            }
          }
          ?>
        </div>
        <?php if (!empty($amenity['description'])): ?>
          <p class="mt-3"><strong>Note:</strong> <?php echo htmlspecialchars($amenity['description']); ?></p>
        <?php endif; ?>
      </div>
    <?php endif; ?>

    <!-- Image Gallery -->
    <?php if ($amenity && ($amenity['image1'] || $amenity['image2'] || $amenity['image3'])): ?>
      <h2 class="section-title">Gallery</h2>
      <div class="row g-4">
        <?php
        for ($i = 1; $i <= 3; $i++) {
          $imgKey = 'image' . $i;
          if (!empty($amenity[$imgKey])) {
            echo '<div class="col-md-4 col-12"><img src="images/' . $amenity[$imgKey] . '" class="img-fluid shadow-sm"></div>';
          }
        }
        ?>
      </div>
    <?php endif; ?>

    <!-- Booking -->
    <div class="booking-section">
      <h2>Ready to Book?</h2>
      <p>Don't wait! Book <strong><?php echo htmlspecialchars($resort['name']); ?></strong> today and enjoy a memorable stay.</p>
      <?php include("booking.php")?>
    </div>

    <div class="text-center mt-4">
      <a href="index.php" class="btn btn-outline-secondary">← Back to Resorts</a>
    </div>
  </div>

<?php else: ?>
  <div class="container py-5 text-center">
    <p class="text-danger">Sorry, the resort you're looking for doesn't exist.</p>
    <a href="index.php" class="btn btn-secondary">Back to Resorts</a>
  </div>
<?php endif; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
