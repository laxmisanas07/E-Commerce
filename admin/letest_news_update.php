<?php
include "../config.php";
if (isset($_POST['update'])) 
{
    extract($_POST);

    $product_category1 = $_POST['heding'];
    $product_category = ucwords(strtolower($product_category1));
    $link = $_POST['link']; // New field 'link'
    $column = array();

    $checkQuery = "SELECT news_id FROM tbl_news WHERE news_id='".$_GET['news_id']."' AND fld_heding='".$heding."'";
    $checkResult = mysqli_query($connect, $checkQuery) or die(mysqli_error($connect));

    if (mysqli_num_rows($checkResult) > 0) 
    {
        echo '<script type="text/javascript">'; 
        echo 'alert("Letest News Is Already Exist");';
        echo "window.location.href = 'letest_news_view.php';";
        echo '</script>'; 
    }    
    else
    {
        $updateQuery = "UPDATE tbl_news SET fld_heding='".$heding."', fld_link='".$link."' WHERE news_id='".$_GET['news_id']."' ";
        $row = mysqli_query($connect, $updateQuery) or die(mysqli_error($connect));

        if ($row) 
        {
            echo '<script type="text/javascript">';
            echo "alert('Letest News and Link Updated');";
            echo 'window.location.href ="letest_news_view.php";';
            echo "</script>";
        }
        else
        {
            echo '<script type="text/javascript">';
            echo "alert('Error in Updating Name and Link');";
            echo 'window.location.href ="letest_news_view.php";';
            echo "</script>";
        }
    }    
}      
?>
