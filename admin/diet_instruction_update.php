<?php
include "../config.php";
if (isset($_POST['update'])) 
{
    extract($_POST);

    $product_category1=$_POST['diet_instruction'];
    $product_category=ucwords(strtolower($product_category1));
    $coulmn=array();

    $checkQuery = "SELECT fld_diet_id FROM tbl_diet WHERE fld_diet_id='".$_GET['fld_diet_id']."' AND fld_diet_instruction='".$diet_instruction."'";
    $checkResult = mysqli_query($connect, $checkQuery) or die(mysqli_error($connect));

    if (mysqli_num_rows($checkResult) > 0) 
    {
        echo '<script type="text/javascript">'; 
        echo 'alert("Diet Instruction Is Already Exist");';
        echo "window.location.href = 'diet_instruction_view.php';";
        echo '</script>'; 
    }    
    else
    {
        $updateQuery = "UPDATE tbl_diet SET fld_diet_instruction='".$diet_instruction."' WHERE fld_diet_id='".$_GET['fld_diet_id']."' ";
        $row=mysqli_query($connect,$updateQuery) or die(mysqli_error($connect));

        if ($row) 
        {
            echo '<script type="text/javascript">';
            echo "alert('Diet Instruction Updated');";
            echo 'window.location.href ="diet_instruction_view.php";';
            echo "</script>";
        }
        else
        {
            echo '<script type="text/javascript">';
            echo "alert('Error in Diet Instruction');";
            echo 'window.location.href ="diet_instruction_view.php";';
            echo "</script>";
        }
    }    
}      
?>
