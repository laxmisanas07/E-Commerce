<?php include'header.php';?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8">
    <meta content="width=device-width, initial-scale=1" name="viewport" />
    <title>E-Commerce - Product View</title>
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
    <link rel="stylesheet" href="pagination/simplePagination.css" />
    <script src="//code.jquery.com/ui/1.11.4/jquery-ui.js"></script>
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
 
    <?
      session_start();
      ?>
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
                <li class="breadcrumb-item active">Product</li>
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
                          <strong>Product</strong> List
                        </h2>
                        <ul class="header-dropdown m-r--5">
                          <li class="dropdown">
                            <a href="product_add.php" class="btn btn-primary" role="button">
                            Add Product
                            </a>
                          </li>
                        </ul>
                      </div>
                      <hr>
                      <div class="body">
                        <!-- filter start-->
                        <form method="POST" class="form-horizontal form-bordered" onsubmit="return validateForm()" enctype="multipart/form-data">
                          <div class="row clearfix">
                            <div class="col-lg-5 col-md-12 col-sm-12 col-xs-12">
                              <div class="row clearfix">
                                <div class="col-lg-3 col-md-2 col-sm-4 col-xs-5 form-control-label">
                                  <label>Product Category</label>
                                </div>
                                <div class="col-lg-9 col-md-10 col-sm-8 col-xs-7">
                                  <div class="form-group default-select select2Style">
                                    <select class="form-control select2" data-placeholder="Select" name="product_category" id="product_category">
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
                            <script type="text/javascript">
                              $(document).ready(function(){
                                $("select#product_category").change(function(){
                                      var u = $("#product_category option:selected").val();
                                      // alert(u);      
                                      $.ajax({
                                          type: "POST",
                                          url: "company_brand.php", 
                                          data: { product_category : u  } 
                                      }).done(function(data){
                                          $("#company_brand").html(data);
                                      });
                                  });
                              });
                            </script>
                            <div class="col-lg-5 col-md-12 col-sm-12 col-xs-12">
                              <div class="row clearfix">
                                <div class="col-lg-3 col-md-2 col-sm-4 col-xs-5 form-control-label">
                                  <label>Company Brand</label>
                                </div>
                                <div class="col-lg-9 col-md-10 col-sm-8 col-xs-7">
                                  <div class="form-group default-select select2Style">
                                    <select class="form-control select2" data-placeholder="Select" name="company_brand" id="company_brand" >
                                      <option>Select Company Brand</option>
                                    </select>
                                  </div>
                                </div>
                              </div>
                            </div>
                            <div class="col-lg-2 col-md-12 col-sm-12 col-xs-12">
                              <div class="row clearfix">
                                <div class="col-lg-12 col-md-12 col-sm-10 col-xs-9">
                                  <center>
                                    <button type="submit" name="filter" class="btn btn-primary m-t-15 waves-effect">Search</button>
                                  </center>
                                </div>
                              </div>
                            </div>
                          </div>
                        </form>
                        <!-- filter end -->
                        <?php
                          if(isset($_POST['filter']))
                          {
                              $conditions = [];  
                              $query1="select p.*,c.*,pc.* from tbl_product p,tbl_company_brand c, tbl_product_category pc where p.fld_company_brand_id=c.fld_company_brand_id and p.fld_product_category_id=pc.fld_product_category_id and p.fld_product_delete=0 ";
                          
                              if((isset($_POST['product_category'])) && (!empty($_POST['product_category'])))
                              {
                                  $conditions[] = 'p.fld_product_category_id ='."'". $_POST['product_category']."'";
                              }
                              if((isset($_POST['company_brand'])) && (!empty($_POST['company_brand'])))
                              {
                                  $conditions[] = 'p.fld_company_brand_id ='."'". $_POST['company_brand']."'";
                              }
                              if ($conditions)
                               {
                                  $query1 .= " AND ".implode(" AND ", $conditions);
                               }
                          
                               $query1 .=" group by p.fld_product_id order by p.fld_product_id desc";
                          }else
                          {
                              $query1="select p.*,c.*,pc.* from tbl_product p,tbl_company_brand c, tbl_product_category pc where p.fld_company_brand_id=c.fld_company_brand_id and p.fld_product_category_id=pc.fld_product_category_id and p.fld_product_delete=0 group by p.fld_product_id order by p.fld_product_id desc";
                          }
                          
                             
                                $view=mysqli_query($connect,$query1) or die(mysqli_error($connect));
                                $count=1; 
                          ?>
                        <hr>
                        <div class="row clearfix">
                          <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                            <div class="card">
                              <div class="body">
                                <?php 
                                  $limit=8;
                                  $_SESSION['query']=$query1;
                                  $fetch4=mysqli_fetch_array($view);
                                  $total_records=mysqli_num_rows($view);
                                  ?>
                                <div id="target"></div>
                                <div class="blog-pagination">
                                  <ul class="pagination pagination-center">
                                    <?php 
                                      if(!empty($total_pages)):for($i=1; $i<=$total_pages; $i++):  
                                                  if($i == 1):
                                      ?>
                                    <li class='active' id="<?php echo $i;?>">
                                      <a href='product_pagination.php?page=<?php echo $i;?>'><?php echo $i;?></a>
                                    </li>
                                    <?php 
                                      else:
                                      ?>
                                    <li id="<?php echo $i;?>">
                                      <a href='product_pagination.php?page=<?php echo $i;?>'><?php echo $i;?></a>
                                    </li>
                                    <?php 
                                      endif;
                                      ?>
                                    <?php 
                                      endfor;endif;
                                      ?>
                                  </ul>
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
      </div>
    </section>
    <?php include'footer.php';?>
    <script src="pagination/jquery.simplePagination.js"></script>
    <script type="text/javascript">
      $(document).ready(function() {
          $('.pagination').pagination({
              items: <?php echo $total_records;?>,
              itemsOnPage: <?php echo $limit;?>,
              cssStyle: 'light-theme',
              currentPage: 1,
              onPageClick: function(pageNumber) {
                  jQuery("#target").html('loading...');
                  jQuery("#target").load("product_pagination.php?page=" + pageNumber);
              },
              onInit: function() {
                  jQuery("#target").html('loading...');
                  jQuery("#target").load("product_pagination.php?page=1");
              }
          });
      });
      
    </script>
    <script language="javascript" type="text/javascript">
      $(function () {
          $("#product_photo").change(function () {
              if (typeof (FileReader) != "undefined") {
                  var dvPreview = $("#dvPreview");
                  dvPreview.html("");
                  var regex = /^([a-zA-Z0-9()\s_\\.\-:])+(.jpg|.jpeg|.gif|.png|.bmp)$/;
                  $($(this)[0].files).each(function () {
                      var file = $(this);
                      if (regex.test(file[0].name.toLowerCase())) {
                          var reader = new FileReader();
                          reader.onload = function (e) {
                              var img = $("<img/>");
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
      
           $ins="insert into tbl_product(fld_product_category_id,fld_company_brand_id,fld_product_name,fld_product_price,fld_product_colour,fld_product_height,fld_product_width,fld_product_dimension,fld_product_weight,fld_product_compatibility,fld_product_description)values('".$_POST['product_category']."','".$_POST['company_brand']."','$product_name','$product_price','$product_colour','$product_height','$product_width','$product_dimension','$product_weight','$product_compatibility','$product_description')";
      
          // echo "<br>";
              
              $add=mysqli_query($connect,$ins) or die(mysqli_error($connect));
      
              $sel=mysqli_query($connect,"select * from tbl_product where  fld_product_name='".$product_name."' and fld_product_delete=0 order by fld_product_id desc limit 1");
      
              $fetch=mysqli_fetch_array($sel);
      
              $product_id=$fetch['fld_product_id'];
            // echo "<br>";
      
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
                       
                          $query="INSERT into tbl_product_photo(fld_product_id, fld_product_photo) VALUES('$product_id','$slider_image') ";
                       // echo "<br>";
      
                          $desired_dir="../images/product/";
                          move_uploaded_file($file_tmp,"$desired_dir/".$slider_image);
      
                          $add2=mysqli_query($connect,$query); 
      
                          $save = "$desired_dir" . $slider_image; //This is the new file you saving
                          $file = "$desired_dir" . $slider_image; //This is the original file
      
                          list($width, $height) = getimagesize($file) ;
      
                          $modwidth = 500;                  
                          $modheight = 500;
                          $tn = imagecreatetruecolor($modwidth, $modheight) ;
                          imagealphablending( $tn, false );
                          imagesavealpha( $tn, true );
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
                  }
              }
      
              if($add && $add2)
              {
                  echo "<script>";
                  echo "alert('Product Added Successfully');";
                  echo "window.location.href='product_view.php';";
                  echo "</script>";
              }
              else
              {
                  echo "<script>";
                  echo "alert('Oops Error Occured');";
                  echo "window.location.href='product_add.php';";
                  echo "</script>";
              }                   
      }
      ?>