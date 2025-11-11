<?php
  include "../libs/config.php";
  ?>
<!DOCTYPE html>
<html dir="ltr" lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <!-- Tell the browser to be responsive to screen width -->
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="">
    <meta name="author" content="">
    <!-- Favicon icon -->
    <link rel="icon" type="image/png" sizes="16x16" href="<?php echo ADMIN_PATH;?>assets/images/favicon.png">
    <title><?php echo $url;?></title>
    <!-- Custom CSS -->
    <!-- Custom CSS -->
    <link href="<?php echo ADMIN_PATH;?>dist/css/style.min.css" rel="stylesheet">
      <link href="<?php echo ADMIN_PATH;?>assets/libs/datatables.net-bs4/css/dataTables.bootstrap4.css" rel="stylesheet">
 <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
      <link type="text/css" rel="stylesheet" href="<?php echo ADMIN_PATH;?>dist/js/uploader/dist/image-uploader.min.css">
      <script src="<?php echo ADMIN_PATH;?>assets/libs/jquery/dist/jquery.min.js"></script>
    <script type="text/javascript" src="<?php echo ADMIN_PATH;?>dist/js/uploader/dist/image-uploader.min.js"></script>
      <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-colorpicker/2.3.6/css/bootstrap-colorpicker.css" rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-colorpicker/2.3.6/js/bootstrap-colorpicker.js"></script>
</head>

<body>
<?php
if(isset($_SESSION['admin_id']))
{
   redirect(ADMIN_PATH.'Dashboard');
}?>
<header class="topbar" data-navbarbg="skin5">
            <nav class="navbar top-navbar navbar-expand-md navbar-dark">
              
              <nav class="navbar top-navbar navbar-expand-md navbar-dark">
                <div class="navbar-header" data-logobg="skin5">
                    <!-- This is for the sidebar toggle which is visible on mobile only -->
                    <a class="nav-toggler waves-effect waves-light d-block d-md-none" href="javascript:void(0)"><i class="ti-menu ti-close"></i></a>
                    <a class="navbar-brand" href="index.html">
                        <!-- Logo icon -->
                        <b class="logo-icon p-l-10">
                            <img src="<?php echo ADMIN_PATH;?>assets/images/logo-icon.png" alt="homepage" class="light-logo" />
                           
                        </b>
                        <span class="logo-text">
                             <img src="<?php echo ADMIN_PATH;?>assets/images/logo-text.png" alt="homepage" class="light-logo" />
                            
                        </span>
                       
                    </a>
                    <a class="topbartoggler d-block d-md-none waves-effect waves-light" href="javascript:void(0)" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation"><i class="ti-more"></i></a>
                </div>
            </nav>
            </nav>
        </header>
<style type="text/css">
	body
	{
		background: #eae5e5;
	}

</style>
<div class="row" style="margin-top: 50px !important; ">
	<div class="col-md-3"></div>
	<div class="col-md-6">
		   <h2 class="card-title text-center">Master Admin Login</h2>
		<div class="card" >
			    <?php 
               if(isset($_SESSION['msg']))
               { 
                 echo $_SESSION['msg'];
                 unset($_SESSION['msg']);
               }
               ?>
                            <form class="form-horizontal" action="<?php echo FORM_PATH;?>admin_login.php" method="post">
                                <div class="card-body" style="margin-top: 30px !important;">
                                 
                                    <div class="form-group row">
                                        <label for="fname" class="col-sm-3  control-label col-form-label">Username</label>
                                        <div class="col-sm-8">
                                            <input type="text" class="form-control" name="admin_username" id="fname" placeholder="First Name Here">
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label for="lname" class="col-sm-3  control-label col-form-label">Password</label>
                                        <div class="col-sm-8">
                                            <input type="password" name="admin_password" class="form-control" id="lname" placeholder="Password Here">
                                        </div>
                                    </div>
                                    
                                </div>
                                <div class="border-top">
                                    <div class="card-body">
                                    	<center>
                                        <button type="submit" name="submit"  class="btn btn-primary">Login</button>
                                        </center>
                                    </div>
                                </div>
                            </form>
                        </div>
	</div>
	<div class="col-md-3"></div>
</div>


<?php
    include "includes/footer.php";
?>