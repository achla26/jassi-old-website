<?php
include "../libs/config.php";
	if(isset($_POST['name']))
	{
    $id = $_POST['id'];
    $img = $_POST['img'];
      $blog = blog_select($id);
                  while($blog_row = mysqli_fetch_array($blog))
                  {
                    extract($blog_row);
                  }
	$blog_images = explode(',', $blog_images);
  $pos = array_search($img, $blog_images);


unset($blog_images[$pos]);
unlink(SERVER_IMAGE_PATH.'blog/'.$img);
$blog_images= implode(',', $blog_images);
$sql = "update `blog` set `blog_images`='$blog_images' where `blog_id` = '$blog_id'";
mysqli_query($db,$sql);
  }   
?>


  <div class="form-group row">
                          <label for="banner" class="col-sm-2 col-form-label ">Preview:</label>
                          <div class="col-sm-8">
                            <?php
                              $blog = blog_select($id);
                  while($blog_row = mysqli_fetch_array($blog))
                  {
                    extract($blog_row);
                  }
                  if($blog_images !=''){
                  $blog_images = explode(',', $blog_images);
                              for($i=0;$i< count($blog_images);$i++)
                                {
                            ?>
                            <img  class="img-thumbnail" src="<?php echo IMAGE_PATH;?>blog/<?php echo $blog_images[$i];?>" alt="<?php echo $blog_images[$i];?>" width="100px" height="100px"/><span onclick="image_change(<?php echo $blog_id;?>,'<?php echo $blog_images[$i];?>')" id="cross_<?php echo $blog_images[$i];?>"style="color: red;cursor: pointer; position: absolute;font-size: 15px; font-weight: 700;">X</span>
                          <?php } }?>

                          <script type="text/javascript">
function image_change(id,img)
{
 $.post("<?php echo SYSTEM_PATH; ?>ajax/edit_blog.php",
    {
        name: "edit_blog",
        id:id,
        img:img
    },
    function(data,status)
    {
        $("#image_container").html(data);
    });
}
</script>
                                          </div>
                                       </div>