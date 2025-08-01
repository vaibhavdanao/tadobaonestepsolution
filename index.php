<!DOCTYPE html>
<?php 

include("db/db.php");
//include("php/function.php");
?>
<html lang="en">
    <head>
        <meta charset="UTF-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
        <meta name="description" content=" It is privet website for tadoba tourism for best services. we provided best acomadation and so many organic products from tadoba area." />
        <meta name="author" content="" />
        <title>Tadoba One Step Solution</title>
        <!-- Favicon-->
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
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
 
} 

</style>
    </head>
    <body id="page-top">
        <!-- Navigation-->
       <?php include("navigation.php"); ?>
        <!-- Masthead-->
       
        <header > 
  <?php include("book_tadoba_stay.php");?>          
        
   <?php include("baner.php");?>

  <?php include("safari_booking.php");?>

    <!-- Left and right controls -->
   
  </div>
        </header>
<?php include("pakage_round.php");?>

<?php include("resort_slider.php");?>
      




        <section class="page-section bg-light" id="services">
            <div class="container">
              <div id="truck" ><img style="height:50px; width: 70px; " src="assets/img/car.png"></div>
            </div>
          </div>
        <!-- Services-->
       <!-- Portfolio Grid-->
        <section class="page-section bg-light" id="services">
            <div class="container">

                <div class="text-center">
                    <h2 class="section-heading text-uppercase" style="color: green;">Packages We Provided <img style="width:50px; height: 50px;" src="assets/pug mark.png"></h2>
                    <h3 class="section-subheading text-muted">We provide Pocket Friendly packeges.</h3>
                </div>
                <div class="row">
     <p >

                     <?php 
           global $conn;
      $get_pk = "select * from packeges";
 $run_pk = mysqli_query($conn, $get_pk);
 
 while($row_pk=mysqli_fetch_array($run_pk))
 {
   $pk_id = $row_pk['pk_id'];
   $pk_img = $row_pk['pk_img'];
   $pk_detail = $row_pk['pk_detail'];
   $pk_img1 = $row_pk['pk_img1'];
   $pk_img2 = $row_pk['pk_img2'];
   $pk_img3 = $row_pk['pk_img3'];
   $pk_img4 = $row_pk['pk_img4'];


   echo"
                   <div class='col-lg-4 col-sm-6 mb-4' style='background-color: #E9E9E9;'>
                        <!-- Portfolio item 1-->
                        <div class='portfolio-item' >
                            <a class='portfolio-link' data-bs-toggle='modal'>
                              
                                <a href='pk_detail.php?pk_id=$pk_id&&pk_img1=$pk_img1&&pk_img2=$pk_img2&&pk_img3=$pk_img3&&pk_img4=$pk_img4'>
                                <img  class='img-fluid' src='assets/img/packeges/$pk_img' style='margin-top:12px;' alt='...' />
                            </a>
                             <a href='pk_detail.php?pk_id=$pk_id&&pk_img1=$pk_img1&&pk_img2=$pk_img2&&pk_img3=$pk_img3&&pk_img4=$pk_img4'><div class='btn btn-secondary' style='margin:3px; ;'  >More info!</div></a>
                             <a href='enqu.php?enqu=$pk_id'><div class='btn btn-danger' style='margin:3px; float:right;'  >Enquiry Now!</div></a>
                             
                           <a href='//api.whatsapp.com/send?phone=+917020662744'><div class='btn btn-success' style='margin:3px; float:right;'  >Whatsapp Enquiry</div></a>
                           
                        </div>
                    </div> " ;

} ?>           
                   
                                       
                </div>
            </div>
        </section>
        <!-- Portfolio Grid-->




        
        <section class="page-section bg-light" id="portfolio">
            <div class="container">
                <div class="text-center">
                    <h2 class="section-heading text-uppercase" style="color: green;"> Organic Products</h2>
                    <h3 class="section-subheading text-muted">We give you the best quality real organic products .....</h3>
                </div>
                <div class="row">


                     <?php 
           global $conn;
      $get_pd = "select * from products";
 $run_pd = mysqli_query($conn, $get_pd);
 
 while($row_pd=mysqli_fetch_array($run_pd))
 {
   $pro_id = $row_pd['pro_id'];
   $pro_name = $row_pd['pro_name'];
   $pro_price = $row_pd['pro_price'];
   $pro_img = $row_pd['pro_img'];
  
?>

   
                   <div class='col-lg-4 col-sm-6 mb-4'>
                        <!-- Portfolio item 1-->
                        <div class='portfolio-item'>
                            <a class='portfolio-link' data-bs-toggle='modal'>
                                <div class='portfolio-hover'>
                                </div>
                                <a href='order.php?order_id=$pro_id'>
                                <img class='img-fluid' src='assets/img/products/<?php echo "$pro_img"; ?> 'alt='...' />
                            </a>
                            <div class='portfolio-caption'>
                                <div class='portfolio-caption-heading'><?php echo"$pro_name" ?></div>
                                
                                <form  action="order.php"  method="get" >

             <select name='qty' class='form-group' aria-label='Default select exa'>
             <option selected value='1'>1</option>
             <option  value='2'>2</option>
             <option  value='3'>3</option>
             <option  value='4'>4</option>
             <option  value='5'>5</option>
             <option  value='10'>10</option>
             <option value='15'>15</option>
             <option value='20'>20</option>
             <option value='30'>30</option>
             <option value='40'>40</option>
             <option value='50'>50</option>
             <option value='100'>100</option>
             </select>
            
      <input type="hidden" name="pro_id" value="<?php echo $pro_id ?>" >
      </input> 
      <input type="hidden" name="pro_name" value="<?php echo $pro_name ?>" >
      </input>  
      <input type="hidden" name="pro_price" value="<?php echo $pro_price ?>" >
      </input>  
<input type="submit" name="pro_insert" value="ADD" class="btn btn-success">
</form>

                            </div>
                        </div>
                    </div> 
                     <?php } ?>                  
                </div>

            </div>
       
        </section>

        <!-- About-->
        <section class="page-section" id="about">
            <div class="container">
                <div class="text-center">
                    <h2 class="section-heading text-uppercase" style="color: green;">Animals You Meet  <img style="width:50px; height: 50px;" src="assets/pug mark.png"> </h2>
                    <h3 class="section-subheading text-muted">Wild Animals in Tadoba .</h3>
                </div>
                <ul class="timeline">
                    <li>
                        <div class="timeline-image"><img class="rounded-circle img-fluid" src="assets/img/tiger clip.jpg" alt="tigesr in tadoba" /></div>
                        <div class="timeline-panel">
                            <div class="timeline-heading">
                                <h4>Tiger</h4>
                                
                            </div>
                            <div class="timeline-body"><p class="text-muted">The Tadoba-Andhari Tiger reserve core and buffer area estimated to have<b> 115 Tigers</b> per latest report of Maharastra Forest Department and wildlife institute of india.<a href='https://tourexpert.in/blog_full_info.php?slug=top-5-animals-to-spot-in-tadoba-on-safari'>moreinfo</a>  </p></div>
                        </div>
                    </li>
                    <li class="timeline-inverted">
                        <div class="timeline-image"><img class="rounded-circle img-fluid" src="assets/img/leprd.jpg" alt="lepords in tadoba" /></div>
                        <div class="timeline-panel">
                            <div class="timeline-heading">
                                <h4>Leopard</h4>
                                <h4 class="subheading"></h4>
                            </div>
                            <div class="timeline-body"><p class="text-muted">Acording to the latest report of Maharastra Forest Department and wildlife institute of india tadoba-andhari tiger reserve present estimated<b> 151 lepords</b>.<a href='https://tourexpert.in/blog_full_info.php?slug=how-to-increase-your-chances-of-spotting-a-tiger-in-the-wild-'>moreinfo</a> </p></div>
                        </div>
                    </li>
                    <li>
                        <div class="timeline-image"><img class="rounded-circle img-fluid" src="assets/img/bear.webp" alt="..." /></div>
                        <div class="timeline-panel">
                            <div class="timeline-heading">
                                <h4>Sloth Bear</h4>
                                
                            </div>
                            <div class="timeline-body"><p class="text-muted">Sloth Bear is one of the unique Bear are present in Tadoba. It is insectivorous, they feed on termites and ants. also they feed flowers and frouts. <a href="https://tourexpert.in/blog_full_info.php?slug=best-safari-zones-in-tadoba-core-vs-buffer-explained-">moreinfo</a> </p></div>
                        </div>
                    </li>
                    <li class="timeline-inverted">
                        <div class="timeline-image"><img class="rounded-circle img-fluid" src="assets/img/chrocodile.jpg" alt="..." /></div>
                        <div class="timeline-panel">
                            <div class="timeline-heading">
                                <h4>Crocodile</h4>
                                
                            </div>
                            <div class="timeline-body"><p class="text-muted">The mugger crocodile evolved at least 4.19 million years ago. In tadoba lake there are numbers of chrocodile presents. <a href="https://tourexpert.in/blog_full_info.php?slug=the-best-time-of-year-to-visit-tadoba-for-wildlife-">more info</a> </p></div>
                        </div>
                    </li>
                    <li class="timeline-inverted">
                        <div class="timeline-image" style="background-color: green;">
                            <h4>
                                Be Part
                                <br />
                                Of Our
                                <br />
                                Story!
                            </h4>
                        </div>
                    </li>
                </ul>
            </div>
        </section>
        <!-- Team-->
       <?php include("client.php");?>
        
        <!-- Contact-->
       <!-- Contact Section -->
       <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Contact Form</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<!-- Contact Section -->
