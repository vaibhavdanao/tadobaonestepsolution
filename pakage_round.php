<!-- Left-Side Floating Packages -->
<div id="packageList">
  <?php
   
  include("db/db.php");
    $query = "SELECT * FROM packeges ORDER BY pk_id ASC";
    $result = mysqli_query($conn, $query);

    while ($row = mysqli_fetch_assoc($result)) {
      $pk_id = $row['pk_id'];
      $pk_img = $row['pk_img']; // clean image path

      echo "
        <a href='enqu.php?enqu=$pk_id' class='package-thumb'>
          <img src='assets/img/packeges/$pk_img' alt='Package'>
        </a>
      ";
    }

   
  ?>
</div>

<!-- Styles -->
<style>
#packageList {
  position: fixed;
  top:70px;
  left: 0px;
  width: 110px;
  z-index: 1000;
  display: flex;
  flex-direction: column;
  gap: 15px;
  
}

/* Bubbling animation keyframes */
@keyframes bubble {
  0% { transform: translateY(0); }
  50% { transform: translateY(-6px); }
  100% { transform: translateY(0); }
}

.package-thumb img {
  width: 100px;
  height: 100px;
  object-fit: cover;
  border-radius: 50%;
  box-shadow: 0 4px 8px rgba(0,0,0,0.1);
  border: 2px solid #ddd;

  /* Animate each image */
  animation: bubble 2s ease-in-out infinite;
  transition: transform 0.2s ease, box-shadow 0.3s ease;
}

/* Hover effect layered on top of bubbling */
.package-thumb img:hover {
  transform: scale(1.10) translateY(-6px);
  box-shadow: 0 6px 12px rgba(0,0,0,0.2);
}

/* Disable animation on mobile */
/* Completely remove from mobile view */
@media (max-width: 768px) {
  .package-thumb {
    display: none !important;
  }
}

</style>
