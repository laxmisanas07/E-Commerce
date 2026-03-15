<?php 
include "../config.php";
if(isset($_GET['id']))
{
  $del=mysqli_query($connect,"update tbl_diet set fld_diet_delete=1 where fld_diet_id='".$_GET['id']."'") or die(mysqli_error($connect));

    $back="javascript:history.back()";
    if($del)
      {
        echo "<script>";
        echo "alert('Diet Instruction Deleted');";
        echo "window.location.href='diet_instruction_view.php';";
        echo "</script>";
      }
      else
      {
        echo "<script>";
        echo "alert('Error');";
        echo "window.location.href='diet_instruction_view.php';";
        echo "</script>";
      }
}
?>