<section class="page-section" id="contact">
    <div class="container">
    <form id="contactForm" method="post" enctype="multipart/form-data" action="">
    <div class="row align-items-stretch mb-4">
        <!-- Left Column -->
        <div class="col-md-6">
            <div class="mb-3">
                <input class="form-control" name="enq_name" type="text" placeholder="Your Name *" required />
            </div>
            <div class="mb-3">
                <input class="form-control" name="enq_mail" type="email" placeholder="Your Email *" required />
            </div>
            <div class="mb-3">
                <input class="form-control" name="enq_number" type="tel" placeholder="Your Phone *" required />
            </div>
        </div>

        <!-- Right Column -->
        <div class="col-md-6">
            <div class="mb-3">
                <textarea class="form-control" name="enq_msg" rows="6" placeholder="Your Message *" required></textarea>
            </div>
        </div>
    </div>

    <!-- Terms and Conditions Checkbox -->
    <div class="form-check mb-4">
        <input class="form-check-input" type="checkbox" id="termsCheck" name="terms" required>
        <label class="form-check-label" for="termsCheck">
            I accept the <a href="terms.html" target="_blank">Terms and Conditions</a> *
        </label>
    </div>

    <!-- Submit Button -->
    <div class="text-center">
        <button class="btn btn-danger btn-xl text-uppercase" name="submit" type="submit">Submit</button>
    </div>
