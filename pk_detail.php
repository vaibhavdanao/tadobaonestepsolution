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
        <header >  <?php 
           global $conn;
           $pk_id = $_GET['pk_id'];

      $get_pk = "select * from packeges where pk_id=$pk_id";
 $run_pk = mysqli_query($conn, $get_pk);
 
 while($row_pk=mysqli_fetch_array($run_pk))
 {
   $pk_detail = $row_pk['pk_detail'];
   $pk_detail2 = $row_pk['detail_2'];
   $pk_detail3 = $row_pk['detail_3'];
   $pk_detail4 = $row_pk['detail_4'];
    $pk_img = $row_pk['pk_img'];

    } ?>

    <section class="page-section" id="about">
            <div class="container">
                <div class="text-center">
                    <h2 class="section-heading text-uppercase">Packege <?php echo $_GET['pk_id']; ?></h2>
                    <h3 class="section-subheading text-muted">Lorem ipsum dolor sit amet consectetur.</h3>
                </div>
                <ul class="timeline">
                    <li>
                        <div class="timeline-image"><img class="rounded-circle img-fluid" src="assets/img/packeges/<?php echo $_GET['pk_img1']; ?>" alt="..." /></div>
                        <div class="timeline-panel">
                            <div class="timeline-heading">
                                
                                <h4 class="subheading"><?php echo "$pk_detail"; ?></h4>
                            </div>
                           
                        </div>
                    </li>
                    <li class="timeline-inverted">
                        <div class="timeline-image"><img class="rounded-circle img-fluid" src="assets/img/packeges/<?php echo $_GET['pk_img2']; ?>" alt="..." /></div>
                        <div class="timeline-panel">
                            <div class="timeline-heading">
                               
                                <h4 class="subheading"><?php echo "$pk_detail2"; ?></h4>
                            </div>
                            
                        </div>
                    </li>
                    <li>
                        <div class="timeline-image"><img class="rounded-circle img-fluid" src="assets/img/packeges/<?php echo $_GET['pk_img3']; ?>" alt="..." /></div>
                        <div class="timeline-panel">
                            <div class="timeline-heading">
                                
                                <h4 class="subheading"><?php echo "$pk_detail3"; ?></h4>
                            </div>
                           
                        </div>
                    </li>
                    <li class="timeline-inverted">
                        <div class="timeline-image"><img class="rounded-circle img-fluid" src="assets/img/packeges/<?php echo $_GET['pk_img4']; ?>" alt="..." /></div>
                        <div class="timeline-panel">
                            <div class="timeline-heading">
                                
                                <h4 class="subheading"><?php echo "$pk_detail4"; ?></h4>
                            </div>
                            
                        </div>
                    </li>
                   <a href="enqu.php?enqu=<?php echo "$pk_id";?>&&pk_img=<?php echo "$pk_img";?>"> <li class="timeline-inverted">
                        <div class="timeline-image" style="background-color: red;">
                            <h4>
                                Enquiry
                                <br />
                                Now
                                <br />
                                <span class="glyphicon glyphicon-envelope"></span>
                                
                            </h4>
                        </div>
                    </a>
                    </li>
                </ul>
            </div>
        </section>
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
