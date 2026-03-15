<?php include'header.php';?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta content="width=device-width, initial-scale=1" name="viewport" />
    <title>E-Commerce - Product Photo Update</title>
    <!-- Favicon-->
    <link rel="icon" href="../images/favicon-logo.png" type="image/x-icon">
    <!-- Plugins Core Css -->
    <link href="assets/css/app.min.css" rel="stylesheet">
    <!-- Custom Css -->
    <link href="assets/css/style.css" rel="stylesheet" />
    <!-- You can choose a theme from css/styles instead of get all themes -->
    <link href="assets/css/styles/all-themes.css" rel="stylesheet" />
    <style>
            .preview_box{clear: both; padding: 5px; margin-top: 10px; text-align:left;}
            .preview_box img{max-width: 100px; max-height: 100px;}
        </style>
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
                                <h4 class="page-title">Product</h4>
                            </li>
                            <li class="breadcrumb-item bcrumb-1">
                                <a href="dashboard.php">
                                    <i class="fas fa-home"></i> Home</a>
                            </li>
                            <li class="breadcrumb-item active">Product Photo Update</li>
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
                                                <strong>Product</strong> Photo Update</h2>
                                            <ul class="header-dropdown m-r--5">
                                                <li class="dropdown">
                                                    <a href="product_view.php" class="btn btn-primary" role="button">
                                                        View Product
                                                    </a>
                                                </li>
                                            </ul>
                                        </div><hr>
                                        <?php 
                                            $query="select * from tbl_product where fld_product_id='".$_GET['id']."' and fld_product_delete=0 ";
                                            $view=mysqli_query($connect,$query);
                                            $fetch=mysqli_fetch_array($view);
                                            extract($fetch);
                                        ?>
                                        <div class="body">
                                                <div class="row clearfix">
                                                    <?php 
                                                        $sel=mysqli_query($connect,"select * from tbl_product_photo where fld_product_id='".$_GET['id']."' and fld_product_photo_delete=0 ") or die(mysqli_error($connect));
                                                        while($fetch=mysqli_fetch_array($sel))
                                                        {
                                                     ?>
                                                    <div class="col-md-2">
                                                        <img src="../images/product/<?php echo $fetch['fld_product_photo'];?>" class="img-responsive" width="100%">
                                                        <br>
                                                        <center><a href="product_photo_delete.php?photo_id=<?php echo $fetch['fld_product_photo_id']; ?>&product_id=<?php echo $_GET['id']; ?>" class="btn btn-danger" onclick="return confirm('Are you sure you want to delete')">Delete</a></center>
                                                    </div>              

                                                    <?php } ?>
                                                </div>
                                                <hr>
                                                <form method="post">
                                                    <div class="row">
                                                        <div class="col-md-12">
                                                            <div class="form-group">
                                                                <center>                        
                                                                    <button type="submit" class="btn btn-success" name="update">Update</button>
                                                                </center>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </form>
                                                <?php if(isset($_POST['update'])) 
                                                    {
                                                            echo "<script>";
                                                            echo "alert('Photo Updated Successfully');";
                                                            echo "window.location.href='product_view.php';";
                                                            echo "</script>";
                                                    }
                                                ?>
                                                <hr>
                                            <form method="post" onsubmit="return validateForm()" name="myForm" class="form-horizontal" enctype="multipart/form-data">
                                                <div class="row clearfix">
                                                    <div class="col-lg-2 col-md-2 col-sm-4 col-xs-5 form-control-label">
                                                        <label>Add New Photo<span style="color:red;">*</span></label>
                                                    </div>
                                                    <div class="col-lg-10 col-md-10 col-sm-8 col-xs-7">
                                                        <div class="form-group">
                                                            <div class="form-line">
                                                                <input class="form-control" name="files[]" id="fileupload" type="file" multiple="" accept=" .jpg , .jpeg , .png " >
                                                            </div>
                                                        </div> <br>
                                                        <div class="row">
                                                            <div id="dvPreview"></div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <hr>
                                                <div class="row">
                                                    <div class="col-md-12">
                                                        <div class="form-group">
                                                            <center>                        
                                                                <button type="submit" class="btn btn-success" name="submit">Update</button>
                                                            </center>
                                                        </div>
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
<script language="javascript" type="text/javascript">
            $(function () {
                $("#fileupload").change(function () {
                    if (typeof (FileReader) != "undefined") {
                        var dvPreview = $("#dvPreview");
                        dvPreview.html("");
                        var regex = /^([a-zA-Z0-9()\s_\\.\-:])+(.jpg|.jpeg|.gif|.png|.bmp)$/;
                        $($(this)[0].files).each(function () {
                            var file = $(this);
                            if (regex.test(file[0].name.toLowerCase())) {
                                var reader = new FileReader();
                                reader.onload = function (e) {
                                    var img = $("<img />");
                                    img.attr("style", "height:100px;width: 100px");
                                    img.attr("src", e.target.result);
                                    dvPreview.append(img);
                                }
                                reader.readAsDataURL(file[0]);
                            } else {
                                alert(file[0].name + " is not a valid image file.");
                                dvPreview.html("");
                                return false;
                            }
                        });
                    } else {
                        alert("This browser does not support HTML5 FileReader.");
                    }
                });
            });
        </script>
    <?php
        if(isset($_POST['submit']))
        {
            extract($_POST);    

                $product_id=$_GET['id'];


                if(isset($_FILES['files']))
                {
            
                    foreach($_FILES['files']['tmp_name'] as $key => $tmp_name )
                    {
                        $file_name = $key.$_FILES['files']['name'][$key];
                        $file_size =$_FILES['files']['size'][$key];
                        $file_tmp =$_FILES['files']['tmp_name'][$key];
                        $file_type=$_FILES['files']['type'][$key];  

                        $slider_image=uniqid().$file_name;
                       
                       $extension = strtolower(pathinfo($slider_image,PATHINFO_EXTENSION));

                       if($extension=="jpg" || $extension=="jpeg" || $extension=="png")
                        {  
                         
                            $query="INSERT into tbl_product_photo (fld_product_id, fld_product_photo) VALUES('$product_id','$slider_image') ";

                            $desired_dir="../images/product/";
                            move_uploaded_file($file_tmp,"$desired_dir".$slider_image);

                            $add2=mysqli_query($connect,$query); 

                            $save = "$desired_dir" . $slider_image; //This is the new file you saving
                            $file = "$desired_dir" . $slider_image; //This is the original file

                            list($width, $height) = getimagesize($file) ;

                            $modwidth = 500;                  
                            $modheight = 500;
                            $tn = imagecreatetruecolor($modwidth, $modheight) ;
                            if($extension=="jpg" || $extension=="jpeg" )
                            {
                                $image = imagecreatefromjpeg($file);
                                imagecopyresampled($tn, $image, 0, 0, 0, 0, $modwidth, $modheight, $width, $height) ;
                                imagejpeg($tn, $save, 100); 
                            }
                            else 
                            if($extension=="png")
                            {
                                $image = imagecreatefrompng($file);
                                imagecopyresampled($tn, $image, 0, 0, 0, 0, $modwidth, $modheight, $width, $height) ;
                                imagepng( $tn, $save, 9 );
                            }
                            
                        }
                   
                    }
                }

                if($add2)
                {
                    echo "<script>";
                    echo "alert('Record Inserted Successfully');";
                    echo "window.location.href='product_view.php';";
                    echo "</script>";
                }
                else
                {
                    echo "<script>";
                    echo "alert('Oops Error Occured');";
                    echo "window.location.href='product_view.php';";
                    echo "</script>";
                }   
                
        }

    ?>