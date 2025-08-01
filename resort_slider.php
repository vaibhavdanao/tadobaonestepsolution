<section id="resorts" class="py-5 bg-light">
  <div class="container">
    <h2 class="section-title text-center mb-4">Our Stay Options:</h2>

    <!-- Scroll Buttons -->
   
    <!-- Horizontal Scroll Container -->
    <div id="resort-scroll" class="d-flex overflow-auto" style="scroll-behavior: smooth;">
      <?php
      $resorts = mysqli_query($conn, "SELECT * FROM resorts WHERE status = 'active'");
      while ($resort = mysqli_fetch_assoc($resorts)) {
        $imagePath = $resort['image_url'];
        $stay_type = $resort['stay_type'];
        $imageFilename = pathinfo($imagePath, PATHINFO_FILENAME);
        $dummyPrice = round($resort['price'] * 1.2);
        $resortId = $resort['id'];

        echo "
        <div class='card me-3 flex-shrink-0' style='width: 18rem;'>
          <img src='images/{$imageFilename}.webp' class='card-img-top' alt='" . htmlspecialchars($resort['name'], ENT_QUOTES, 'UTF-8') . "' style='height: 180px; object-fit: cover;'>
          <div class='card-body d-flex flex-column'>
            <h5 class='card-title mb-2'>" . htmlspecialchars($resort['name'], ENT_QUOTES, 'UTF-8') . "</h5>
            <p class='card-text mb-2'>
              <span class='badge bg-danger text-white text-decoration-line-through me-2'>₹$dummyPrice</span>
              <strong>₹{$resort['price']}</strong>
              <a href='#'  style='color:white;text-decoration:none; background-color:orange'>{$stay_type}</a></p>
            <a href='resort_detail.php?id=$resortId' class='btn btn-success btn-sm mt-auto'>More Info</a>
          </div>
        </div>";
      }
      ?>
    </div>
  </div>

  <!-- Scroll Script -->
  <script>
    function scrollResorts(distance) {
      const container = document.getElementById('resort-scroll');
      container.scrollBy({ left: distance, behavior: 'smooth' });
    }
  </script>
</section>
