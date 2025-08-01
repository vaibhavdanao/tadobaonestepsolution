
<form method="post"  enctype="multipart/form-data">
	<div class="form-group">


<h2>Insert new products</h2>
<label style="float: right;"><b> Image on index 600*450</b></label>
<input class="form-control" type="file" name="pk_img" placeholder="image.."required//>

<input type="text" class="form-control"  name="product_name" placeholder="product_name" required//></textarea>
<input type="text" class="form-control"  name="product_price" placeholder="product_price" required//>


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
	 
	  //image name
	  $pk_img  = $_FILES['pk_img']['name'];
	  
	 

	  //image temprary name
	   $temp_name = $_FILES['pk_img']['tmp_name'];
	   
	   //upload images
	   move_uploaded_file($temp_name,"../../assets/img/products/$pk_img");
	  
	   $insert_produc = "INSERT INTO `products` (`pro_id`, `pro_img`, `pro_name`, `pro_price`) VALUES (NULL, '$pk_img', '$product_name', '$product_price');";
	   
	   $run_product = mysqli_query($conn, $insert_produc);
	   
	    if($run_product)
		{
			
			echo "<script>alert('product succesfully inserted')</script>";
			echo "<script>window.open('index.php?show_products','_self')</script>";
			
	
		}
	  }
?>