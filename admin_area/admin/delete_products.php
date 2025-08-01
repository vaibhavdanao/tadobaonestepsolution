
<?php
include ("../../db/db.php");
 global $db;
if(isset($_GET['pk_id']))
{
	$del_ct = $_GET['pk_id'];
	$del_cvt = "delete from products where pro_id='$del_ct'";
	$run_del =mysqli_query($conn,$del_cvt);
	
	if($run_del)
	{
		
		echo "<script>alert(' you delete this product...???')</script>";
		echo "<script>window.open('index.php?show_products','_self')</script>";
	}
	
}
