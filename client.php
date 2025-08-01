<section class="page-section bg-light" id="team">
  <div class="container">
    <h2 class="section-heading text-center text-uppercase mb-4">Our Happy Clients</h2>

    <!-- Horizontal Scroll Container -->
    <div id="client-scroll" class="d-flex overflow-auto" style="scroll-behavior: smooth;">
      <?php 
        global $conn;
        $get_cl = "SELECT * FROM clients ORDER BY client_rating DESC";
        $run_cl = mysqli_query($conn, $get_cl);

        while($row_cl = mysqli_fetch_array($run_cl)) {
          $client_name = htmlspecialchars($row_cl['client_name'], ENT_QUOTES, 'UTF-8');
          $client_edu = htmlspecialchars($row_cl['client_edu'], ENT_QUOTES, 'UTF-8');
          $client_img = $row_cl['client_img'];
          $client_rating = $row_cl['client_rating'];

          echo "
          <div class='card me-3 flex-shrink-0' style='width: 280px;'>
            <div class='img-container'>
              <img src='assets/img/client/$client_img' class='card-img-top' alt='$client_name'>
            </div>
            <div class='card-body d-flex flex-column'>
              <h5 class='card-title text-center'>$client_name</h5>
              <p class='card-text text-muted' style='font-style: italic;'>&ldquo;$client_edu&rdquo;</p>
              <div class='text-center mt-auto text-warning'>";
                for ($i = 1; $i <= 5; $i++) {
                  echo $i <= $client_rating ? "&#9733;" : "&#9734;";
                }
          echo "</div>
            </div>
          </div>";
        }
      ?>
    </div>
  </div>

  <script>
    function scrollClients(distance) {
      const container = document.getElementById('client-scroll');
      container.scrollBy({ left: distance, behavior: 'smooth' });
    }
  </script>
</section>

<style>
/* Scrollbar Styling */
#client-scroll::-webkit-scrollbar {
  height: 8px;
}
#client-scroll::-webkit-scrollbar-thumb {
  background: #ccc;
  border-radius: 4px;
}

/* Image Container for Proper Display */
.img-container {
  width: 100%;
  height: 250px;
  overflow: hidden;
  border-bottom: 2px solid #eee;
}
.img-container img {
  width: 100%;
  height: 100%;
  object-fit: cover;
}
</style>
