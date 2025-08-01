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
        <!-- Core theme CSS (includes Bootstrap)-->
        <link href="css/styles.css" rel="stylesheet" />
    </head>
    <body id="page-top">
        <!-- Navigation-->
        <?php include("nav.php");?>
        <!-- Masthead-->
        <div style="margin-top: 70px; background-color:grey; ">
        </div>
        <div class="container" >

                        <div class="row justify-content-center"  >
                            
                            <div class="col-lg-5" >
                                <div class="card shadow-lg border-0 rounded-lg mt-5" style="">
                                    <div class="card-header text-center" style=" "> <h3>Enquiry Now</h3></div>
                                    <div class="card-body">
                                        
                                        <form method="post">
                                            <div class="form-group">
                                                
                                                <input class="form-control py-4" id="inputEmailAddress" type="text" name="username" placeholder="Enter your full name"required />
                                            </div>
                                            <div class="form-group">
                                                <input class="form-control py-4" id="inputPassword" type="mobile" name="number" placeholder="Enter your whatsapp   number" required="" />
                                            </div>
                                             
                                             <div class="form-group">
                                     <p>Number of person</p>
                                    <select name="person" class="form-control" id="sel1">
                                    <option>1</option>
                                    <option>2</option>
                                      <option>3</option>
                                       <option>4</option>
                                                </select>
                                                 </div>
                                                 

                                                  <div class="form-group">
                                                    <p>Select date </p>
                                                <input  id="inputPassword" type="date" name="date" placeholder="select date" required="" />
                                            </div>
                                            <div class="form-group">
                                                <p>Enter your address</p>
                                                <textarea class="form-control py-4" id="inputPassword"  name="addr" required="" />
                                            </textarea></div>
                                            <div class="form-group">
                                                <div class="custom-control custom-checkbox">
                                                    <input class="custom-control-input" id="rememberPasswordCheck" type="checkbox" required="" /> <a href="terms.html">I agree all the terms and conditions</a>
                                                    
                                                </div>
                                            </div>
                                            <div class="form-group d-flex align-items-center justify-content-between mt-4 mb-0">
                                                
                                                <input type="submit" class="btn btn-danger" name="login_user" value="submit">
                         </form>
                                         <?php

                                          if (isset($_POST['login_user'])) {

                                     $enqu  = $_GET['enqu'];
                                     $pk_img = $_GET['pk_img'];
                                     $username = $_POST['username'];
                                     $number = $_POST['number'];
                                     $person = $_POST['person'];
                                     $date = $_POST['date'];
                                     $addr = $_POST['addr'];

                                 $inser_ci = "INSERT INTO `enq_pack` (`enq_pack_name`, `enq_pack_per`, `enq_phone`, `date_enq`,`enq_pack_type`,`enq_pack_add`,`pk_img`) VALUES ('$username', '$person', '$number','$date','$enqu','$addr','$pk_img');";
                                 $run_ci = mysqli_query($conn, $inser_ci);
    
                                 $to ="vaibhavdanao07@gmail.com,tadobaonestepsolution@gmail.in,dj.dhananjaybhoyar@gmail.com";
                                 $subject = "New Enquery..";
                                 $message = "Name: $username\nPhone: $number\nPersons: $persons\nCheck-in: $date";
                                 $headers = "From: noreply@yourdomain.com";
                             
                                 mail($to, $subject, $message, $headers);
                             
                                 $success = true;
                                                                           
                                 if($run_ci)
                                    {
                       echo"<script>alert('Thank you for using our service, We will contact you..');</script>";
                                     }
                                   }
                                    
                                          ?>     
                                            </div>
                                          
                                    </div>


                                    <div class="card-footer text-center">
                                        
                                    </div>
                                </div>
                            </div>
        </div>


                <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
        <!-- Core theme JS-->
        <script src="js/scripts.js"></script>
        <!-- * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * *-->
        <!-- * *                               SB Forms JS                               * *-->
        <!-- * * Activate your form at https://startbootstrap.com/solution/contact-forms * *-->
        <!-- * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * *-->
        <script src="https://cdn.startbootstrap.com/sb-forms-latest.js"></script>
    </body>
</html>
