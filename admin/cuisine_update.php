<?php
include "../config.php";
if (isset($_POST['update'])) 
    {
        extract($_POST);

        $product_category1=$_POST['cuisine_name'];
        $product_category=ucwords(strtolower($product_category1));
        $coulmn=array();
      $query1="Update fld_cuisine set fld_cuisine_name='".$cuisine_name."' where fld_cuisine_id='".$_GET['fld_cuisine_id']."' ";
        if (mysqli_num_rows($query1)==1) 
        {
          echo '<script type="text/javascript">'; 
          echo 'alert("Product Category Name Is Already Exist");';
          echo "window.location.href = 'cuisine_view.php';";
          echo '</script>'; 

        }    
        else
        {
            $query="Update fld_cuisine set fld_cuisine_name='".$cuisine_names."' where fld_cuisine_id='".$_GET['fld_cuisine_id']."' ";
            //echo $query."<br>";
            $row=mysqli_query($connect,$query) or die(mysqli_error($connect));
            if ($row) 
            {
              echo '<script type="text/javascript">';
              echo "alert('Cuisine added Updated');";
              echo 'window.location.href = "cuisine_view.php";';
              echo "</script>";

            }
           else
            {
              echo '<script type="text/javascript">';
              echo "alert('Error in Cuisine');";
              echo 'window.location.href = "cuisine_view.php";';
              echo "</script>";
               
            }
        }    
    }      

?>
