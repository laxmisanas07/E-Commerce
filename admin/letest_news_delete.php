<?php 
include "../config.php";
if(isset($_GET['id']))
{
  $del=mysqli_query($connect,"update tbl_news set fld_link_delete=1 where news_id='".$_GET['id']."'") or die(mysqli_error($connect));

    $back="javascript:history.back()";
    if($del)
      {
        echo "<script>";
        echo "alert('Letest Exist Deleted');";
        echo "window.location.href='letest_news_view.php';";
        echo "</script>";
      }
      else
      {
        echo "<script>";
        echo "alert('Error');";
        echo "window.location.href='letest_news_view.php';";
        echo "</script>";
      }
}
?>