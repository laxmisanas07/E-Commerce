<?php include'header.php';?>
<!DOCTYPE html>
<html lang="en">
  <head>
      <script src="https://cdn.ckeditor.com/4.16.1/standard/ckeditor.js"></script>
    <meta charset="UTF-8">
    <meta content="width=device-width, initial-scale=1" name="viewport" />
    <title>E-Commerce - Product Category Add</title>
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
                  <h4 class="page-title">Diet Instruction</h4>
                </li>
                <li class="breadcrumb-item bcrumb-1">
                  <a href="dashboard.php">
                  <i class="fas fa-home"></i> Home</a>
                </li>
                <li class="breadcrumb-item active">Add Diet Instruction</li>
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
                          <strong></strong> Diet Instruction
                        </h2>
                        <ul class="header-dropdown m-r--5">
                          <li class="dropdown">
                            <a href="diet_instruction_view.php" class="btn btn-primary" role="button">
                            View Diet Instruction
                            </a>
                          </li>
                        </ul>
                      </div>
                      <div class="body">
                        <form method="POST" class="form-horizontal form-bordered" onsubmit="return validateForm()" enctype="multipart/form-data">
                          <div class="row clearfix">
                            <div class="body table-responsive">
                              <table class="table" id="pd">
                                <tbody>
                                 

                                   <div class="row clearfix">
                                    <div class="col-lg-2 col-md-2 col-sm-4 col-xs-5 form-control-label">
                                      <label >Diet Instruction<span style="color:red;">*</span></label>
                                    </div>
                                    <div class="col-lg-10 col-md-10 col-sm-8 col-xs-7">
                                      <div class="form-group">
                                        <div class="form-line">
                                          <textarea name="diet_instruction[]" id="diet_instruction" class="form-control" required=""></textarea>
                                        </div>
                                        <script>
                                          CKEDITOR.replace('diet_instruction');
                                        </script>
                                      </div>
                                    </div>
                                  </div>

                                  
                                </tbody>
                              </table>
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
   
    <?php 
  if (isset($_POST['submit'])) {                    
      extract($_POST);
      $status = array();
  
      $total_title = count($_POST['diet_instruction']);
  
      for($i = 0; $i < $total_title; $i++) {
          if($_POST['diet_instruction'][$i] != "") {
              $prod1 = $_POST['diet_instruction'][$i];
              $title = ucwords(strtolower($prod1));
  
              $pd = mysqli_query($connect, "SELECT * FROM tbl_diet WHERE fld_diet_instruction = '".$title."'");
              if(mysqli_num_rows($pd) > 0) {                  
                  echo "<script>";
                  // echo "alert('Title Is Already Exists');";
                  // echo "window.location.href='.php';";
                  echo "</script>";
              } else {
                  $query = "INSERT INTO tbl_diet (fld_diet_instruction, fld_diet_delete) VALUES ('".$title."', '0')";
                  $result = mysqli_query($connect, $query) or die(mysqli_error($connect));
  
                  if(!empty($result)) {
                      $status[] = 1;                 
                  } else {
                      echo "<script>";
                      echo "alert('Product Category not added successfully');";
                      echo "window.location.href='diet_instruction_view.php';";
                      echo "</script>";
                  }
              }
          }
      }  
  
      if(isset($status) && in_array('1', $status)) {  
          echo "<script>";
          echo "alert('Diet Instruction added successfully');";
          echo "window.location.href='diet_instruction_view.php';";
          echo "</script>";
      }              
  }             
?>
