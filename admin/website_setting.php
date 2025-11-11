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
              <div class="vd_content-section clearfix" id="ecommerce-product-add">
         <div class="container">
           <h5 class="card-title">Website Settings</h5><hr><br>
            <div class="row">
          
               <div class="col-md-12">
                  <form action="<?php echo FORM_PATH;?>settings.php" method="post" enctype="multipart/form-data">
                     <div class="tab-content" id="myTabContent">
                        <div class="tab-pane fade show active" id="information" role="tabpanel" aria-labelledby="information-tab">
                           <div class="form-group row">
                              <label class="control-label col-md-2">Author</label>
                              <input type="text" class="form-control col-md-9" id="system_author" value="<?php echo $system_author;?>" name="system_author" placeholder="Enter Author">
                           </div>
                           <div class="form-group row">
                              <label class="control-label col-md-2">Short Description About yourself</label>
                              <textarea id="about" row="5" placeholder="SEO Description" class="form-control col-md-9" name="about"><?php echo $about;?></textarea>
                           </div>
                           <div class="form-group row">
                              <label class="control-label col-md-2">Title</label>
                              <input type="text" class="form-control col-md-9" id="system_title" value="<?php echo $system_title;?>" name="system_title" placeholder="Enter Title">
                           </div>

                          <div class="form-group row">
                              <label class="control-label col-md-2">SEO Keyord</label>
                              <textarea id="seo_description" row="5" placeholder="SEO Description" class="form-control col-md-9" name="seo_keyword"><?php echo $seo_keyword;?></textarea>
                           </div>
                      
                          <div class="form-group row">
                              <label class="control-label col-md-2">SEO Description</label>
                              <textarea id="seo_description" row="5" placeholder="SEO Description" class="form-control col-md-9" name="seo_description"><?php echo $seo_description;?></textarea>
                           </div>

                             <div class="form-group row">
                              <label class="control-label col-md-2">Location</label>
                              <textarea id="location" row="7" placeholder="Enter Location" class="form-control col-md-9" name="location"><?php echo $location;?>
                                 </textarea>
                           </div>
                      </div>
                      


           
                  </div>
                  <hr>
                  <center>
                    <a href="<?php echo ADMIN_PATH;?>Dashboard"> <input type="button" name="" class=" btn  btn-danger" value="Cancel"></a>
                     <input type="submit" name="update" class=" btn  btn-primary" value="Update">
                  </center>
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