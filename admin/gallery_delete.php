<?php

include "../config.php";


if(isset($_GET['id'])) {

    $photo_id = mysqli_real_escape_string($connect, $_GET['id']);

    // Update query to mark photo as deleted
    $delete_query = "UPDATE tbl_photo SET fld_photo_delete = 1 WHERE fld_photo_id = '$photo_id'";


    $delete_result = mysqli_query($connect, $delete_query);


    if($delete_result) {
        // Image successfully deleted
        echo '<script type="text/javascript">';
        echo "alert('Image Deleted');";
        echo 'window.location.href = "gallery_view.php";';
        echo "</script>";
    } else {
  
        echo '<script type="text/javascript">';
        echo "alert('Error: Image Not Deleted');";
        echo 'window.location.href = "gallery_view.php";';
        echo "</script>";
    }
} else {

    echo '<script type="text/javascript">';
    echo "alert('Error: Photo ID not provided');";
    echo 'window.location.href = "gallery_view.php";';
    echo "</script>";
}
?>
