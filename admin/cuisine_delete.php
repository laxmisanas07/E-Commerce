<?php 
include "../config.php";
if(isset($_GET['id']))
{
  $del=mysqli_query($connect,"update fld_cuisine set fld_cuisine_delete=1 where fld_cuisine_id='".$_GET['id']."'") or die(mysqli_error($connect));

    $back="javascript:history.back()";
    if($del)
      {
        echo "<script>";
        echo "alert('Cuisine Name Deleted');";
        echo "window.location.href='cuisine_view.php';";
        echo "</script>";
      }
      else
      {
        echo "<script>";
        echo "alert('Error');";
        echo "window.location.href='cuisine_view.php';";
        echo "</script>";
      }
}
?>