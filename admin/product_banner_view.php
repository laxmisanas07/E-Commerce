<?php include'header.php';?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta content="width=device-width, initial-scale=1" name="viewport" />
    <title>E-Commerce - Product Banner</title>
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
                                <h4 class="page-title">Product Banner</h4>
                            </li>
                            <li class="breadcrumb-item bcrumb-1">
                                <a href="dashboard.php">
                                    <i class="fas fa-home"></i> Home</a>
                            </li>
                            <li class="breadcrumb-item active">Banner</li>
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
                                                <strong>Banner</strong> </h2>
                                            <ul class="header-dropdown m-r--5">
                                                <li class="dropdown">
                                                    <a href="product_banner_add.php" class="btn btn-primary" role="button">
                                                        Add Banner
                                                    </a>
                                                </li>
                                            </ul>
                                        </div><hr>
                                        <div class="body">
                                            <div class="bootstrap snippet">
                                                <section id="portfolio" class="gray-bg padding-top-bottom">
                                                    <div class="projects-container scrollimation in">
                                                        <div class="row">
                                                            <?php
                                                                $view = mysqli_query($connect,"select p.*,pc.* from tbl_product_banner p,tbl_product_category pc where p.fld_product_category_id=pc.fld_product_category_id and p.fld_product_banner_delete=0 order by p.fld_product_banner_id desc") or die (mysqli_error($connect));
                                                                while ($fetch=mysqli_fetch_array($view))
                                                                {
                                                                    extract($fetch);

                                                            ?>
                                                            <article class="col-md-3 col-sm-6 portfolio-item web-design apps psd">
                                                                <div class="portfolio-thumb in">
                                                                    <a href="#" class="main-link">
                                                                        <img class="img-responsive img-center"
                                                                            src="../images/banner/<?php echo $fetch['fld_product_banner_image']?>" alt="" width="100%">
                                                                            <span class="project-title"><?php echo $fetch['fld_product_category_name']?></span>
                                                                        <span class="overlay-mask"></span>
                                                                    </a>

                                                                    <a class="enlarge cboxElement" href="product_banner_update.php?id=<?php echo $fetch['fld_product_banner_id']; ?>" title="Banner Update"><i class="fa fa-edit fa-fw"></i></a>
                                                                    <a class="link" href="product_banner_delete.php?id=<?php echo $fetch['fld_product_banner_id']; ?>" title="Banner Delete"><i class="fa fa-trash fa-fw"></i></a>
                                                                </div>
                                                            </article>
                                                            <?php }?>
                                                        </div>
                                                    </div>
                                                </section>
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
    <script type="text/javascript">
        $(document).ready(function(){
            //Image file input change event
            $("#fld_banner_image").change(function(){
                readImageData(this);//Call image read and render function
            });
        });
        function readImageData(imgData){
            if (imgData.files && imgData.files[0]) {
                var readerObj = new FileReader();
                readerObj.onload = function (element) {
                    $('#preview_img').attr('src', element.target.result);
                }
                readerObj.readAsDataURL(imgData.files[0]);
            }
        }
    </script>
