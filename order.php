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
        <?php include("nav.php"); ?>
        <!-- Masthead-->
        <div style="margin-top: 70px; background-color:grey; ">
        </div>
        <div class="container" >

                        <div class="row justify-content-center"  >
                            
                            <div class="col-lg-5" >
                                <div class="card shadow-lg border-0 rounded-lg mt-5" style="">
                                    <div class="card-header text-center" style=" "> <h3>Order Now</h3></div>
                                    <div class="card-body">
                                    	<div class="row" style="height: 30px;">
                                       <?php

                                          $pro_name  = $_GET['pro_name'];
                                          $qty  = $_GET['qty'];
                                          $price = $_GET['pro_price'];

                                        $total = $qty * $price ; 

                                        echo"<table><th>$pro_name</th>
                                             <th>Quantity : $qty</th>
                                             <th>price :  $price</th>
                                             <th>Total :$total /-</th>
                                               </table>
                                        ";
                                         ?>

                                    	</div>
                                        
                                        <form method="post">
                                            <div class="form-group">

                                                
                                                <input class="form-control py-4" id="inputEmailAddress" type="text" name="username" placeholder="Enter your full name"required />
                                            </div>
                                            <div class="form-group">
                                                <input class="form-control py-4" id="inputPassword" type="mobile" name="number" placeholder="Enter your whatsapp   number" required="" />
                                            </div>
                                             
                                             <div class="form-group">
                                     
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

                                    
                                     $username = $_POST['username'];
                                     $number = $_POST['number'];
                                     
                                     
                                     $addr = $_POST['addr'];

                                      $inser_ci = "INSERT INTO `order_pro` (`pro_name`, `pr_qty`, `total`, `pr_price`, `cust_name`, `cust_number`, `cust_addr`, `order_date`,`status`) VALUES ('$pro_name', '$qty', '$total', '$price', '$username', '$number', '$addr',NOW(),'pending');";
                                 $run_ci = mysqli_query($conn, $inser_ci);
    
                                                                           
                                 if($run_ci)
                                    {
                       echo"<script>alert('Your order is Submited, We will contact you..');</script>";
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
