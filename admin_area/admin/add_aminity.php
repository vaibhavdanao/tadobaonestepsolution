<?php
include("../../db/db.php");

$message = "";
$resort_id = $_GET['resort_id'] ?? ($_POST['resort_id'] ?? '');
$existingAmenity = null;

// Check if amenity exists for resort
if ($resort_id) {
    $check = mysqli_query($conn, "SELECT * FROM amenity WHERE resort_id = '$resort_id'");
    if (mysqli_num_rows($check) > 0) {
        $existingAmenity = mysqli_fetch_assoc($check);
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $description = $_POST['description'] ?? '';

    // Amenities
    $wifi = isset($_POST['wifi']) ? 1 : 0;
    $parking = isset($_POST['parking']) ? 1 : 0;
    $pool = isset($_POST['pool']) ? 1 : 0;
    $gym = isset($_POST['gym']) ? 1 : 0;
    $spa = isset($_POST['spa']) ? 1 : 0;
    $restaurant = isset($_POST['restaurant']) ? 1 : 0;
    $bar = isset($_POST['bar']) ? 1 : 0;
    $air_conditioning = isset($_POST['air_conditioning']) ? 1 : 0;
    $pet_friendly = isset($_POST['pet_friendly']) ? 1 : 0;

    // Image uploads
    $imageNames = [];
    for ($i = 1; $i <= 3; $i++) {
        $key = 'image' . $i;
        if (isset($_FILES[$key]) && $_FILES[$key]['error'] === UPLOAD_ERR_OK) {
            $fileTmpPath = $_FILES[$key]['tmp_name'];
            $fileName = basename($_FILES[$key]['name']);
            $targetPath = '../../images/' . $fileName;

            if (move_uploaded_file($fileTmpPath, $targetPath)) {
                $imageNames[$key] = $fileName;
            } else {
                $imageNames[$key] = $existingAmenity[$key] ?? null;
            }
        } else {
            $imageNames[$key] = $existingAmenity[$key] ?? null;
        }
    }

    if ($existingAmenity) {
        // UPDATE
        $query = "UPDATE amenity SET
            wifi='$wifi', parking='$parking', pool='$pool', gym='$gym', spa='$spa',
            restaurant='$restaurant', bar='$bar', air_conditioning='$air_conditioning', pet_friendly='$pet_friendly',
            description='$description', 
            image1='{$imageNames['image1']}', image2='{$imageNames['image2']}', image3='{$imageNames['image3']}'
            WHERE resort_id='$resort_id'";
        $message = mysqli_query($conn, $query) ? "Amenity updated successfully!" : "Error updating: " . mysqli_error($conn);
    } else {
        // INSERT
        $query = "INSERT INTO amenity (
            resort_id, wifi, parking, pool, gym, spa, restaurant, bar, air_conditioning, pet_friendly,
            description, image1, image2, image3
        ) VALUES (
            '$resort_id', '$wifi', '$parking', '$pool', '$gym', '$spa', '$restaurant', '$bar', '$air_conditioning', '$pet_friendly',
            '$description', '{$imageNames['image1']}', '{$imageNames['image2']}', '{$imageNames['image3']}'
        )";
        $message = mysqli_query($conn, $query) ? "Amenity added successfully!" : "Error inserting: " . mysqli_error($conn);
    }
}

$resorts = mysqli_query($conn, "SELECT id, name FROM resorts");
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Add Amenity</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container py-5">
  <h2 class="mb-4"><?php echo $existingAmenity ? 'Update' : 'Add'; ?> Amenities to Resort</h2>

  <?php if (!empty($message)): ?>
    <div class="alert alert-info"><?php echo $message; ?></div>
  <?php endif; ?>

  <form method="POST" enctype="multipart/form-data">
    <div class="mb-3">
      <label for="resort_id" class="form-label">Select Resort</label>
      <select name="resort_id" id="resort_id" class="form-select" required <?php echo $resort_id ? 'disabled' : ''; ?>>
        <option value="">-- Choose Resort --</option>
        <?php while ($row = mysqli_fetch_assoc($resorts)): ?>
          <option value="<?php echo $row['id']; ?>" <?php echo ($resort_id == $row['id']) ? 'selected' : ''; ?>>
            <?php echo htmlspecialchars($row['name']); ?>
          </option>
        <?php endwhile; ?>
      </select>
      <?php if ($resort_id): ?>
        <input type="hidden" name="resort_id" value="<?php echo $resort_id; ?>">
      <?php endif; ?>
    </div>

    <div class="row">
      <?php
      $amenities = [
        'wifi' => 'Wi-Fi',
        'parking' => 'Parking',
        'pool' => 'Swimming Pool',
        'gym' => 'Gym',
        'spa' => 'Spa',
        'restaurant' => 'Restaurant',
        'bar' => 'Bar',
        'air_conditioning' => 'Air Conditioning',
        'pet_friendly' => 'Pet Friendly'
      ];
      foreach ($amenities as $key => $label): ?>
        <div class="col-md-4 mb-2">
          <div class="form-check">
            <input class="form-check-input" type="checkbox" id="<?php echo $key; ?>" name="<?php echo $key; ?>"
              <?php echo ($existingAmenity && $existingAmenity[$key]) ? 'checked' : ''; ?>>
            <label class="form-check-label" for="<?php echo $key; ?>"><?php echo $label; ?></label>
          </div>
        </div>
      <?php endforeach; ?>
    </div>

    <div class="mb-3 mt-3">
      <label for="description" class="form-label">Amenity Description</label>
      <textarea name="description" id="description" class="form-control" rows="3"><?php echo $existingAmenity['description'] ?? ''; ?></textarea>
    </div>

    <div class="row mb-3">
      <?php for ($i = 1; $i <= 3; $i++): ?>
        <div class="col-md-4">
          <label for="image<?php echo $i; ?>" class="form-label">Image <?php echo $i; ?></label>
          <input class="form-control" type="file" name="image<?php echo $i; ?>" id="image<?php echo $i; ?>" accept="image/*">
          <?php if (!empty($existingAmenity['image' . $i])): ?>
            <small>Current: <?php echo $existingAmenity['image' . $i]; ?></small>
          <?php endif; ?>
        </div>
      <?php endfor; ?>
    </div>

    <button type="submit" class="btn btn-primary"><?php echo $existingAmenity ? 'Update' : 'Add'; ?> Amenity</button>
  </form>
</div>
</body>
</html>
