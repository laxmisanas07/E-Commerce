<?php include'header.php';?>
<!DOCTYPE html>
    <script src="https://cdn.ckeditor.com/4.16.1/standard/ckeditor.js"></script>
<html lang="en">
  <head>
    <meta charset="UTF-8">
    <meta content="width=device-width, initial-scale=1" name="viewport" />
    <title>E-Commerce - Proteins</title>
    <!-- Favicon-->
    <link rel="icon" href="../images/favicon-logo.png" type="image/x-icon">
    <!-- Plugins Core Css -->
    <link href="assets/css/app.min.css" rel="stylesheet">
    <!-- Custom Css -->
    <link href="assets/css/style.css" rel="stylesheet" />
    <!-- You can choose a theme from css/styles instead of get all themes -->
    <link href="assets/css/styles/all-themes.css" rel="stylesheet" />
  </head>
  <body class="light">
    <!-- Page Loader -->
    <!-- <div class="page-loader-wrapper">
      <div class="loader">
          <div class="m-t-30">
              <img class="loading-img-spin" src="../../assets/images/loading.png" width="20" height="20" alt="admin">
          </div>
          <p>Please wait...</p>
      </div>
      </div> -->
    <!-- #END# Page Loader -->
    <!-- Overlay For Sidebars -->
    <div class="overlay"></div>
    <!-- #END# Overlay For Sidebars -->

    <section class="content">
      <div class="container-fluid">
        <div class="block-header">
          <div class="row">
            <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
              <ul class="breadcrumb breadcrumb-style ">
                <li class="breadcrumb-item">
                  <h4 class="page-title">Proteins Chart Of Millets</h4>
                </li>
                <li class="breadcrumb-item bcrumb-1">
                  <a href="dashboard.php">
                  <i class="fas fa-home"></i> Home</a>
                </li>
                <li class="breadcrumb-item active">Proteins Chart Of Millets</li>
              </ul>
            </div>
          </div>
        </div>
        <!-- Your content goes here  -->
        <div class="row clearfix">
          <div class="col-lg-12 col-md-12">
            <div class="tab-content">
              <div role="tabpanel" class="tab-pane active">
                <div class="row clearfix">
                  <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <div class="card">
                      <div class="header">
                        <h2>
                          <strong>Proteins Chart</strong> Of Millets
                        </h2>
                        <ul class="header-dropdown m-r--5">
                          <li class="dropdown">
                            <a href="proteins_chart_view.php" class="btn btn-primary" role="button">
                            View Proteins Chart
                            </a>
                          </li>
                        </ul>
                      </div>
                      <div class="body">
                        <form method="POST" class="form-horizontal form-bordered" >
                         
                          <div class="row clearfix">
                            <div class="body table-responsive">
                              <table class="table" id="pd">
                                <tbody>
                                  <tr class="tr-header">
                                    <th><a href="javascript:void(0);" id="addMore" title="Add More"><span class="fa fa-plus text-success"></span></a></th>
                                    <th>Name of Millets<span class="text-danger">*</span> : </th>
                                  </tr>
                                  <tr>
                                    <td><a href='javascript:void(0);' class='remove'><span class='fa fa-minus text-danger'></span></a></td>
                                    <td><input type="text" name="company_brand[]" id="company_brand" placeholder="Enter Name of Millets" class="form-control" required="" ></td>
                                  </tr>
                                </tbody>
                              </table>
                            </div>
                          </div>

                           <div class="row clearfix">
                                    <div class="col-lg-2 col-md-2 col-sm-4 col-xs-5 form-control-label">
                                      <label >Protein Chart<span style="color:red;">*</span></label>
                                    </div>
                                    <div class="col-lg-10 col-md-10 col-sm-8 col-xs-7">
                                      <div class="form-group">
                                        <div class="form-line">
                                          <textarea name="proteins_chart" id="proteins_chart" class="form-control" required=""></textarea>
                                        </div>
                                        <script>
                                          CKEDITOR.replace('proteins_chart');
                                        </script>
                                      </div>
                                    </div>
                                  </div>

                          <div class="row clearfix">
                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                              <center>
                                <button type="submit" name="submit" class="btn btn-primary m-t-15 waves-effect">Submit</button>
                              </center>
                            </div>
                          </div>
                        </form>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

    </section>
    <?php include'footer.php';?>
    <script>
      $(function(){
      $('#addMore').on('click', function() {
                var data = $("#pd tr:eq(1)").clone(true).appendTo("#pd");
                data.find("input").val('');
       });
       $(document).on('click', '.remove', function() {
           var trIndex = $(this).closest("tr").index();
              if(trIndex>1) {
               $(this).closest("tr").remove();
             } else {
               alert("Sorry!! Can't remove first row!");
             }
        });
      });      
    </script>
    <?php
if (isset($_POST['submit'])) {
  

    $status = array();

    $total_sub_product = count($_POST['company_brand']);

    for ($i = 0; $i < $total_sub_product; $i++) {
        if ($_POST['company_brand'][$i] != "") {
            $product_subcategory1 = $_POST['company_brand'][$i];
            $product_subcategory = ucwords(strtolower($product_subcategory1));

            $stmt = $connect->prepare("SELECT fld_proteins_id, fld_proteins_name, fld_proteins_chart FROM tbl_proteins_chart WHERE fld_proteins_name = ? AND fld_proteins_delete = 0");
            $stmt->bind_param("s", $product_subcategory);
            $stmt->execute();
            $result = $stmt->get_result();

            if ($result->num_rows > 0) {
                echo "<script>";
                echo "alert('Proteins Is Already Exists');";
                echo "window.location.href='proteins_chart_view.php';";
                echo "</script>";
            } else {
                $insert_stmt = $connect->prepare("INSERT INTO tbl_proteins_chart (fld_proteins_name, fld_proteins_chart) VALUES (?, ?)");
                $insert_stmt->bind_param("ss", $product_subcategory, $_POST['proteins_chart']);
                $insert_result = $insert_stmt->execute();

                if ($insert_result) {
                    $status[] = 1;
                } else {
                    echo "<script>";
                    echo "alert('Proteins Not Added Successfully');";
                    echo "window.location.href='proteins_chart_view.php';";
                    echo "</script>";
                }
            }
        }
    }

    if (isset($status) && in_array(1, $status)) {
        echo "<script>";
        echo "alert('Proteins Added Successfully');";
        echo "window.location.href='proteins_chart_view.php';";
        echo "</script>";
    }
}
?>
