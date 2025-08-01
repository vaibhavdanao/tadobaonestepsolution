<!DOCTYPE html>
<?php 

include("db/db.php");
//include("php/function.php");
?>
<html lang="en">
    <head>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
        <meta name="description" content=" It is privet website for tadoba tourism for best services. we provided best acomadation and so many organic products from tadoba area." />
        <meta name="author" content="" />
        <title>Tadoba One Step Solution</title>
        <!-- Favicon-->
        <link rel="icon" type="image/x-icon" href="assets/favicon.ico" />
        <!-- Font Awesome icons (free version)-->
        <script src="https://use.fontawesome.com/releases/v5.15.4/js/all.js" crossorigin="anonymous"></script>
        <!-- Google fonts-->
        <link href="https://fonts.googleapis.com/css?family=Montserrat:400,700" rel="stylesheet" type="text/css" />
        <link href="https://fonts.googleapis.com/css?family=Roboto+Slab:400,100,300,700" rel="stylesheet" type="text/css" />
        <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
  
  <script>// Rating Initialization
$(document).ready(function() {
  $('#rateMe1').mdbRate();
  
 
  
});</script>
        <!-- Core theme CSS (includes Bootstrap)-->
        <link href="css/styles.css" rel="stylesheet" />


       <style type="text/css">
#truck {
  width: 80px;
  height: 30px;
  position: relative;
  border-radius: 10px;
  animation-name: example;
  animation-duration: 10s;
  animation-iteration-count: infinite;
 
}

