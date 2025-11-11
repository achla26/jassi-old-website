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
                  $admin = admin();
                  while($row = mysqli_fetch_array($admin))
                  {
                    extract($row);
                  }
                  ?></div>
         <div class="card">
            <div class="card-body">
              <div class="vd_content-section clearfix" id="ecommerce-product-add">
         <div class="container">
           <h5 class="card-title">Profile Settings</h5><hr><br>
            <div class="row">
          
               <div class="col-md-12">
                  <form action="<?php echo FORM_PATH;?>admin_profile.php" method="post" enctype="multipart/form-data">
                                           <div class="form-group row">
                        <label for="social_link" class="col-sm-2 col-form-label">Name</label>
                        <div class="col-sm-6">
                           <input type="text" class="form-control" value="<?php echo $admin_name;?>" name="admin_name" placeholder="Name">
                           <input type="hidden" name="<?php echo $admin_id;?>" value="1">
                        </div>
                     </div>
                     <div class="form-group row">
                        <label for="social_link" class="col-sm-2 col-form-label">Username</label>
                        <div class="col-sm-6">
                           <input type="text" class="form-control" value="<?php echo $admin_username;?>" name="admin_username" placeholder="Username">
                        </div>
                     </div>
                  
                     <div class="form-group row">
                                 <label for="inputPassword3" class="col-sm-2 col-form-label">Image</label>
                                 <div class="col-sm-6">
                                    <input type="file" class="form-control" id="picture" name="file">
                                 </div>
                              </div>
                                                           <div class="form-group row">
                                 <label for="banner" class="col-sm-2 col-form-label">Banner:</label>
                                 <div class="col-sm-6">
                                  <img id="previewHolder" src="<?php echo IMAGE_PATH;?>other/<?php echo $admin_image;?>" alt="Uploaded Image Preview Holder" width="200px" height="200px">
                                 </div>
                              </div>
                              
                              <script>
                                 function readURL(input) {
                                  if (input.files && input.files[0]) {
                                    var reader = new FileReader();
                                    reader.onload = function(e) {
                                      $('#previewHolder').attr('src', e.target.result);
                                    }

                                    reader.readAsDataURL(input.files[0]);
                                  }
                                }

                                $("#picture").change(function() {
                                  readURL(this);
                                });
                              </script>
                        
                     <hr>
                  <center>
                    <a href="<?php echo ADMIN_PATH;?>Dashboard"> <input type="button" name="" class=" btn  btn-danger" value="Cancel"></a>
                     <input type="submit" name="update" class=" btn  btn-primary" value="Update">
                  </center>
                  </div>
                  
                  </form>
               </div>
               <!-- /.col-md-8 -->
            </div>
         </div>
         <!-- /.container -->
      </div>
              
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