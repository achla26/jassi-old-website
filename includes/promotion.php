<div class="row"  id="permotion">
  <div class="col-md-1 col-sm-1"></div>
  <?php
    $service = services();
     while ($service_row = mysqli_fetch_array($service)) 
      {
        extract($service_row);
      
  ?>
  <div class="col-md-2 col-sm-3 media">
    <div class="item">
      <a href="<?php echo $service_link;?>">
        <img src="<?php echo IMAGE_PATH;?>other/<?php echo $service_image;?>">
      </a>
      <p style="" class="text-align-center"><a href="<?php echo $service_link;?>"><?php echo $service_title;?></a></p>
    </div>
  </div>

<?php } ?><div class="col-md-1 col-sm-1"></div>
</div>
<style type="text/css">
  .item
  {
    padding: 25px;
  }
  #permotion
{
  padding: 0px;
  margin:0px; 
  background: #e9ecef;
 
}
.item img
{
    height: 110px;
    object-fit: contain;
    max-width: 100%;
    object-position: center;
}

</style>