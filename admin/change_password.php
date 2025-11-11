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
           <h5 class="card-title">Change Password</h5><hr><br>
            <div class="row">
          
               <div class="col-md-12">
                  <form method='post' id="myform" name="myform" action='<?php echo FORM_PATH;?>change_admin_password.php' enctype="multipart/form-data">
                      <div class="form-group row">
                        <label for="new_password" class="col-sm-2 col-form-label">Old Password</label>
                        <div class="col-sm-10">
                           <input type="text"  class="form-control" name="old_password" id="old_password" placeholder="Password">
                            <p id="msg1"></p>
                        </div>
                       
                     </div>

                     <div class="form-group row">
                        <label for="new_password" class="col-sm-2 col-form-label">New Password</label>
                        <div class="col-sm-10">
                           <input type="text"  class="form-control"  id="new_password"  name="new_password" placeholder="Password">
                           <p id="msg2"></p>
                        </div>
                        
                     </div>

                      <div class="form-group row">
                        <label for="new_password" class="col-sm-2 col-form-label">Confirm Password</label>
                        <div class="col-sm-10">
                           <input type="text"  class="form-control"  id="confirm_password" name="confirm_password" placeholder="Password">
                            <p id="msg"></p>
                           <p id="msg3"></p>
                        </div>

                     </div>
                    
                   
                     <hr>
                     <div class="form-group row">
                        <div class="col-sm-3"></div>
                        <div class="col-sm-7">
                           <a href="<?php echo ADMIN_PATH;?>Dashboard" name="" class="btn btn-outline-danger">cancel</a>
                           <button type="button" id="save" class="btn btn-primary">Save</button>
                        </div>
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
      <script type="text/javascript">
       $(document).ready(function(){
        $("#save").click(function(){
          var old_password = $("#old_password").val();
          var id = $("#delivery_boy").val();
          var confirm_password = $("#confirm_password").val();
          var new_password = $("#new_password").val();
           if(old_password == '')
          {
              $("#msg1").html("<p style='color:red;'>Enter you password </p>");
          }
          
         else if(new_password == '')
          {
              $("#msg2").html("<p style='color:red;'>Enter you password </p>");
          } 
          else if(confirm_password == '')
          {
              $("#msg3").html("<p style='color:red;'>Enter you password </p>");
          } 
         else if(new_password != confirm_password)
          {
              $("#msg").html("<p style='color:red;'>Confirmed password does not match </p>");
          } 
            else
            {
                document.myform.submit();
           }
               });
         });
         
      </script>    
      <?php
         include "includes/footer_area.php";
         ?>
   </div>
</div>
<?php
   include "includes/footer.php";
   ?>