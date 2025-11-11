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
                  $id = $_GET['id'];
               $res=slider_select($id);
               while($row=mysqli_fetch_array($res))
               {
                  extract($row);
               }
                  ?></div>
         <div class="card">
            <div class="card-body">
               <h5 class="card-title">Edit Slider</h5>
               <form method='post' action='<?php echo FORM_PATH;?>edit_slider.php' enctype="multipart/form-data">
                  <div class="card-body">
                    
                       
                       
                    
                        <h3 class="text-center" style="background: #20409c;color: #fff;">Title</h3>
                        <div class="form-group">
                           <div class="col-sm-12">
                              <label class="control-label" for="slider_title">Text*</label>
                              <textarea class="form-control" name="slider_title" id="slider_title" rows="5" placeholder="Enter Title Text"><?php echo $slider_title;?></textarea>
                           </div>
                        </div>
                        <div class="form-group">
                           <div class="col-sm-12">
                              <div class="row">
                                 <div class="col-sm-2">
                                    <label class="control-label" for="slider_title_size">Font Size *<span> (px)</span></label>
                                    <input class="form-control" type="number" name="slider_title_size" value="<?php echo $slider_title_size;?>" min="1">
                                 </div>
                                 <div class="col-sm-2">
                                    <label class="control-label" for="slider_title_color">Font Color *</label>
                                    <div id="cp2" class="input-group colorpicker-component cp colorpicker-element">
                                       <input type="text" name="slider_title_color" value="<?php echo $slider_title_color;?>" class="form-control cp colorpicker-element">
                                       <span class="input-group-addon"><i style="border: 2px solid rgb(0, 0, 0); width: 20px; height: 20px; background-color: rgb(0, 0, 0);"></i></span>
                                    </div>
                                 </div>
                                  <div class="col-sm-4">
                                    <label class="control-label" for="slider_title_style">Font Style *</label>
                                    <select class="form-control" id="slider_title_style" name="slider_title_style">
                                      <option value="<?php echo $slider_title_style;?>"><?php echo $slider_title_style;?></option>
                                       <option style="font-family: arial">Arial</option>
                                        <option style="font-family: 'Times New Roman'">Times New Roman</option>
                                        <option style="font-family: Verdana">Verdana</option>
                                        <option style="font-family: 'Comic Sans Serif'">Comic Sans Serif</option>
                                        <option style="font-family: 'Trebuchet MS'">Trebuchet MS</option>
                                    </select>
                                 </div>
                                 <input type="hidden" name="id" value="<?php echo $id;?>">
                                 <div class="col-sm-4">
                                    <label class="control-label" for="slider_title_anim">Animation *</label>
                                    <select class="form-control" id="slider_title_anim" name="slider_title_anim"><option value="<?php echo $slider_title_anim;?>"><?php echo $slider_title_anim;?></option>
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
                              <textarea class="form-control" name="slider_description" id="slider_description" rows="5" placeholder="Enter Title Text"><?php echo $slider_description;?></textarea>
                           </div>
                        </div>
                        <div class="form-group">
                           <div class="col-sm-12">
                              <div class="row">
                                 <div class="col-sm-2">
                                    <label class="control-label" for="slider_description_size">Font Size *<span> (px)</span></label>
                                    <input class="form-control" type="number" name="slider_description_size" value="<?php echo $slider_description_size;?>" min="1">
                                 </div>
                                 <div class="col-sm-2">
                                    <label class="control-label" for="slider_description_color">Font Color *</label>
                                    <div id="cp3" class="input-group colorpicker-component cp colorpicker-element">
                                       <input type="text" name="slider_description_color" value="<?php echo $slider_description_color;?>" class="form-control cp colorpicker-element">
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
                                      <option value="<?php echo $slider_description_anim;?>"><?php echo $slider_description_anim;?></option>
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
                         <?php
                           if($slider_image =="")
                           {
                              $image = IMAGE_PATH.'image_preview.png';
                           }
                           else
                           {
                              $image = IMAGE_PATH.'slider/'.$slider_image;
                           }
                        ?>
                        <div class="form-group">
                           <div class="col-sm-12">
                              <label class="control-label" for="subtitle_text">Slider Image*</label>
                              <input type="file" class="form-control" name="file" onchange="document.getElementById('para4').src = window.URL.createObjectURL(this.files[0])">
                             
                              <div class="col-sm-6">
                                <img id="para4" src="<?php echo $image;?>" alt="" width="400px" height="250px" style="border: 1px solid #e3e6f0;padding: 2px;">
                              </div>
                           </div>
                        </div>
                       
                       
                        <h3 class="text-center" style="background: #20409c;color: #fff;">Content Position</h3>
                        <div class="form-group">
                           <div class="col-sm-12">
                              <label class="control-label" for="subtitle_text">Text*</label>
                              <select class="form-control" id="slider_position" name="slider_position">
                                  <option value="<?php echo $slider_position;?>"><?php echo $slider_position;?></option>
                                 <option value="left">Left</option>
                                 <option value="center">Center</option>
                                 <option value="right">Right</option>
                              </select>
                           </div>
                        </div>
                       
                    
                  </div>
                  <div class="modal-footer">
                     <a href="<?php echo ADMIN_PATH;?>Slider" class="btn btn btn-outline-danger" >Close</a>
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