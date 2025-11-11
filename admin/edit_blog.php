<?php
   include "includes/header.php";
   ?> 
<div id="main-wrapper">
   <?php
      include "includes/header_bottom.php";
      ?>
   <?php
      include "includes/sidebar.php";
      ?>
   <div class="page-wrapper">
      <?php           
         include "includes/breadcrumb.php";
         ?>
      <div class="container-fluid">
        
         <div style="width: 300px; ">
          <?php 
                  if(isset($_SESSION['msg']))
                  {
                    echo $_SESSION['msg'];
                    unset($_SESSION['msg']);
                  }
                  ?></div>
         <div class="card">
            <div class="card-body">
               <h5 class="card-title">Edit Blog</h5>
               <?php
                $id = $_GET['id'];
                  $blog = blog_select($id);
                  while($blog_row = mysqli_fetch_array($blog))
                  {
                    extract($blog_row);
                  }
                 ?>
               <form method='post' action='<?php echo FORM_PATH;?>edit_blog.php' enctype="multipart/form-data">
                      <div class="form-group row">
                        <label for="inputPassword3" class="col-sm-2 col-form-label">Blog Title</label>
                        <div class="col-sm-9">
                           <input type="text"  required class="form-control" value="<?php echo $blog_title;?>" name="blog_title"  placeholder="Blog Title">
                        </div>
                      </div>

                      <div class="form-group row">
                        <label for="inputPassword3" class="col-sm-2 col-form-label">Blog Description</label>
                        <div class="col-sm-9">
                          <textarea  class="form-control"  style="width: 100%; height: 200px;"  name="blog_desc"  placeholder="Blog Description"><?php echo $blog_desc;?></textarea>
                        </div>
                      </div>
                            <input type="hidden" name="id" value="<?php echo $blog_id;?>">
                                       
                                      <div class="form-group row">
                                          <label for="inputPassword3" class="col-sm-2 col-form-label ">Banner</label>
                                          <div class="col-sm-8">
                                             <input type="file"  class="form-control" id="picture" name="banner" onchange="previewFile1(this)">
                                          </div>
                                       </div>
                                       <script>
                                          function previewFile1(input){
                                               var file = $("#picture").get(0).files[0];
                                        
                                               if(file){
                                                   var reader = new FileReader();
                                        
                                                   reader.onload = function(){
                                                       $("#previewHolder").attr("src", reader.result);
                                                   }
                                        
                                                   reader.readAsDataURL(file);
                                               }
                                           }
                                       </script>
                                       <?php
                                          if($blog_banner == "")
                                            {
                                              $image = IMAGE_PATH.'no_image.png';
                                            }
                                            else
                                            {
                                             $image = IMAGE_PATH.'blog/'.$blog_banner;
                                            }
                                          ?>
                                       <div class="form-group row">
                                          <label for="banner" class="col-sm-2 col-form-label ">Preview:</label>
                                          <div class="col-sm-8">
                                             <img id="previewHolder" class="img-thumbnail" src="<?php echo $image;?>" alt="Uploaded Image Preview Holder" width="200px" height="200px"/>
                                          </div>
                                       </div>

                       <div class="form-group row">
                          <label class="control-label col-md-2">Images</label>
                          <div class="col-sm-9">
                             <div class="input-images-1" style="padding-top: .5rem;"></div>
                           </div>
                         </div>
<div id="image_container">
                         <div class="form-group row">
                          <label for="banner" class="col-sm-2 col-form-label ">Preview:</label>
                          <div class="col-sm-8">
                            <?php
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
                                     </div>
                         <script>
                      $('.input-images-1').imageUploader();

                     </script>
                           <div class="row">
                              <div class="col-md-2"></div>
                              <div class="col-md-9" id="image_preview"></div>
                           </div>
                     <div class="form-group row">
                        <label for="inputPassword3" class="col-sm-2 col-form-label">Video</label>
                        <div class="col-sm-9">
                          <textarea class="form-control"  placeholder="Enter Link" name="blog_video"><?php echo $blog_video;?></textarea>
                         </div>
                       
                      </div>
                    
                                     
                        <div class="form-group row">
                        <label class="control-label col-md-2">Tags:</label>
                        <div class="col-sm-9">


                        <select id="lstFruits" required multiple="multiple" name="blog_tag[]"  class="form-control">
                          <?php
                             $blog_tag_count = blog_tag();
                             $i = 0;
                              while($blog_tag_row = mysqli_fetch_array($blog_tag_count))
                              {
                                extract($blog_tag_row);
                                $blog_tag1 = explode(',', $blog_tag);
                             if(count($blog_tag1)>1)
                             {
                                $b_tag = $blog_tag1[$i];
                             }
                             else
                             {
                              $b_tag = $blog_tag1[0];
                             }
                          ?>
                            <option value="<?php echo $blog_tag_id;?>" <?php if($blog_tag_id == $b_tag){echo "selected = selected";}?>><?php echo $blog_tag_name;?></option>
                        <?php $i++;} ?>
                        </select>
                        
                        </div>
                    </div>
                         

                       <div class="form-group row">
                        <div class="col-sm-3"></div>
                        <div class="col-sm-7">
                            <a href="<?php echo ADMIN_PATH;?>Blog" name="" class="btn btn-outline-danger">cancel</a>
                           <button type="submit" name="save" class="btn btn-primary">Save</button>
                        </div>
                     </div>
                  </form>
            </div>
         </div>
      </div>
 
      <?php
         include "includes/footer_area.php";
         ?>
   </div>
</div>
<?php
   include "includes/footer.php";
   ?>