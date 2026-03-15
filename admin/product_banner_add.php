<?php include'header.php';?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta content="width=device-width, initial-scale=1" name="viewport" />
    <title>E-Commerce - Product Banner Add</title>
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
                                <h4 class="page-title">Product Banner</h4>
                            </li>
                            <li class="breadcrumb-item bcrumb-1">
                                <a href="dashboard.php">
                                    <i class="fas fa-home"></i> Home</a>
                            </li>
                            <li class="breadcrumb-item active">Add Banner</li>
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
                                                <strong>Banner</strong> Add</h2>
                                            <ul class="header-dropdown m-r--5">
                                                <li class="dropdown">
                                                    <a href="product_banner_view.php" class="btn btn-primary" role="button">
                                                        View Banner
                                                    </a>
                                                </li>
                                            </ul>
                                        </div><hr>
                                        <div class="body">
                                            <form method="POST" class="form-horizontal form-bordered" onsubmit="return validateForm()" enctype="multipart/form-data">
                                                <div class="row clearfix">
                                                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                                        <div class="row clearfix">
                                                            <div class="col-lg2 col-md-2 col-sm-4 col-xs-5 form-control-label">
                                                                <label>Product Category<span style="color:red;">*</span></label>
                                                            </div>
                                                            <div class="col-lg-10 col-md-10 col-sm-8 col-xs-7">
                                                                <div class="form-group default-select select2Style">
                                                                    <select class="form-control select2" data-placeholder="Select" name="product_category" id="product_category" required="">
                                                                        <option value="">Select Product Category</option>
                                                                        <?php
                                                                            $query=mysqli_query($connect,"select * from tbl_product_category where fld_product_category_delete=0 order by fld_product_category_name asc ");
                                                                        
                                                                            while($row=mysqli_fetch_assoc($query))
                                                                            {
                                                                                extract($row);
                                                                         ?>
                                                                        <option value="<?php echo $row['fld_product_category_id'];?>"><?php echo $row['fld_product_category_name'];?></option>
                                                                    <?php }?>
                                                                    </select>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="row clearfix">
                                                    <div class="col-lg-2 col-md-2 col-sm-4 col-xs-5 form-control-label">
                                                        <label>Product Banner Name<span style="color:red;">*</span></label>
                                                    </div>
                                                    <div class="col-lg-10 col-md-10 col-sm-8 col-xs-7">
                                                        <div class="form-group">
                                                            <div class="form-line">
                                                                <input type="text" name="product_banner_name" id="product_banner_name" class="form-control"  placeholder="Enter banner name" required="">
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="row clearfix">
                                                    <div class="col-lg-2 col-md-2 col-sm-4 col-xs-5 form-control-label">
                                                        <label>Photo<span style="color:red;">*</span></label>
                                                    </div>
                                                    <div class="col-lg-10 col-md-10 col-sm-8 col-xs-7">
                                                        <div class="row">
                                                            <div class="preview_box">
                                                                <img id="preview_img" src="../images/No-image-full.jpg" height="100" width="100" />
                                                            </div>
                                                        </div>
                                                        
                                                        <div class="form-group">
                                                            <div class="form-line">
                                                                <input class="form-control" name="fld_product_banner_image" id="image" type="file" required="" onchange="return fileValidation()">
                                             
                                                            </div>
                                                            <script>
                                                                function fileValidation() {
                                                                    var fileInput =
                                                                        document.getElementById('image');

                                                                        var filePath = fileInput.value;

                                                                        // Allowing file type 
                                                                        var allowedExtensions =
                                                                            /(\.jpg|\.jpeg|\.png)$/i;

                                                                        if (!allowedExtensions.exec(filePath)) {
                                                                            alert('Invalid Image type');    
                                                                            fileInput.value = '';
                                                                            return false;
                                                                        }
                                                                    }
                                                            </script>
                                                        </div>
                                                        <span style="color: red;" >Please upload image png, jpg, jpeg Format in Width 300 X Height 300 Size. </span> 
                                                    </div>
                                                </div>
                                                <div class="row clearfix">
                                                    <div class="col-lg-2 col-md-2 col-sm-4 col-xs-5 form-control-label">
                                                        <label >Banner Description</label>
                                                    </div>
                                                    <div class="col-lg-10 col-md-10 col-sm-8 col-xs-7">
                                                        <div class="form-group">
                                                            <div class="form-line">
                                                                <textarea rows="3" name="description" id="description" class="form-control no-resize" placeholder="Please type banner description"></textarea>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="row clearfix">
                                                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                                        <center>
                                                        <button type="submit" name="submit" class="btn btn-primary m-t-15 waves-effect">Submit</button></center>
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

    <script type="text/javascript">
        $(document).ready(function(){
            //Image file input change event
            $("#image").change(function(){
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

<?php 

    if(isset($_POST['submit']))
    {
        extract($_POST);

        $name=$_FILES['fld_product_banner_image']['name'];
        $size=$_FILES['fld_product_banner_image']['size'];
        $type=$_FILES['fld_product_banner_image']['type'];
        $temp=$_FILES['fld_product_banner_image']['tmp_name'];

        $extension1 = strtolower(pathinfo($name,PATHINFO_EXTENSION));

        if($extension1=="jpg" || $extension1=="jpeg" || $extension1=="png")
        {
            if($name)
            {
                $desired_dir="../images/banner/";             
                $fld_logo=uniqid().$name;
                $extension = strtolower(pathinfo($fld_logo,PATHINFO_EXTENSION));
                
                 move_uploaded_file($temp,"$desired_dir/".$fld_logo);
                // $a1 = $a;
                $save = "$desired_dir" . $fld_logo; //This is the new file you saving
                $file = "$desired_dir" . $fld_logo; //This is the original file

                list($width, $height) = getimagesize($file) ;

                $modwidth = 268.5;
                $modheight = 268.5;
                $tn = imagecreatetruecolor($modwidth, $modheight) ;
                if($extension=="jpg" || $extension=="jpeg" )
                {
                    $image = imagecreatefromjpeg($file);
                    imagecopyresampled($tn, $image, 0, 0, 0, 0, $modwidth, $modheight, $width, $height) ;
                    imagejpeg($tn, $save, 100); 
                }
                else if($extension=="png")
                {
                    $image = imagecreatefrompng($file);
                    imagecopyresampled($tn, $image, 0, 0, 0, 0, $modwidth, $modheight, $width, $height) ;
                    imagepng( $tn, $save, 9 );
                }
            }

           $query="INSERT into  tbl_product_banner(fld_product_category_id,fld_product_banner_name, fld_product_banner_image,fld_product_banner_description) VALUES('".$_POST['product_category']."','$product_banner_name','$fld_logo','$description') ";

            $add=mysqli_query($connect,$query) or die(mysqli_error($connect));
     
            if($add)
            {
               echo '<script type="text/javascript">';
               echo " alert('Product Banner Added Successfully.');";
               echo 'window.location.href = "product_banner_view.php"';
               echo '</script>';
      
            }
            else
            {
               echo '<script type="text/javascript">';
               echo " alert('Error In Adding Banner.');";
               echo 'window.location.href = "product_banner_view.php" ';
               echo '</script>';           
      
            }

        }
        else
        {
           echo '<script type="text/javascript">';
           echo " alert('Please Upload Valid Image File');";
           // echo 'window.location.href = "index.php";';
           echo '<script>';
                        
  
        }
        
    }

?>
