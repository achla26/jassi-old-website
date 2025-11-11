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
               <h5 class="card-title">Social Links Update</h5>
               <div class="container">
        
            <hr>
            <div class="row">
      
               <!-- /.col-md-4 -->
               <div class="col-md-9">
                  <form method='post' action='<?php echo FORM_PATH;?>social.php'>
                     <?php
                      $res=social();
                       while($row=mysqli_fetch_array($res))
                       {
                          extract($row);
                       }
                    ?>
                     <div class="form-group row">
                        <label for="social_link" class="col-sm-2 col-form-label">Facebook</label>
                        <div class="col-sm-6">
                           <input type="text"  class="form-control"  value="<?php echo $facebook;?>" name="facebook" placeholder="Facebook Link">
                        </div>
                     </div>
                     <div class="form-group row">
                        <label for="social_link" class="col-sm-2 col-form-label">Gmail</label>
                        <div class="col-sm-6">
                           <input type="text"  class="form-control"  value="<?php echo $google_plus;?>" name="google_plus" placeholder="Google Plus Link">
                        </div>
                     </div>
                     <div class="form-group row">
                        <label for="social_link" class="col-sm-2 col-form-label">Twitter</label>
                        <div class="col-sm-6">
                           <input type="text"  class="form-control"  value="<?php echo $twitter;?>" name="twitter" placeholder="Twitter Link">
                        </div>
                     </div>
                       <div class="form-group row">
                        <label for="social_link" class="col-sm-2 col-form-label">RSS</label>
                        <div class="col-sm-6">
                           <input type="text"  class="form-control"  value="<?php echo $rss;?>" name="rss" placeholder="RSS Link">
                        </div>
                     </div>
                      <div class="form-group row">
                        <label for="social_link" class="col-sm-2 col-form-label">Pinterest</label>
                        <div class="col-sm-6">
                           <input type="text"  class="form-control"  value="<?php echo $pinterest;?>" name="pinterest" placeholder="Pinterest Link">
                        </div>
                     </div>
                      <div class="form-group row">
                        <label for="social_link" class="col-sm-2 col-form-label">LinkedIn</label>
                        <div class="col-sm-6">
                           <input type="text"  class="form-control"  value="<?php echo $linked;?>" name="linked" placeholder="Linked Link">
                        </div>
                     </div>
                     <div class="form-group row">
                        <label for="social_link" class="col-sm-2 col-form-label">Youtube</label>
                        <div class="col-sm-6">
                           <input type="text"  class="form-control"  value="<?php echo $youtube;?>" name="youtube" placeholder="Youtube Link">
                        </div>
                     </div>
                     <div class="form-group row">
                        <label for="social_link" class="col-sm-2 col-form-label">Instagram</label>
                        <div class="col-sm-6">
                           <input type="text"  class="form-control"  value="<?php echo $instagram;?>" name="instagram" placeholder="Instagram Link">
                        </div>
                     </div>
                      <div class="form-group row">
                        <label for="social_link" class="col-sm-2 col-form-label">Snapchat</label>
                        <div class="col-sm-6">
                           <input type="text"  class="form-control"  value="<?php echo $snapchat;?>" name="snapchat" placeholder="Snapchat Link">
                        </div>
                     </div>
                      <hr>
                     <div class="form-group row">
                        <div class="col-sm-3"></div>
                        <div class="col-sm-7">
                           <a href="<?php echo ADMIN_PATH;;?>Dashboard" name="" class="btn btn-outline-danger">cancel</a>
                           <button type="submit" name="save" class="btn btn-primary">Save</button>
                        </div>
                     </div>
                  </form>
               </div>
               <!-- /.col-md-8 -->
            </div>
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