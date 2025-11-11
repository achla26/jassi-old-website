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
               <h5 class="card-title">Permotions</h5>
               <div class="table-responsive">
                  <table id="zero_config" class="table table-striped table-bordered">
                     <thead>
                        <tr>
                           <th>Sr No.</th>
                           <th>Image</th>
                           <th>Name</th>
                           <th>Link</th>
                           <th>Action</th>
                        </tr>
                     </thead>
                      <tbody>
                              <?php
                                 $i=1;
                                   $res=mysqli_query($db,"select * from `services` order by service_id desc");
                                   while($row=mysqli_fetch_array($res))
                                   {
                                     extract($row);
                                   
                                 ?>
                              <tr>
                                 <td><?php echo $i++;?></td>
                                 <?php
                                    if($service_image == "")
                                      {
                                        $image = IMAGE_PATH.'no_image.png';
                                      }
                                      else
                                      {
                                       $image = IMAGE_PATH.'other/'.$service_image;
                                      }
                                    ?>
                                 <td><img class="img img-thumbnail" src="<?php echo $image;?>" width="100" style="height: 80px;"></td>
                                 <td><?php echo $service_title;?></td>
                                <td><?php echo $service_link;?></td>
                                 <td>
                                    <button data-toggle="modal" data-target="#editmodal<?php echo $service_id?>"  class="btn btn-primary btn-sm"><i class=" fas fa-edit"></i>Edit</button>&nbsp;&nbsp;
                                     <button data-toggle="modal" data-target="#delete<?php echo $service_id?>" class="btn btn-danger btn-sm"><i class=" fas fa-trash-alt"></i>Delete</button>
                                    </button>
                                 </td>
                          <div class="modal fade" id="editmodal<?php echo $service_id;?>" tabindex="-1" role="dialog" aria-labelledby="editmodal<?php echo $service_id;?>" aria-hidden="true">
                           <div class="modal-dialog modal-lg">
                              <div class="modal-content">
                                 <div class="modal-header">
                                    <h4 class="modal-title" id="myModalLabel">Edit Record</h4>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                    </button>
                                 </div>
                                 <form method='post' action='<?php echo FORM_PATH;?>edit_service.php' enctype="multipart/form-data">
                                    <div class="modal-body">
                                       <div class="form-group row">
                                          <label for="service_title" class="col-sm-2 col-form-label text-center">Name</label>
                                          <div class="col-sm-8">
                                             <input type="text" class="form-control" value="<?php echo $service_title;?>"  id="service_title" name="service_title" placeholder="Name">
                                          </div>
                                       </div>
                                       <div class="form-group row">
                                          <label for="service_link" class="col-sm-2 col-form-label text-center">Link</label>
                                          <div class="col-sm-8">
                                             <input type="text" class="form-control" value="<?php echo $service_link;?>"  id="service_link" name="service_link" placeholder="Name">
                                          </div>
                                       </div>
                                       <input type="hidden" name="id" value="<?php echo $service_id;?>">
                                       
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
                                           if($service_image == "")
                                      {
                                        $image = IMAGE_PATH.'no_image.png';
                                      }
                                      else
                                      {
                                       $image = IMAGE_PATH.'other/'.$service_image;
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
                                       <input name="update" value="Update" type="submit" class="btn btn-primary" >
                                    </div>
                                 </form>
                              </div>
                           </div>
                        </div>
                                   <div class="modal fade" id="delete<?php echo $service_id?>" tabindex="-1" role="dialog" aria-labelledby="delete<?php echo $service_id?>" aria-hidden="true">
                           <div class="modal-dialog ">
                              <div class="modal-content">
                                 <div class="modal-header">
                                    <h4 class="modal-title" id="myModalLabel">Delete record</h4>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                    </button>
                                 </div>
                                 <form method='get' action='<?php echo FORM_PATH;?>delete.php' >
                                    <input type="hidden" name="service_id" value="<?php echo $service_id;?>">
                                    <div class="modal-body">
                                       <div class="form-group row">
                                         <center> <h3>Are you sure you want to delete this record?</h3></center>
                                       </div>
                                    </div>
                                    <div class="modal-footer">
                                       <button type="button" class="btn btn btn-outline-warning" data-dismiss="modal">Close</button>
                                       <input name="service" value="Delete" type="submit" class="btn btn-danger">
                                    </div>
                                 </form>
                              </div>
                           </div>
                        </div>
                              </tr>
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
                <form method='post' action='<?php echo FORM_PATH;?>add_service.php' enctype="multipart/form-data">
                           <div class="modal-body">
                     
                              <div class="form-group row">
                                 <label for="service_title" class="col-sm-2 col-form-label">Title</label>
                                 <div class="col-sm-8">
                                    <input type="text" class="form-control"  id="service_title" name="service_title" placeholder="Title">
                                 </div>
                              </div>
                               <div class="form-group row">
                                 <label for="service_link" class="col-sm-2 col-form-label">Link</label>
                                 <div class="col-sm-8">
                                    <input type="text" class="form-control"  id="service_link" name="service_link" placeholder="Link">
                                 </div>
                              </div>
                              
                              <div class="form-group row">
                                 <label for="inputPassword3" class="col-sm-2 col-form-label">Image</label>
                                 <div class="col-sm-8">
                                    <input type="file"  class="form-control" id="picture1" name="file" >
                                 </div>
                              </div>
                       
                              <div class="form-group row">
                                 <label for="banner" class="col-sm-2 col-form-label">Logo:</label>
                                 <div class="col-sm-8">
                                  <img id="previewHolder1" src="<?php echo $system_url;?>images/image_preview.png" alt="Uploaded Image Preview Holder" width="200px" height="200px"/>
                                 </div>
                              </div>
                              
                              <script>
                                 function readURL(input) {
                                  if (input.files && input.files[0]) {
                                    var reader = new FileReader();
                                    reader.onload = function(e) {
                                      $('#previewHolder1').attr('src', e.target.result);
                                    }

                                    reader.readAsDataURL(input.files[0]);
                                  }
                                }

                                $("#picture1").change(function() {
                                  readURL(this);
                                });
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