</form>


        <!-- Action Buttons -->
        <div class="mt-4 d-flex justify-content-between">
            <a href="//api.whatsapp.com/send?phone=+917020662744">
                <button class="btn btn-success btn-xl text-uppercase" type="button">Whatsapp</button>
            </a>
            <a href="tel:+917020662744">
                <button class="btn btn-info btn-xl text-uppercase" type="button">Call Now</button>
            </a>
        </div>
    </div>
</section>

<!-- Footer -->
<footer class="footer py-4 bg-light mt-5">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-4 text-lg-start">&copy; Your Website 2021</div>
            <div class="col-lg-4 my-3 my-lg-0 text-center">
                <a class="btn btn-dark btn-social mx-2" href="https://youtube.com/@Tadobaonestepsolution"><i class="fab fa-youtube"></i></a>
                <a class="btn btn-dark btn-social mx-2" href="https://www.facebook.com/people/Tadoba-One-Step-Solution/100087987514814/?mibextid=LQQJ4d"><i class="fab fa-facebook-f"></i></a>
                <a class="btn btn-dark btn-social mx-2" href="https://www.instagram.com/tadobaonestepsolution/"><i class="fab fa-instagram"></i></a>
            </div>
            <div class="col-lg-4 text-lg-end">
                <a class="link-dark text-decoration-none me-3" href="privacy.html">Privacy Policy</a>
                <a class="link-dark text-decoration-none" href="terms.html">Terms of Use</a>
            </div>
        </div>
    </div>
