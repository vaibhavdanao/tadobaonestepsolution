<?php
include("../../db/db.php"); // Make sure this file is in the same folder and connects to your DB

// Toggle status logic
if (isset($_GET['toggle_id'])) {
    $id = intval($_GET['toggle_id']);
    $current_status = $_GET['status'] === 'active' ? 'inactive' : 'active';

    $stmt = $conn->prepare("UPDATE resorts SET status = ? WHERE id = ?");
    $stmt->bind_param("si", $current_status, $id);
    $stmt->execute();
    $stmt->close();

    // ✅ Redirect back to admin panel with resort list
    header("Location: ../admin/index.php?show_resort");
    exit();
}

// Fetch resorts
$result = $conn->query("SELECT * FROM resorts ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Resort List</title>
    <style>
        body { font-family: Arial, sans-serif; }
        table { width: 100%; border-collapse: collapse; margin-top: 25px; }
        th, td { padding: 10px; border: 1px solid #ccc; text-align: center; }
        img { max-width: 80px; border-radius: 8px; }
        .active { color: green; font-weight: bold; }
        .inactive { color: red; font-weight: bold; }
        .btn-toggle {
            padding: 6px 12px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }
        .btn-active { background-color: #28a745; color: white; }
        .btn-inactive { background-color: #dc3545; color: white; }
    </style>
</head>
<body>

<h2>Resort List</h2>

<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Rank ID</th>
            <th>Name</th>
            <th>Image</th>
            <th>Price</th>
            <th>Dummy Price</th>
            <th>Status</th>
            <th>Date of Entry</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
    <?php while($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?= $row['id'] ?></td>
            <td><?= $row['rank_id'] ?></td>
            <td><?= htmlspecialchars($row['name']) ?></td>
            <td><img src="<?= $row['image_url'] ?>" alt="Image"></td>
            <td><?= $row['price'] ?></td>
            <td><?= $row['dummy_price'] ?></td>
            <td class="<?= $row['status'] ?>"><?= ucfirst($row['status']) ?></td>
            <td><?= $row['date_of_entry'] ?></td>
            <td>
                <a href="resort_list.php?toggle_id=<?= $row['id'] ?>&status=<?= $row['status'] ?>">
                    <button class="btn-toggle <?= $row['status'] === 'active' ? 'btn-inactive' : 'btn-active' ?>">
                        <?= $row['status'] === 'active' ? 'Set Inactive' : 'Set Active' ?>
                    </button>
                </a>
            </td>
        </tr>
    <?php endwhile; ?>
    </tbody>
</table>

</body>
</html>
