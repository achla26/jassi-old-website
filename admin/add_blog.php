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
               <h5 class="card-title">Add Blog</h5>
               <form method='post' action='<?php echo FORM_PATH;?>blog.php' enctype="multipart/form-data">
                      <div class="form-group row">
                        <label for="inputPassword3" class="col-sm-2 col-form-label">Blog Title</label>
                        <div class="col-sm-9">
                           <input type="text"  class="form-control"  required name="blog_title"  placeholder="Blog Title">
                        </div>
                      </div>
                     <div class="form-group row">
                        <label for="inputPassword3" class="col-sm-2 col-form-label">Blog Description</label>
                        <div class="col-sm-9">
                          <textarea  class="form-control"  style="width: 100%; height: 200px;"  name="blog_desc" placeholder="Blog Description"></textarea>
                        </div>
                      </div>
                        <div class="form-group row">
                          <label class="control-label col-md-2">Banner</label>
                          <div class="col-sm-9">
                              <input type="file" required class="form-control" id="images"  name="banner" onchange="preview_images();" />
                           </div>
                         </div>
                           <div class="row">
                              <div class="col-md-2"></div>
                              <div class="col-md-9" id="image_preview"></div>
                           </div>
                            <script>
                              function preview_images() 
                              {
                               var total_file=document.getElementById("images").files.length;
                               for(var i=0;i<total_file;i++)
                               {
                                $('#image_preview').append("<img class='img-thumbnail' style='width:400px; height:200px;' style='margin-left:5px;' src='"+URL.createObjectURL(event.target.files[i])+"'>");
                               }
                              }
                         </script>

                       <div class="form-group row">
                          <label class="control-label col-md-2">Images</label>
                          <div class="col-sm-9">
                             <div class="input-images-1" style="padding-top: .5rem;"></div>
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
                          <textarea class="form-control" placeholder="Enter Link" name="blog_video"></textarea>
                       </div>
                       
                     </div>
                    
                                     
                      <div class="form-group row">
                        <label class="control-label col-md-2">Tags:</label>
                        <div class="col-sm-9">


                        <select id="lstFruits" required multiple="multiple" name="blog_tag[]"  class="form-control">
                          <?php
                             $blog_tag = blog_tag();
                              while($blog_tag_row = mysqli_fetch_array($blog_tag))
                              {
                                extract($blog_tag_row);
                          ?>
                            <option value="<?php echo $blog_tag_id;?>"><?php echo $blog_tag_name;?></option>
                        <?php }?>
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