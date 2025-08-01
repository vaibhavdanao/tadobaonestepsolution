
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

  <style>
    /* Floating Button */
    #bookBtn {
      position: fixed;
      bottom: 30px;
      right: 30px;
      z-index: 1001;
      background-color: #28a745;
      color: white;
      padding: 12px 20px;
      border: none;
      border-radius: 50px;
      font-size: 16px;
      font-weight: bold;
      box-shadow: 0 0 10px rgba(0,0,0,0.3);
      animation: pulse 2s infinite;
      transition: background-color 0.3s;
    }

    #bookBtn:hover {
      background-color: #218838;
    }

    @keyframes pulse {
      0% { transform: scale(1); }
      50% { transform: scale(1.05); }
      100% { transform: scale(1); }
    }

    /* Resort Popup */
    #resortPopup {
      position: fixed;
      bottom: 100px;
      right: 10px;
      width: 270px;
      max-height: 400px;
      overflow-y: auto;
      background: #fff;
      border: 1px solid #ccc;
      border-radius: 10px;
      padding: 10px;
      z-index: 1000;
      box-shadow: 0 0 15px rgba(0,0,0,0.2);
      display: none;
    }

    .resort-item {
      display: flex;
      align-items: center;
      margin-bottom: 10px;
      text-decoration: none;
      color: black;
      transition: background 0.2s;
    }

    .resort-item:hover {
      background: #f1f1f1;
      border-radius: 8px;
      padding: 5px;
    }

    .resort-item img {
      width: 100px;
      height: 100px;
      object-fit: cover;
      border-radius: 5px;
      margin-right: 10px;
    }

    .resort-info {
      flex-grow: 1;
    }

    .resort-info p {
      margin: 0;
      font-size: 14px;
    }
  </style>


<!-- Resort List Panel -->
<div id="resortPopup">
  <?php
    // Database connection (replace with your own)
  include("db/db.php");

    $query = "SELECT * FROM resorts where status='active' ORDER BY rank_id ASC "; // replace with actual table
    $result = mysqli_query($conn, $query);
    while ($row = mysqli_fetch_assoc($result)) {
      $id = $row['id'];
      $name = $row['name'];
      $image = str_replace('../../', '', $row['image_url']);
      $stay_type = $row['stay_type'];
      $price = $row['price'];

      echo "
     <div class='resort-item'>
  <img src='$image' alt='$name'>
  <div class='resort-info'>
    <p><strong>$name</strong></p>
    <p style='color:red;'><strong>$stay_type</strong></p>
    <p>₹$price</p>
    <a href='resort_detail.php?id=$id' class='btn btn-sm btn-success mt-1'>Book Now</a>
  </div>
</div>";
    }
  ?>
</div>

<!-- Floating Button -->
<button id="bookBtn">Book Tadoba Stay</button>

<!-- JS to toggle visibility -->
<script>
  const button = document.getElementById('bookBtn');
  const popup = document.getElementById('resortPopup');

  button.addEventListener('click', () => {
    if (popup.style.display === 'none' || popup.style.display === '') {
      popup.style.display = 'block';
    } else {
      popup.style.display = 'none';
    }
  });
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

