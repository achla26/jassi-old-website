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
               <h5 class="card-title">Slider</h5>
               <div class="table-responsive">
                  <table id="zero_config" class="table table-striped table-bordered">
                     <thead>
                        <tr>
                           <th>Sr No.</th>
                           <th>Image</th>
                           <th>Status</th>
                           <th>Action</th>
                        </tr>
                     </thead>
                     <tbody>
                        <?php
                           $slider = slider();
                           $count =1;
                           while($slider_row = mysqli_fetch_array($slider))
                           {
                            extract($slider_row);
                        ?>
                        <tr>
                           <td><?php echo $count++;?></td>
                           <td>
                              <div class="col-lg-12 col-sm-6">
                                <img src="<?php echo IMAGE_PATH;?>slider/<?php echo $slider_image;?>" class="img-thumbnail" style="width: 100px; height: 80px;">
                              </div>
                            </td>
                            <td>
                                   
                              <?php
                                 if($status ==1)
                                 {
                                     $class='success';
                                     $text = 'Activate';
                                 }
                                 else
                                 {
                                   $class='danger';
                                   $text = 'Deactivate';
                                 }
                                 ?>
                              <div id="status_change<?php echo $slider_id;?>">
                                 <button type="button" id="status1<?php echo $slider_id;?>" onclick="status_change(<?php echo $slider_id;?>,<?php echo $status;?>,'slider');" class="btn btn-<?php echo $class;?>"><?php echo $text;?></button> 
                              </div>
                           </td>
                            
                      <td>
                              <div class="row">                                      
                                 <a href="<?php echo ADMIN_PATH;?>UpdateSlider/<?php echo $slider_id;?>"> <button class="btn btn-primary btn-sm"><i class=" fas fa-edit"></i>Edit</button></a>&nbsp;&nbsp;
                                 <button data-toggle="modal" data-target="#delete<?php echo $slider_id?>" class="btn btn-danger btn-sm"><i class=" fas fa-trash-alt"></i>&nbsp;&nbsp;Delete</button>
                              </div>
                           </td>
                        
                        </tr>
                    
                        <div class="modal fade" id="delete<?php echo $slider_id?>" tabindex="-1" role="dialog" aria-labelledby="delete<?php echo $slider_id?>" aria-hidden="true">
                           <div class="modal-dialog ">
                              <div class="modal-content">
                                 <div class="modal-header">
                                    <h4 class="modal-title" id="myModalLabel">Delete record</h4>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                    </button>
                                 </div>
                                 <form method='get' action='<?php echo FORM_PATH;?>delete.php' enctype="multipart/form-data">
                                    <input type="hidden" name="slider_id" value="<?php echo $slider_id;?>">
                                    <div class="modal-body">
                                       <div class="form-group row">
                                         <center> <h3>Are you sure you want to delete this record?</h3></center>
                                       </div>
                                    </div>
                                    <div class="modal-footer">
                                       <button type="button" class="btn btn btn-outline-warning" data-dismiss="modal">Close</button>
                                       <input name="slider" value="Delete" type="submit" class="btn btn-danger" id="Save">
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
               <form method='post' action='<?php echo FORM_PATH;?>slider.php' enctype="multipart/form-data">
                  <div class="card-body">
                    
                       
                       
                    
                        <h3 class="text-center" style="background: #20409c;color: #fff;">Title</h3>
                        <div class="form-group">
                           <div class="col-sm-12">
                              <label class="control-label" for="slider_title">Text*</label>
                              <textarea class="form-control" name="slider_title" id="slider_title" rows="5" placeholder="Enter Title Text"></textarea>
                           </div>
                        </div>
                        <div class="form-group">
                           <div class="col-sm-12">
                              <div class="row">
                                 <div class="col-sm-2">
                                    <label class="control-label" for="slider_title_size">Font Size *<span> (px)</span></label>
                                    <input class="form-control" type="number" name="slider_title_size" value="" min="1">
                                 </div>
                                 <div class="col-sm-2">
                                    <label class="control-label" for="slider_title_color">Font Color *</label>
                                    <div id="cp2" class="input-group colorpicker-component cp colorpicker-element">
                                       <input type="text" name="slider_title_color" value="#000000" class="form-control cp colorpicker-element">
                                       <span class="input-group-addon"><i style="border: 2px solid rgb(0, 0, 0); width: 20px; height: 20px; background-color: rgb(0, 0, 0);"></i></span>
                                    </div>
                                 </div>
                                  <div class="col-sm-4">
                                    <label class="control-label" for="slider_title_style">Font Style *</label>
                                    <select class="form-control" id="slider_title_style" name="slider_title_style">
                                       <option style="font-family: arial">Arial</option>
                                        <option style="font-family: 'Times New Roman'">Times New Roman</option>
                                        <option style="font-family: Verdana">Verdana</option>
                                        <option style="font-family: 'Comic Sans Serif'">Comic Sans Serif</option>
                                        <option style="font-family: 'Trebuchet MS'">Trebuchet MS</option>
                                    </select>
                                 </div>
                                 <div class="col-sm-4">
                                    <label class="control-label" for="slider_title_anim">Animation *</label>
                                    <select class="form-control" id="slider_title_anim" name="slider_title_anim">
                                       <option value="fadeIn">fadeIn</option>
                                       <option value="fadeInDown">fadeInDown</option>
                                       <option value="fadeInLeft">fadeInLeft</option>
                                       <option value="fadeInRight">fadeInRight</option>
                                       <option value="fadeInUp">fadeInUp</option>
                                       <option value="flip">flip</option>
                                       <option value="flipInX">flipInX</option>
                                       <option value="flipInY">flipInY</option>
                                       <option value="slideInUp">slideInUp</option>
                                       <option value="slideInDown">slideInDown</option>
                                       <option value="slideInLeft">slideInLeft</option>
                                       <option value="slideInRight">slideInRight</option>
                                       <option value="rollIn">rollIn</option>
                                    </select>
                                 </div>
                              </div>
                           </div>
                        </div>
                        <script type="text/javascript">
                           $('#cp2').colorpicker();
                        </script>
                        <h3 class="text-center" style="background: #20409c;color: #fff;">Description</h3>
                        <div class="form-group">
                           <div class="col-sm-12">
                              <label class="control-label" for="slider_description">Text*</label>
                              <textarea class="form-control" name="slider_description" id="slider_description" rows="5" placeholder="Enter Title Text"></textarea>
                           </div>
                        </div>
                        <div class="form-group">
                           <div class="col-sm-12">
                              <div class="row">
                                 <div class="col-sm-2">
                                    <label class="control-label" for="slider_description_size">Font Size *<span> (px)</span></label>
                                    <input class="form-control" type="number" name="slider_description_size" value="" min="1">
                                 </div>
                                 <div class="col-sm-2">
                                    <label class="control-label" for="slider_description_color">Font Color *</label>
                                    <div id="cp3" class="input-group colorpicker-component cp colorpicker-element">
                                       <input type="text" name="slider_description_color" value="#000000" class="form-control cp colorpicker-element">
                                       <span class="input-group-addon"><i style="border: 2px solid rgb(0, 0, 0); width: 20px; height: 20px; background-color: rgb(0, 0, 0);"></i></span>
                                    </div>
                                 </div>
                                  <div class="col-sm-4">
                                    <label class="control-label" for="slider_description_style">Font Style *</label>
                                    <select class="form-control" id="slider_description_style" name="slider_description_style">
                                      <option style="font-family: arial">Arial</option>
    <option style="font-family: 'Times New Roman'">Times New Roman</option>
    <option style="font-family: Verdana">Verdana</option>
    <option style="font-family: 'Comic Sans Serif'">Comic Sans Serif</option>
    <option style="font-family: 'Trebuchet MS'">Trebuchet MS</option>
                                    </select>
                                 </div>
                                 <div class="col-sm-4">
                                    <label class="control-label" for="slider_description_anim">Animation *</label>
                                    <select class="form-control" id="slider_description_anim" name="slider_description_anim">
                                       <option value="fadeIn">fadeIn</option>
                                       <option value="fadeInDown">fadeInDown</option>
                                       <option value="fadeInLeft">fadeInLeft</option>
                                       <option value="fadeInRight">fadeInRight</option>
                                       <option value="fadeInUp">fadeInUp</option>
                                       <option value="flip">flip</option>
                                       <option value="flipInX">flipInX</option>
                                       <option value="flipInY">flipInY</option>
                                       <option value="slideInUp">slideInUp</option>
                                       <option value="slideInDown">slideInDown</option>
                                       <option value="slideInLeft">slideInLeft</option>
                                       <option value="slideInRight">slideInRight</option>
                                       <option value="rollIn">rollIn</option>
                                    </select>
                                 </div>
                              </div>
                           </div>
                        </div>
                        <script type="text/javascript">
                           $('#cp3').colorpicker();
                        </script>
                        <div class="form-group">
                           <div class="col-sm-12">
                              <label class="control-label" for="subtitle_text">Slider Image*</label>
                              <input type="file" class="form-control" name="file" onchange="document.getElementById('para4').src = window.URL.createObjectURL(this.files[0])">
                             
                              <div class="col-sm-6">
                                <img id="para4" src="http://localhost/flipkart/admin/images/image_preview.png" alt="" width="400px" height="250px" style="border: 1px solid #e3e6f0;padding: 2px;">
                              </div>
                           </div>
                        </div>
                       
                       
                        <h3 class="text-center" style="background: #20409c;color: #fff;">Content Position</h3>
                        <div class="form-group">
                           <div class="col-sm-12">
                              <label class="control-label" for="subtitle_text">Text*</label>
                              <select class="form-control" id="slider_position" name="slider_position">
                                 <option value="">Select Position</option>
                                 <option value="left">Left</option>
                                 <option value="center">Center</option>
                                 <option value="right">Right</option>
                              </select>
                           </div>
                        </div>
                       
                    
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