@keyframes example {
  0%   { left:-100px; top:50px;
     
  }
 30%   { left:100px; top:50px;
     
  }
 60%   { left:200px; top:50px;
     
  }  
  100%  { left:350px; top:50px; 
  
}

.videobg {
  height: 100vh;
  overflow: hidden;
  position: relative; /* requires for to position video properly */
}

video {
  position: absolute;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  z-index: -100;
  object-fit: cover; /* combined with 'absolute', works like background-size, but for DOM elements */
}
 
  
  
  *{
    margin: 0;
    padding: 0;
}
.rate {
    float: left;
    height: 46px;
    padding: 0 10px;
}
.rate:not(:checked) > input {
    position:absolute;
    top:-9999px;
}
.rate:not(:checked) > label {
    float:right;
    width:1em;
    overflow:hidden;
    white-space:nowrap;
    cursor:pointer;
    font-size:30px;
    color:#ccc;
}
.rate:not(:checked) > label:before {
    content: '★ ';
}
.rate > input:checked ~ label {
    color: #ffc700;    
}
.rate:not(:checked) > label:hover,
.rate:not(:checked) > label:hover ~ label {
    color: #deb217;  
}
.rate > input:checked + label:hover,
.rate > input:checked + label:hover ~ label,
.rate > input:checked ~ label:hover,
.rate > input:checked ~ label:hover ~ label,
.rate > label:hover ~ input:checked ~ label {
    color: #c59b08;
}


</style>
  <style>
    .rating {
      display: inline-block;
      font-size: 25px;
      direction: rtl;
    }

    .rating input[type="radio"] {
      display: none;
    }

    .rating label {
      color: #ccc;
      cursor: pointer;
    }

    .rating label:before {
      content: "\2605";
    }

    .rating input[type="radio"]:checked ~ label {
      color: #ffcc00;
    }
  </style>

    </head>
    <body id="page-top">
        
        
        <div>
            <section class="page-section bg-light" id="services">
            <div class="container">
              
            <img src="assets/title.jpg" style="width:400px;height:100px;"></div></div>
            </section>
            <div class="container">
              <div class="row-sm-6">
<form method="post"  enctype="multipart/form-data">
    
	<div class="form-group">
	    
<h2>Give your Feedback For Us..</h2>

<input type="text" class="form-control"  name="product_name" placeholder="Your Full Name" required//>
<div style = "height:5px;"></div>

<textarea class="form-control" rows="5" class="form-control"  name="product_price" placeholder="Your Feddback" required//></textarea>
 <div style = "height:5px;"></div>

<label >Add Your Memory click with us...!
<input class="form-control" type="file" name="pk_img" placeholder="image.."required//>
<div style = "height:5px;"></div>

    <div class="rating">
      <input type="radio" name="rating" id="star1" value="5">
      <label for="star1"></label>
      <input type="radio" name="rating" id="star2" value="4">
      <label for="star2"></label>
      <input type="radio" name="rating" id="star3" value="3">
      <label for="star3"></label>
      <input type="radio" name="rating" id="star4" value="2">
      <label for="star4"></label>
      <input type="radio" name="rating" id="star5" value="1">
      <label for="star5"></label>
    </div>

<div style = "height:5px;"></div>
<input class="btn btn-danger btn-lg " type="submit" name="insert_product" value="Feedback" />
</div>
</form>
</div>
</div>
<?php
if(isset($_POST['insert_product']))
  {
	  global $conn;
	  //text data variabal
	  $product_name = $_POST['product_name'];
      $product_price = $_POST['product_price'];
	  $rating = $_POST['rating'];
	  
	  //image name
	  $pk_img  = $_FILES['pk_img']['name'];
	  
	 

	  //image temprary name
	   $temp_name = $_FILES['pk_img']['tmp_name'];
	   
	   //upload images
	   move_uploaded_file($temp_name,"assets/img/client/$pk_img");
	  
	   $insert_produc = "INSERT INTO `clients` (`client_id`, `client_img`, `client_name`, `client_edu`,`client_rating`) VALUES (NULL, '$pk_img', '$product_name', '$product_price','$rating');";
	   
	   $run_product = mysqli_query($conn, $insert_produc);
	   
	    if($run_product)
		{
			
			echo "<script>alert('your feadback is live now..')</script>";
			echo "<script>window.open('index.php?show_client','_self')</script>";
			
	
		}
	  }
?>

<style>
    .whatsapp-icon {
      color: #25D366; /* WhatsApp brand color */
    }
    .facebook-icon {
      color: #1877F2; /* Facebook brand color */
    }
    .instagram-icon {
      color: #E4405F; /* Instagram brand color */
    }
    .youtube-icon {
      color: #FF0000; /* YouTube brand color */
    }
  </style>
<div style="height:10px"></div>
  <div class="container" >
    <div class="row">
      <div class="col">
        <a href="https://api.whatsapp.com/send?phone=+917020662744" target="_blank">
          <i class="fab fa-whatsapp fa-3x whatsapp-icon"></i> 
        </a>
      </div>
      <div class="col">
        <a href="https://www.facebook.com/p/Tadoba-One-Step-Solution-100087987514814/?paipv=0&eav=Afaz29wxwOUjtwe3XcbWti5EVKdTAPjIYl4Rv0AA2M9y0kgAWu9DX_2PPzdNqvaZ3Oc&_rdr" target="_blank">
          <i class="fab fa-facebook fa-3x facebook-icon"></i> 
        </a>
      </div>
      <div class="col">
        <a href="https://www.instagram.com/" target="_blank">
          <i class="fab fa-instagram fa-3x instagram-icon"></i>
        </a>
      </div>
      <div class="col">
        <a href="https://www.youtube.com/@Tadobaonestepsolution" target="_blank">
          <i class="fab fa-youtube fa-3x youtube-icon"></i>
        </a>
      </div>
  </div>
<div>
    
    
        
  
 <!-- Bootstrap core JS-->
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
        <!-- Core theme JS-->
        <script src="js/scripts.js"></script>
        <!-- * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * *-->
        <!-- * *                               SB Forms JS                               * *-->
        <!-- * * Activate your form at https://startbootstrap.com/solution/contact-forms * *-->
        <!-- * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * *-->
        <script src="https://cdn.startbootstrap.com/sb-forms-latest.js"></script>
        
        
        </div>
        
        
        
  <style>
    /* Custom CSS for fixed bottom section */
    .fixed-bottom-section {
      position: fixed;
      bottom: 0;
      left: 0;
      width: 100%;
      background-color: #333;
      color: #fff;
      padding: 10px;
      text-align: center;
    }
  </style>

  

  <!-- Fixed bottom section -->
  <div class="fixed-bottom-section">
    <p>Contact us: <a href="tel:7020662744">7020662744/ 7888123670</a></p>
  </div>


        
</body>

</html>