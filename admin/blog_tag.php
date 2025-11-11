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
               <h5 class="card-title">Blog Tags</h5>
               <div class="table-responsive">
                  <table id="zero_config" class="table table-striped table-bordered">
                     <thead>
                        <tr>
                           <th>Sr No.</th>
                           <th>Image</th>
                           <th>Name</th>
                           <th>Action</th>
                        </tr>
                     </thead>
                     <tbody> 
                        <?php
                           $blog_tag = blog_tag();
                           $count =1;
                           while($blog_tag_row = mysqli_fetch_array($blog_tag))
                           {
                            extract($blog_tag_row);
                            if($blog_tag_image !='')
                            {
                              $image = IMAGE_PATH.'blog_tag/'.$blog_tag_image;
                            }
                            else
                            {
                              $image = IMAGE_PATH.'no_image.png';
                            }
                            
                        ?>
                        <tr>
                           <td><?php echo $count++;?></td>
                           <td><img src="<?php echo $image;?>" class="img-thumbnail" style="width: 100px; height: 80px;"></td>
                           <td><?php echo $blog_tag_name;?></td>
                         
                           <td>
                              <div class="row">                                      
                                 <button data-toggle="modal" data-target="#editmodal<?php echo $blog_tag_id?>"  class="btn btn-primary btn-sm"><i class=" fas fa-edit"></i></button>&nbsp;&nbsp;
                                 <button data-toggle="modal" data-target="#delete<?php echo $blog_tag_id?>" class="btn btn-danger btn-sm"><i class=" fas fa-trash-alt"></i></button>
                              </div>
                           </td>
                        </tr>
                        <div class="modal fade" id="editmodal<?php echo $blog_tag_id;?>" tabindex="-1" role="dialog" aria-labelledby="editmodal<?php echo $blog_tag_id;?>" aria-hidden="true">
                           <div class="modal-dialog modal-lg">
                              <div class="modal-content">
                                 <div class="modal-header">
                                    <h4 class="modal-title" id="myModalLabel">Edit Record</h4>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                    </button>
                                 </div>
                                 <form method='post' action='<?php echo FORM_PATH;?>edit_blog_tag.php' id="edit_form" enctype="multipart/form-data">
                                    <div class="modal-body">
                                       <div class="form-group row">
                                          <label for="blog_tag_name" class="col-sm-2 col-form-label text-center">Name</label>
                                          <div class="col-sm-8">
                                             <input type="text" class="form-control" value="<?php echo $blog_tag_name;?>" required id="blog_tag_name" name="blog_tag_name" placeholder="Name">
                                          </div>
                                       </div>
                                       <input type="hidden" name="id" value="<?php echo $blog_tag_id;?>">
                                       
                                      <div class="form-group row">
                                          <label for="inputPassword3" class="col-sm-2 col-form-label text-center">Profile</label>
                                          <div class="col-sm-8">
                                             <input type="file"  class="form-control" id="picture" name="file" onchange="previewFile1(this)">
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
                                          if($blog_tag_image == "")
                                            {
                                              $image = IMAGE_PATH.'no_image.png';
                                            }
                                            else
                                            {
                                             $image = IMAGE_PATH.'blog_tag/'.$blog_tag_image;
                                            }
                                          ?>
                                       <div class="form-group row">
                                          <label for="banner" class="col-sm-2 col-form-label text-center">Profile:</label>
                                          <div class="col-sm-8">
                                             <img id="previewHolder" class="img-thumbnail" src="<?php echo $image;?>" alt="Uploaded Image Preview Holder" width="200px" height="200px"/>
                                          </div>
                                       </div>
                                      
                                    </div>
                                    <div class="modal-footer">
                                       <button type="button" class="btn btn btn-outline-danger" data-dismiss="modal">Close</button>
                                       <input name="update" value="Update" type="submit" class="btn btn-primary" id="edit">
                                    </div>
                                 </form>
                              </div>
                           </div>
                        </div>
                
                        <div class="modal fade" id="delete<?php echo $blog_tag_id?>" tabindex="-1" role="dialog" aria-labelledby="delete<?php echo $blog_tag_id?>" aria-hidden="true">
                           <div class="modal-dialog ">
                              <div class="modal-content">
                                 <div class="modal-header">
                                    <h4 class="modal-title" id="myModalLabel">Delete record</h4>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                    </button>
                                 </div>
                                 <form method='get' action='<?php echo FORM_PATH;?>delete.php' enctype="multipart/form-data">
                                    <input type="hidden" name="blog_tag_id" value="<?php echo $blog_tag_id;?>">
                                    <div class="modal-body">
                                       <div class="form-group row">
                                         <center> <h3>Are you sure you want to delete this record?</h3></center>
                                       </div>
                                    </div>
                                    <div class="modal-footer">
                                       <button type="button" class="btn btn btn-outline-warning" data-dismiss="modal">Close</button>
                                       <input name="blog_tag" value="Delete" type="submit" class="btn btn-danger" id="Save">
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
               <form method='post' action='<?php echo FORM_PATH;?>add_blog_tag.php' enctype="multipart/form-data">
                  <div class="modal-body">
                     <div class="form-group row">
                        <label for="blog_tag_name" class="col-sm-2 col-form-label text-center">Name</label>
                        <div class="col-sm-8">
                           <input type="text" class="form-control" required id="blog_tag_name" name="blog_tag_name" placeholder="Name">
                        </div>
                     </div>
                  
                     <div class="form-group row">
                        <label for="inputPassword3" class="col-sm-2 col-form-label text-center">Profile</label>
                        <div class="col-sm-8">
                           <input type="file"   class="form-control" id="picture2" name="file" onchange="previewFile(this);">
                        </div>
                     </div>
                     <div class="form-group row">
                        <label for="banner" class="col-sm-2 col-form-label text-center">Profile:</label>
                        <div class="col-sm-8">
                           <img id="previewImg" src="<?php echo IMAGE_PATH;?>image_preview.png" alt="Uploaded Image Preview Holder" width="200px" height="200px"/>
                        </div>
                     </div>
                     <script>
                        function previewFile(input){
                             var file = $("#picture2").get(0).files[0];
                      
                             if(file){
                                 var reader = new FileReader();
                      
                                 reader.onload = function(){
                                     $("#previewImg").attr("src", reader.result);
                                 }
                      
                                 reader.readAsDataURL(file);
                             }
                         }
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