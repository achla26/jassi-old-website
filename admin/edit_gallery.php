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
         <div class="text-right">
            <a href="#" class="btn btn-lg btn-success" data-toggle="modal" data-target="#largeModal">Add</a><br><br>
         </div>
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
               <h5 class="card-title">Gallery</h5>
               <div class="table-responsive">
                  <table id="zero_config" class="table table-striped table-bordered">
                     <thead>
                        <tr>
                           <th>Sr No.</th>
                           <th style="width: 500px;">Image</th>
                           <th>Category</th>
                           <th>Action</th>
                        </tr>
                     </thead>
                     <tbody>
                        <?php
                           $gallery = gallery();
                           $count =1;
                           while($gallery_row = mysqli_fetch_array($gallery))
                           {
                            extract($gallery_row);
                            $gallery_image = explode(',', $gallery_image);
                        ?>
                        <tr>
                           <td><?php echo $count++;?></td>
                           <td>
                              <div class="col-lg-12 col-sm-6">
                                
                              
                            <?php
            for($i=0;$i<count($gallery_image);$i++)
            {
           ?>
           <img src="<?php echo IMAGE_PATH;?>gallery/<?php echo $gallery_image[$i];?>" class="img-thumbnail" style="width: 100px; height: 80px;">
           <?php }?>
                            </div></td>
                           <td><?php 
                           $cat_sql = category_status($category);
                           while($category_row = mysqli_fetch_array($cat_sql))
                           {
                            extract($category_row);
                          }
                           echo $category_name;?></td>
                         
                       <td>
                              <div class="row">                                      
                                 
                                 <button data-toggle="modal" data-target="#delete<?php echo $gallery_id?>" class="btn btn-danger btn-sm"><i class=" fas fa-trash-alt"></i>&nbsp;&nbsp;Delete</button>
                              </div>
                           </td>
                        
                        </tr>
                    
                        <div class="modal fade" id="delete<?php echo $gallery_id?>" tabindex="-1" role="dialog" aria-labelledby="delete<?php echo $gallery_id?>" aria-hidden="true">
                           <div class="modal-dialog ">
                              <div class="modal-content">
                                 <div class="modal-header">
                                    <h4 class="modal-title" id="myModalLabel">Delete record</h4>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                    </button>
                                 </div>
                                 <form method='get' action='<?php echo FORM_PATH;?>delete.php' enctype="multipart/form-data">
                                    <input type="hidden" name="gallery_id" value="<?php echo $gallery_id;?>">
                                    <div class="modal-body">
                                       <div class="form-group row">
                                         <center> <h3>Are you sure you want to delete this record?</h3></center>
                                       </div>
                                    </div>
                                    <div class="modal-footer">
                                       <button type="button" class="btn btn btn-outline-warning" data-dismiss="modal">Close</button>
                                       <input name="gallery" value="Delete" type="submit" class="btn btn-danger" id="Save">
                                    </div>
                                 </form>
                              </div>
                           </div>
                        </div>
                        <?php }?>
                     </tbody>
                  </table>
               </div>
            </div>
         </div>
      </div>
      <div class="modal fade" id="largeModal" tabindex="-1" role="dialog" aria-labelledby="largeModal" aria-hidden="true">
         <div class="modal-dialog modal-lg ">
            <div class="modal-content ">
               <div class="modal-header">
                  <h4 class="modal-title" id="myModalLabel">Add New Record</h4>
                  <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                  <span aria-hidden="true">&times;</span>
                  </button>
               </div>
               <form method='post' action='<?php echo FORM_PATH;?>add_gallery.php' enctype="multipart/form-data">
                  <div class="modal-body">
                     <div class="form-group row">
                        <label for="category" class="col-sm-2 col-form-label text-center">Category</label>
                        <div class="col-sm-8">
                          <select class="form-control" required id="category" name="category">
                            <option>-Select-</option>
                            <?php 
                              $category = category_status();
                              while($cat_row=mysqli_fetch_array($category))
                              {
                                extract($cat_row);
                                ?>
                                <option value="<?php echo $category_id;?>"><?php echo $category_name;;?></option>
                                <?php 
                              }
                            ?>
                          </select>
                        
                        </div>
                     </div>
                  
                   
                     <div class="form-group row">
                        <label for="banner" class="col-sm-2 col-form-label text-center">Profile:</label>
                        <div class="col-sm-8">
                           <div class="input-images-1" style="padding-top: .5rem;"></div>
                        </div>
                     </div>


                    
                     <script>
                      $('.input-images-1').imageUploader();

                     </script>
                  </div>
                  <div class="modal-footer">
                     <button type="button" class="btn btn btn-outline-danger" data-dismiss="modal">Close</button>
                     <input name="save" value="Save" type="submit" class="btn btn-primary" id="Save">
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