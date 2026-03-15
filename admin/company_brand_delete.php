<?php 
include "../config.php";
if(isset($_GET['id']))
{
	$del=mysqli_query($connect,"update tbl_company_brand set fld_company_brand_delete=1 where fld_company_brand_id='".$_GET['id']."'") or die(mysqli_error($connect));

		$back="javascript:history.back()";
		if($del)
			{
				echo "<script>";
				echo "alert('Company Name Deleted');";
				echo "window.location.href='company_brand_view.php';";
				echo "</script>";
			}
			else
			{
				echo "<script>";
				echo "alert('Error');";
				echo "window.location.href='company_brand_view.php';";
				echo "</script>";
			}
}
?>