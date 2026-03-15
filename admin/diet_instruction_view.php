<?php include'header.php';?>
    <?php include'footer.php';?>
<!DOCTYPE html>
<html lang="en">
   <head>
        <script src="https://cdn.ckeditor.com/4.16.1/standard/ckeditor.js"></script>
      <meta charset="UTF-8">
      <meta content="width=device-width, initial-scale=1" name="viewport" />
      <title>E-Commerce - Product Category</title>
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
                        <li class="breadcrumb-item active">Diet Instruction</li>
                     </ul>
                  </div>
               </div>
            </div>
            <!-- Basic Examples -->
            <div class="row clearfix">
               <?php 
                  $view = mysqli_query($connect,"select * from tbl_diet where fld_diet_delete=0 order by fld_diet_id desc") or die (mysqli_error($connect));
                  ?>
               <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                  <div class="card">
                     <div class="header">
                        <h2>
                           <strong></strong> Diet Instruction
                        </h2>
                        <ul class="header-dropdown m-r--5">
                           <li class="dropdown">
                              <a href="diet_instruction_add.php" class="btn btn-primary" role="button">
                              Add Diet Instruction
                              </a>
                           </li>
                        </ul>
                     </div>
                     <div class="body">
                        <div class="table-responsive">
                           <table
                              class="table table-bordered table-striped table-hover js-basic-example dataTable">
                              <thead>
                                 <tr>
                                    <th>Sr No</th>
                                    <th>Action</th>
                                    <th>Diet Instruction</th>
                                    <th>Created Date</th>
                                 </tr>
                              </thead>
                              <tbody>
                                 <?php
                                    $count = 1;
                                    
                                    while ($fetch=mysqli_fetch_array($view))
                                    {
                                        extract($fetch);
                                    
                                    ?>
                                 <tr>
                                    <td><?php echo $count++; ?></td>
                                    <td>
                                       <a href="#" type="button" data-toggle="modal" data-target="#product_category<?php echo $fetch['fld_diet_id'] ?>"  title="Edit Product Category Name"><i class="fas fa-edit" style="font-size: 20px" ></i> </a>
                                       <a href="diet_instruction_delete.php?id=<?php echo $fetch['fld_diet_id']; ?>" class="fas fa-trash-alt"  style="color: red;font-size: 20px;" onclick="return confirm('Are you sure you want to delete')"></a>
                                    </td>
                                    <td ><?php echo $fld_diet_instruction; ?></td>
                                    <td><?php echo $fld_creat_date; ?></td>
                                 </tr>
                                 <div class="modal fade bd-example-modal-lg" id="product_category<?php echo $fetch['fld_diet_id'] ?>" tabindex="-1" role="dialog"
                                    aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
                                    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
                                       <div class="modal-content">
                                          <div class="modal-header">
                                             <h5 class="modal-title" id="exampleModalCenterTitle">Update Diet Instruction
                                             </h5>
                                             <button type="button" class="close" data-dismiss="modal"
                                                aria-label="Close">
                                             <span aria-hidden="true">&times;</span>
                                             </button>
                                          </div>
                                          <form method="post" action="diet_instruction_update.php?fld_diet_id=<?php echo $fetch['fld_diet_id'] ?>">
                                           
                                    <div class="row clearfix">
                                    <div class="col-lg-2 col-md-2 col-sm-4 col-xs-5 form-control-label">
                                      <label >Diet Instruction<span style="color:red;">*</span></label>
                                    </div>
                                    <div class="col-lg-10 col-md-10 col-sm-8 col-xs-7">
                                      <div class="form-group">
                                        <div class="form-line">
                                          <textarea name="diet_instruction" id="diet_instruction" class="form-control" required=""><?php echo $fetch['fld_diet_instruction'] ?></textarea>
                                        </div>
                                        <script>
                                          CKEDITOR.replace('diet_instruction');
                                        </script>
                                      </div>
                                    </div>
                                  </div>                   
                                             <div class="modal-footer">
                                                <button type="submit" class="btn btn-info waves-effect" value="Update" name="update">Update</button>
                                                <button type="button" class="btn btn-danger waves-effect"
                                                   data-dismiss="modal">Cancel</button>
                                             </div>
                                          </form>
                                       </div>
                                    </div>
                                 </div>
                                 <?php }?>
                              </tbody>
                           </table>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
            <!-- #END# Basic Examples -->
         </div>
      </section>
      <?php include'footer.php';?>
      <script src="assets/js/table.min.js"></script>
      <!-- Custom Js -->
      <script src="assets/js/admin.js"></script>
      <script src="assets/js/pages/tables/jquery-datatable.js"></script>