</footer>

<!-- Safari Booking Button -->
<div class="text-center mt-4">
    <button onclick="openSafariForm()" class="btn btn-success">Book Safari With Us</button>
</div>

<!-- Admin Login -->
<div class="text-center mt-3">
    <a href="http://www.tadobaonestepsolution.in/admin_area/admin/login.php">Log In</a>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>

<?php

if (isset($_POST['submit'])) {
    // Ensure database connection exists
    if (!$conn) {
        die("Database connection failed: " . mysqli_connect_error());
    }

    // Sanitize input
    $enq_name   = mysqli_real_escape_string($conn, $_POST['enq_name']);
    $enq_mail   = mysqli_real_escape_string($conn, $_POST['enq_mail']);
    $enq_number = mysqli_real_escape_string($conn, $_POST['enq_number']);
    $enq_msg    = mysqli_real_escape_string($conn, $_POST['enq_msg']);

    // Insert into DB
    $insert_query = "INSERT INTO enquiry (enq_name, enq_mail, enq_phone, enq_msg, enq_date) 
                     VALUES ('$enq_name', '$enq_mail', '$enq_number', '$enq_msg', NOW())";

    if (mysqli_query($conn, $insert_query)) {
        // Prepare email
        $to = $enq_mail;
        $subject = "Thank You for Booking with Tadoba One Step Solution!";
        $headers = "From: Tadoba One Step Solution <tadobaonestepsolution@gmail.com>\r\n";
        $headers .= "Reply-To: tadobaonestepsolution@gmail.com\r\n";
        $headers .= "MIME-Version: 1.0\r\n";
        $headers .= "Content-Type: text/plain; charset=UTF-8\r\n";

        $message = "Dear $enq_name,

Thank you for choosing Tadoba One Step Solution for your upcoming wildlife experience! We’re thrilled to have the opportunity to guide you through the natural beauty and thrilling wildlife of Tadoba. Your booking has been successfully received and our team will confirm booking by connecting you.

We strive to make every trip memorable, safe, and full of adventure. Our team will be in touch shortly with further details regarding your safari plan and travel support.

To stay connected and catch glimpses of the Tadoba magic, follow us on:

Instagram: https://www.instagram.com/tadobaonestepsolution
YouTube: https://www.youtube.com/@tadobaonestepsolution
Facebook: https://www.facebook.com/tadobaonestepsolution

If you’ve had a great experience with us in the past—or once your journey concludes—we would truly appreciate your feedback here:
Google Reviews: https://g.co/kgs/4cz7xeA

Should you have any questions, feel free to reach out via email or phone. We’re here to help!

Warm regards,
Team Tadoba One Step Solution
📞 +91-7020662744 / +91-7888123670
📧 tadobaonestepsolution@gmail.com
\"One Step Closer to the Wild 🐯\"";

        // Validate email and send
        if (filter_var($to, FILTER_VALIDATE_EMAIL)) {
            if (mail($to, $subject, $message, $headers)) {
                echo "<script>alert('Your enquiry was submitted and a thank-you email was sent.');</script>";
            } else {
                echo "<script>alert('Form submitted, but email could NOT be sent.');</script>";
            }
        } else {
            echo "<script>alert('Invalid email address entered.');</script>";
        }

        mysqli_close($conn);
    } else {
        echo "Database error: " . mysqli_error($conn);
    }
}
?>

