<?php include'header.php';?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta content="width=device-width, initial-scale=1" name="viewport" />
    <title>E-Commerce - Returns & Refund Policy Update</title>
    <!-- Favicon-->
    <link rel="icon" href="../images/favicon-logo.png" type="image/x-icon">
    <!-- Plugins Core Css -->
    <link href="assets/css/app.min.css" rel="stylesheet">
    <!-- Custom Css -->
    <link href="assets/css/style.css" rel="stylesheet" />
    <!-- You can choose a theme from css/styles instead of get all themes -->
    <link href="assets/css/styles/all-themes.css" rel="stylesheet" />
    <script src="assets/ckeditor/ckeditor.js"></script>
     <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
     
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
                                <h4 class="page-title">Returns & Refund Policy</h4>
                            </li>
                            <li class="breadcrumb-item bcrumb-1">
                                <a href="dashboard.php">
                                    <i class="fas fa-home"></i> Home</a>
                            </li>
                            <li class="breadcrumb-item active">Returns & Refund Policy Update</li>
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
                                                <strong>Returns & Refund Policy</strong> Update</h2>
                                            <ul class="header-dropdown m-r--5">
                                                <li class="dropdown">
                                                    <a href="refund_policy_view.php" class="btn btn-primary" role="button">
                                                        View Description
                                                    </a>
                                                </li>
                                            </ul>
                                        </div>
                                        <hr>
                                        <?php
                                            $view = mysqli_query($connect,"select * from tbl_refund_policy where fld_refund_policy_id='".$_GET['id']."' order by fld_refund_policy_id desc") or die (mysqli_error($connect));
                                            $fetch=mysqli_fetch_array($view);

                                        ?>
                                        <div class="body">
                                            <div class="row clearfix">
                                                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                                    <div class="card">
                                                        <div class="body">
                                                            <form method="post" class="form-horizontal" enctype="multipart/form-data">
                                                                <div class="row clearfix">
                                                                    <div class="col-lg-2 col-md-2 col-sm-4 col-xs-5 form-control-label">
                                                                        <label >Returns & Refund Policy Description<span style="color:red;">*</span></label>
                                                                    </div>
                                                                    <div class="col-lg-10 col-md-10 col-sm-8 col-xs-7">
                                                                        <div class="form-group">
                                                                            <div class="form-line">
                                                                                <textarea name="description" id="description" class="form-control" required=""><?php echo $fetch['fld_refund_policy_description'];?></textarea>
                                                                            </div>
                                                                            <script>
                                                                                CKEDITOR.replace('description');
                                                                            </script>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="row clearfix">
                                                                    <div class="col-lg-12 col-md-12 col-sm-10 col-xs-9">
                                                                        <center>
                                                                        <button type="submit" name="update" class="btn btn-primary m-t-15 waves-effect">Submit</button></center>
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
                    </div>
                </div>
            </div>
        </div>
    </section>

    <?php include'footer.php';?>  

    <?php   
        if(isset($_POST['update']))
        {
            extract($_POST); 

             $adsf="update tbl_refund_policy set 
            fld_refund_policy_description='".$description."'
            where fld_refund_policy_id='".$_GET['id']."'";  
                
                $update=mysqli_query($connect,$adsf) or die(mysqli_error($connect));

                if($update)
                {
                    echo "<script>";
                    echo "alert('Description Update Successfully');";
                    echo "window.location.href='refund_policy_view.php';";
                    echo "</script>";
                }
                else
                {
                    echo "<script>";
                    echo "alert('Oops Error Occured');";
                    echo "window.location.href='refund_policy_view.php';";
                    echo "</script>";
                }                   
        }
    ?>      

