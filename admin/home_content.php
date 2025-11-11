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
               <h5 class="card-title">Home Page Setting</h5>
               <div class="container">
        
            <hr>
            <div class="row">
               <div class="col-md-3 mb-3">
                  <ul class="nav nav-pills flex-column" id="myTab" role="tablist">
                     <li class="nav-item">
                        <a class="nav-link active" id="content-tab" data-toggle="tab" href="#content" role="tab" aria-controls="content" aria-selected="true">Page Content</a>
                     </li>
                    
                     <li class="nav-item">
                        <a class="nav-link" id="contact-tab" data-toggle="tab" href="#contact" role="tab" aria-controls="contact" aria-selected="false">Contact information</a>
                     </li>
                      <li class="nav-item">
                        <a class="nav-link" id="logo-tab" data-toggle="tab" href="#logo" role="tab" aria-controls="logo" aria-selected="false">Logo / Video</a>
                     </li>
               
                  </ul>
               </div>
               <!-- /.col-md-4 -->
               <div class="col-md-9">
                  <form action="<?php echo FORM_PATH;?>content.php" method="post" enctype="multipart/form-data">
                     <div class="tab-content" id="myTabContent">
                        <div class="tab-pane fade show active" id="content" role="tabpanel" aria-labelledby="content-tab">
                           <div class="form-group row">
                              <label for="title" class="col-sm-2 ">Title</label>
                              <div class="col-sm-9">
                                  <textarea id="title" class="form-control" name="title" placeholder="Title"><?php echo $title;?></textarea>
                               </div>
                           </div>
                    <div class="form-group row">
                        <label for="inputPassword3" class="col-sm-2 ">Short Description</label>
                        <div class="col-sm-9">
                           <textarea id="description" class="form-control" name="description" placeholder="Description"><?php echo $description;?></textarea>
                        </div>
                     </div>
                     <div class="form-group row">
                        <label for="banner" class="col-sm-2 ">Sub Title:</label>
                        <div class="col-sm-9">
                          <textarea id="sub_title" class="form-control" name="sub_title" placeholder="Sub Title"><?php echo $sub_title;?></textarea>
                        </div>
                     </div>
                      </div>

                        <div class="tab-pane fade show " id="contact" role="tabpanel" aria-labelledby="contact-tab">
                          <div class="card-body">
              
                     
                     
                     <div class="form-group row">
                        <label for="contact_email" class="col-sm-2 col-form-label">Email Address</label>
                        <div class="col-sm-10">
                           <input type="email" required="" class="form-control" id="contact_email" value="<?php echo $contact_email;?>" name="contact_email" placeholder="Email Address">
                        </div>
                     </div>

                     
                    
                     <div class="form-group row">
                        <label for="system_contact" class="col-sm-2 col-form-label">Mobile No.</label>
                        <div class="col-sm-10">
                           <input type="text" required="" class="form-control"  id="system_contact" value="<?php echo $system_contact;?>" name="system_contact" placeholder="Mobile No.">
                        </div>
                     </div>
                     <div class="form-group row">
                        <div class="col-sm-2">Address</div>
                        <div class="col-sm-10">
                           <textarea required="" class="form-control" name="address"><?php echo $address;?></textarea>
                        </div>
                     </div>

               </div>
                        </div>



                      <div class="tab-pane fade show " id="logo" role="tabpanel" aria-labelledby="logo-tab">
                        <div class="form-group row">
                        <label for="inputPassword3" class="col-sm-2 col-form-label">Header Logo</label>
                        <div class="col-sm-6">
                           <input type="file"  class="form-control" name="header_logo" onchange="document.getElementById('para1').src = window.URL.createObjectURL(this.files[0])">
                        </div>
                        <div class="col-md-4">
                          <img id="para1" src="<?php echo IMAGE_PATH;?>other/<?php echo $header_logo;?>" alt="" width="50px" height="50px" style="border: 1px solid #e3e6f0;padding: 2px;"/>
                        </div>
                     </div>
                    <!--  <div class="form-group row">
                        <label for="inputPassword3" class="col-sm-2 col-form-label">Footer Logo</label>
                        <div class="col-sm-6">
                           <input type="file"  class="form-control" name="footer_logo" onchange="document.getElementById('para2').src = window.URL.createObjectURL(this.files[0])">
                        </div>
                        <div class="col-md-4">
                          <img id="para2" src="<?php echo IMAGE_PATH;?>other/<?php echo $footer_logo;?>" alt="" width="50px" height="50px" style="border: 1px solid #e3e6f0;padding: 2px;"/>
                        </div>
                     </div> -->
                    
                 

                     <div class="form-group row">
                        <label for="inputPassword3" class="col-sm-2 col-form-label">Favicon</label>
                        <div class="col-sm-6">
                           <input type="file"  class="form-control" name="favicon" onchange="document.getElementById('para4').src = window.URL.createObjectURL(this.files[0])">
                        </div>
                        <div class="col-md-4">
                          <img id="para4" src="<?php echo IMAGE_PATH;?>other/<?php echo $favicon;?>" alt="" width="50px" height="50px" style="border: 1px solid #e3e6f0;padding: 2px;"/>
                        </div>
                     </div>

                      
                      </div>
                  </div>
                  <hr>
                  <center>
                     <a href="<?php echo ADMIN_PATH;?>Dashboard"><button type="button" class="btn btn btn-danger" >Cancel</button></a>
                     <input type="submit" name="save" class=" btn  btn-primary" value="Update">
                  </center>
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