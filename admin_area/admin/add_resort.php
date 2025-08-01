<?php
include("../../db/db.php");

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $stay_option = $_POST['stay_type'];
    $name = $_POST['name'];
    $price = $_POST['price'];
    $dummy_price = $_POST['dummy_price'];
    $rank_id = $_POST['rank_id'];
    $status = $_POST['status'];

    // Handle image upload
    $target_dir = "../../images/";
    $image_name = basename($_FILES["image_url"]["name"]);
    $target_file = $target_dir . $image_name;

    if (move_uploaded_file($_FILES["image_url"]["tmp_name"], $target_file)) {
        $stmt = $conn->prepare("INSERT INTO resorts (rank_id, name, image_url, price, dummy_price, status, stay_type) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("issiiss", $rank_id, $name, $target_file, $price, $dummy_price, $status, $stay_option);

        if ($stmt->execute()) {
            $success = "Resort added successfully!";
        } else {
            $error = "Database error: " . $stmt->error;
        }
    } else {
        $error = "Failed to upload image.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Resort</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            padding: 20px;
            background: #f9f9f9;
        }
        .form-container {
            max-width: 500px;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.05);
        }
        h2 {
            text-align: center;
            margin-bottom: 20px;
        }
        input, select {
            width: 100%;
            padding: 10px 12px;
            margin: 10px 0;
            border: 1px solid #ccc;
            border-radius: 6px;
        }
        button {
            width: 100%;
            padding: 12px;
            background: #007bff;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 16px;
        }
        button:hover {
            background: #0056b3;
        }
        .message {
            text-align: center;
            padding: 10px;
            margin-top: 10px;
            color: green;
        }
        .error {
            color: red;
        }
    </style>
</head>
<body>

<div class="form-container">
    <h2>Add New Resort</h2>

    <?php if (!empty($success)) echo "<div class='message'>$success</div>"; ?>
    <?php if (!empty($error)) echo "<div class='message error'>$error</div>"; ?>

    <form method="POST" enctype="multipart/form-data">
        <select name="stay_type" class="form-control" required>
            <option value="">-- Select Stay Option --</option>
            <option value="Jungle Camp">Jungle Camp</option>
            <option value="Forest Lodge">Forest Lodge</option>
            <option value="Resort">Resort</option>
            <option value="Forest Rest House">Forest Rest House</option>
            <option value="Homestay">Homestay</option>
            <option value="Caravan Stay">Caravan Stay</option>
        </select>

        <input type="text" name="name" placeholder="Resort Name" required>
        <input type="number" name="price" placeholder="Discounted Price (₹)" required>
        <input type="number" name="dummy_price" placeholder="Original Price (₹)" required>
        <input type="number" name="rank_id" placeholder="Rank ID (e.g. 1, 2, 3)" required>
        <input type="file" name="image_url" accept="image/*" required>

        <select name="status" required>
            <option value="active" selected>Active</option>
            <option value="inactive">Inactive</option>
        </select>

        <button type="submit">Add Resort</button>
    </form>
</div>

</body>
</html>
