<?php include'header.php';?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta content="width=device-width, initial-scale=1" name="viewport" />
    <title>E-Commerce - Receipe</title>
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
                                <h4 class="page-title">Receipe</h4>
                            </li>
                            <li class="breadcrumb-item bcrumb-1">
                                <a href="dashboard.php">
                                    <i class="fas fa-home"></i> Home</a>
                            </li>
                            <li class="breadcrumb-item active">Receipe</li>
                        </ul>
                    </div>
                </div>
            </div>
            <!-- Basic Examples -->
            <div class="row clearfix">
                <?php 
                    $view = mysqli_query($connect,"select * from fld_receipe order by id desc") or die (mysqli_error($connect));
                ?>
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <div class="card">
                        <div class="header">
                           
                            
                        </div>
                        <div class="body">
                            <div class="table-responsive">
                                <table
                                    class="table table-bordered table-striped table-hover js-basic-example dataTable">
                                    <thead>
                                        <tr>
                                            <th>Sr No</th>
                                            <th>Action</th>
                                            <th>Type</th>
                                            <th>Name</th>
                                            <th>Item</th>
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
                                            <?php if($is_approved=='no') { ?>
                                                <a href="receipe_approve.php?id=<?php echo $fetch['id']; ?>&sts=<?php echo 'yes'; ?>" class="fas fa-thumbs-up"  style="color: green;font-size: 20px;" onclick="return confirm('Are you sure you want to Approve?')"></a>
                                            <?php } ?>

                                            <?php if($is_approved=='yes') { ?>
                                                <a href="receipe_approve.php?id=<?php echo $fetch['id']; ?>&sts=<?php echo 'no'; ?>" class="fas fa-thumbs-down"  style="color: red;font-size: 20px;" onclick="return confirm('Are you sure you want to Disapprove?')"></a>
                                            <?php } ?>

                                                <a href="receipe_delete.php?id=<?php echo $fetch['id']; ?>" class="fas fa-trash-alt"  style="color: red;font-size: 20px;" onclick="return confirm('Are you sure you want to delete')"></a>
                                            </td>
                                            <td ><?php if($type=='book') { echo 'Book'; } else { echo 'Video'; } ?></td>
                                            <td><?php echo $name; ?></td>
                                            <td>
                                                <?php if($type=='book') 
                                                { 
                                                    ?>
                                                 <a href="../assets/book/<?php echo $item; ?>" class="btn btn-success" download="">Download</a>
                                                    <?php
                                                } 
                                                else 
                                                    { 
                                                        $video_id = ''; // Initialize variable
        preg_match('/(?:https:\/\/)?(?:www\.)?youtube\.com\/watch\?v=([^&]+)/', $item, $matches);
        if(isset($matches[1])) {
            $video_id = $matches[1]; // Extracted video ID
        }
                                                        ?>
                                                        <div class="embed-responsive embed-responsive-16by9">
            <iframe class="embed-responsive-item" src="https://www.youtube.com/embed/<?php echo $video_id; ?>" allowfullscreen></iframe>
        </div>
        <?php
                                                    } 
                                                ?>
                                            </td>
                                        </tr>
                                       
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