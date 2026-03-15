<?php 
include "../config.php";
if(isset($_GET['id']))
{
  $del=mysqli_query($connect,"update tbl_proteins_chart set fld_proteins_delete=1 where fld_proteins_id='".$_GET['id']."'") or die(mysqli_error($connect));

    $back="javascript:history.back()";
    if($del)
      {
        echo "<script>";
        echo "alert('Proteins Deleted');";
        echo "window.location.href='proteins_chart_view.php';";
        echo "</script>";
      }
      else
      {
        echo "<script>";
        echo "alert('Error');";
        echo "window.location.href='proteins_chart_view.php';";
        echo "</script>";
      }
}
?>