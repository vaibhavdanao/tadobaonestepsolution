
<form method="post"  enctype="multipart/form-data">
	<div class="form-group">


<h2>Insert new packeges</h2>
<label style="float: right;"><b>first image on index 600*450</b></label>
<input class="form-control" type="file" name="pk_img" placeholder="image.."required//>

<label style="float: right; color: red;">first detail image 500*500</label>
<input class="form-control" type="file" name="pk_img1" placeholder="1st info image "required//>
<textarea class="form-control"  name="product_info1" placeholder="product_information" required//></textarea>

<label style="float: right; color:green;">second detail image 500*500</label>
<input class="form-control" type="file" name="pk_img2" placeholder="2nd info image "required//>
<textarea class="form-control"  name="product_info2" placeholder="product_information"required//></textarea>

<label style="float: right; color: blue;">Third detail image 500*500</label>
<input class="form-control" type="file" name="pk_img3" placeholder="3rd info image "required//>
<textarea class="form-control"  name="product_info3" placeholder="product_information"required//></textarea>

<label style="float: right; color: orange;">forth detail image 500*500</label>
<input class="form-control" type="file" name="pk_img4" placeholder="4st info image "required//>
<textarea class="form-control"  name="product_info4" placeholder="product_information"required//></textarea>

<input class="btn btn-danger" type="submit" name="insert_product" value="insert" />
</div>
</form>

<?php
if(isset($_POST['insert_product']))
  {
	  global $conn;
	  //text data variabal
	  $product_info1 = $_POST['product_info1'];
      $product_info2 = $_POST['product_info2'];
	  $product_info3 = $_POST['product_info3'];
	  $product_info4 = $_POST['product_info4'];
	 
	  //image name
	  $pk_img  = $_FILES['pk_img']['name'];
	  $pk_img1 = $_FILES['pk_img1']['name'];
	  $pk_img2 = $_FILES['pk_img2']['name'];
	  $pk_img3 = $_FILES['pk_img3']['name'];
	  $pk_img4 = $_FILES['pk_img4']['name'];
	 

	  //image temprary name
	   $temp_name = $_FILES['pk_img']['tmp_name'];
	   $temp_name1 = $_FILES['pk_img1']['tmp_name'];
	   $temp_name2 = $_FILES['pk_img2']['tmp_name'];
	   $temp_name3 = $_FILES['pk_img3']['tmp_name'];
	   $temp_name4 = $_FILES['pk_img4']['tmp_name'];
	  
	   //upload images
	   move_uploaded_file($temp_name,"../../assets/img/packeges/$pk_img");
	   move_uploaded_file($temp_name1,"../../assets/img/packeges/$pk_img1");
	   move_uploaded_file($temp_name2,"../../assets/img/packeges/$pk_img2");
	   move_uploaded_file($temp_name3,"../../assets/img/packeges/$pk_img3");
	   move_uploaded_file($temp_name4,"../../assets/img/packeges/$pk_img4");

	   $insert_produc = "INSERT INTO `packeges` (`pk_id`, `pk_img`, `pk_detail`, `pk_img1`, `pk_img2`, `pk_img3`, `pk_img4`, `detail_2`, `detail_3`, `detail_4`) VALUES (NULL, '$pk_img', '$product_info1', '$pk_img1', '$pk_img2', '$pk_img3', '$pk_img4', '$product_info2', '$product_info3', '$product_info4');";
	   
	   $run_product = mysqli_query($conn, $insert_produc);
	   
	    if($run_product)
		{
			
			echo "<script>alert('packege succesfully inserted')</script>";
			echo "<script>window.open('index.php?show_pack','_self')</script>";
			
	
		}
	  }
?>