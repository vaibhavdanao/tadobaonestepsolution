
<form method="post"  enctype="multipart/form-data">
	<div class="form-group">


<h2>Insert new Client</h2>
<label style="float: right;"><b> Image on index 450*450</b></label>
<input class="form-control" type="file" name="pk_img" placeholder="image.."required//>

<input type="text" class="form-control"  name="product_name" placeholder="Tourist Name" required//></textarea>
<input type="text" class="form-control"  name="product_price" placeholder="Tourist info" required//>
<input type="text" class="form-control" name= "product_rating" placeholder = "Tourist rating" required//>

<input class="btn btn-danger btn-sm" type="submit" name="insert_product" value="insert" />
</div>
</form>

<?php
if(isset($_POST['insert_product']))
  {
	  global $conn;
	  //text data variabal
	  $product_name = $_POST['product_name'];
      $product_price = $_POST['product_price'];
	  $product_rating = $_POST['product_rating'];
	 
	  //image name
	  $pk_img  = $_FILES['pk_img']['name'];
	  
	 

	  //image temprary name
	   $temp_name = $_FILES['pk_img']['tmp_name'];
	   
	   //upload images
	   move_uploaded_file($temp_name,"../../assets/img/client/$pk_img");
	  
	   $insert_produc = "INSERT INTO `clients` ( `client_img`, `client_name`, `client_edu`, `client_rating`) VALUES ( '$pk_img', '$product_name', '$product_price','$product_rating');";
	   
	   $run_product = mysqli_query($conn, $insert_produc);
	   
	    if($run_product)
		{
			
			echo "<script>alert('client succesfully inserted')</script>";
			echo "<script>window.open('index.php?show_client','_self')</script>";
			
	
		}
	  }
?>