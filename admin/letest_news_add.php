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
                  <h4 class="page-title">Letest News</h4>
                </li>
                <li class="breadcrumb-item bcrumb-1">
                  <a href="dashboard.php">
                  <i class="fas fa-home"></i> Home</a>
                </li>
                <li class="breadcrumb-item active">Add Letest News</li>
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
                          <strong>Letest</strong> News
                        </h2>
                        <ul class="header-dropdown m-r--5">
                          <li class="dropdown">
                            <a href="letest_news_view.php" class="btn btn-primary" role="button">
                            View Letest News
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
                                      <label>Hedding<span style="color:red;">*</span></label>
                                    </div>
                                    <div class="col-lg-10 col-md-10 col-sm-8 col-xs-7">
                                      <div class="form-group">
                                        <div class="form-line">
                                          <input type="text" name="heding" id="heding" class="form-control" placeholder="Enter Hedding" required="" value="" oninput="">
                                        </div>
                                      </div>
                                    </div>
                                  </div>
                                  <div class="row clearfix">
                                    <div class="col-lg-2 col-md-2 col-sm-4 col-xs-5 form-control-label">
                                      <label>Link<span style="color:red;">*</span></label>
                                    </div>
                                    <div class="col-lg-10 col-md-10 col-sm-8 col-xs-7">
                                      <div class="form-group">
                                        <div class="form-line">
                                          <input type="text" name="link" id="link" class="form-control" placeholder="Enter Link" required="" value="" oninput="">
                                        </div>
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

    if(isset($_POST['submit']))
    {
        extract($_POST);   

                   
           echo  $query="INSERT into tbl_news (fld_heding,fld_link) VALUES('$heding','$link') ";
             $add2=mysqli_query($connect,$query); 

        if($add2)
                          {
       echo '<script type="text/javascript">';
       echo " alert('Letest News Added Successfully.');";
       echo 'window.location.href = "letest_news_view.php";';
       echo '</script>';
  
                      }
                     else
                     {
       echo '<script type="text/javascript">';
       echo " alert('Letest News Added Successfully.');";
       echo 'window.location.href = "letest_news_view.php";';
       echo '</script>';
                        
  
                     }


    }

?>