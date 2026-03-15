<?php 
include "../config.php";
if(isset($_GET['id']))
{
	$sts = $_GET['sts'];
	$del=mysqli_query($connect,"update fld_receipe set is_approved='$sts' where id='".$_GET['id']."'") or die(mysqli_error($connect));

		if($del)
			{
				echo "<script>";
				echo "alert('Updated');";
				echo "window.location.href='receipe_view.php';";
				echo "</script>";
			}
			else
			{
				echo "<script>";
				echo "alert('Error');";
				echo "window.location.href='receipe_view.php';";
				echo "</script>";
			}
}
?>