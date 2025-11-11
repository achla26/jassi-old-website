<?php
  include "../libs/config.php";

   if(!isset($_SESSION['admin_id']))
   {
     redirect(ADMIN_PATH);
   }
?>
 <?php
 $url= admin_url();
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
<script type="text/javascript">
function status_change(id,status1,tb_name)
{
$.post("<?php echo SYSTEM_PATH; ?>ajax/status.php",
    {
        name: tb_name,
        id:id,
        status1:status1
    },
    function(data,status)
    {
        $("#status_change"+id).html(data);
    });
}
</script>
   <!--    <div class="preloader">
        <div class="lds-ripple">
            <div class="lds-pos"></div>
            <div class="lds-pos"></div>
        </div>
    </div> -->
    <?php $total = user_count_msg();?>