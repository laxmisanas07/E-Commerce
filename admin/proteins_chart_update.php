<script src="https://cdn.ckeditor.com/4.16.1/standard/ckeditor.js"></script>
<?php
include "../config.php";
if (isset($_POST['update'])) {
    extract($_POST);

    $product_name = $_POST['proteins_name'];
    $sub_product_name1 = $_POST['proteins_chart'];
    $sub_product = ucwords(strtolower($sub_product_name1));
    $coulmn = array();
    $query1 = mysqli_query($connect, "SELECT * FROM tbl_proteins_chart WHERE fld_proteins_name='" . $sub_product . "' AND fld_proteins_id='" . $_POST['proteins_chart'] . "' AND fld_proteins_id!='" . $_GET['proteins_chart'] . "' AND fld_proteins_delete=0 ");

    // Check if the query executed successfully
    if (!$query1) {
        echo "Error: " . mysqli_error($connect);
        exit; // Stop execution if there's an error
    }

    // Check if there are any rows returned
    if (mysqli_num_rows($query1) == 1) {
        echo '<script type="text/javascript">';
        echo 'alert("Proteins Is Already Exist");';
        echo "window.location.href = 'proteins_chart_view.php';";
        echo '</script>';
    } else {
        $query = "UPDATE tbl_proteins_chart SET fld_proteins_name='" . $proteins_name . "', fld_proteins_chart='" . $proteins_chart . "' WHERE fld_proteins_id='" . $_GET['proteins_chart'] . "' ";

        // Execute the update query
        $row = mysqli_query($connect, $query) or die(mysqli_error($connect));

        if ($row) {
            echo '<script type="text/javascript">';
            echo "alert('Proteins Updated');";
            echo 'window.location.href = "proteins_chart_view.php";';
            echo "</script>";
        } else {
            echo '<script type="text/javascript">';
            echo "alert('Proteins Updating');";
            echo 'window.location.href = "proteins_chart_view.php";';
            echo "</script>";
        }
    }
}
?>
