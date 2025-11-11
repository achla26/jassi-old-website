<?php include "libs/config.php"; 
include  "includes/header.php";  
include  "includes/breadcrumb.php"; ?>


    <!-- Gallery Area Start -->
    <div class="alime-portfolio-area section-padding-80 clearfix">
        <div class="container-fluid">
        <div class="row">
        <div class="row">
			<?php 
			$id= $_GET['id'];
            $id = base64_decode($id);
	$gallery = gallery_cat($id);
	if(mysqli_num_rows($gallery)>0)
	{
	while($gallery_row = mysqli_fetch_array($gallery))
	{
		extract($gallery_row);
	
	$i=1;
?>
			<div class="col-lg-12" style="padding: 0px;    margin: 1px;">
				<img style="width: 100%; height: 100%;" src="<?php echo IMAGE_PATH;?>gallery/<?php echo $gallery_image;?>">
			</div>
			
	
<?php }
$i = $i+3;
}
?>			
	</div>
        </div>
    </div>
    <!-- Gallery Area End -->
 
 
  
<?php include  "includes/footer.php"; ?>