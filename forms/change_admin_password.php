<?php
  include "../libs/config.php"; 

     $id = $_SESSION['admin_id'];
      
      $new_password = get_safe_value($db,$_POST['new_password']); 
      $new_password = md5($new_password);
      
     $old_password= $_POST['old_password'];
     $old_password = md5($old_password);
     $res=mysqli_query($db,"select `admin_password` from `admin` where `admin_id`='$id'");
     while($row=mysqli_fetch_array($res))
     {
       extract($row);
     }   
     if($old_password != $admin_password)
     {
       $_SESSION['msg'] ="<div class='alert alert-danger' role='alert'>
                             <button type='button' class='close' data-dismiss='alert' aria-label='Close'><span aria-hidden='true'>&times;</span></button>
                             <strong>Alert!</strong>old passord does not match.
                           </div>
                           <script>
                               window.setTimeout(function() {
                               $('.alert').fadeTo(500, 0).slideUp(500, function(){
                                   $(this).remove();
                               });
                           }, 4000);
                           </script>";
                   redirect(ADMIN_PATH."ChangePassword");
     }
      
      
       $query_upload="update  `admin` set `admin_password`='$new_password' where `admin_id` = $id";
          mysqli_query($db,$query_upload) or die ('MySQL connect failed. '.$query_upload . mysqli_error());
            if($query_upload==true)
            {
              $_SESSION['msg'] ="<div class='alert alert-success' role='alert'>
                             <button type='button' class='close' data-dismiss='alert' aria-label='Close'><span aria-hidden='true'>&times;</span></button>
                             <strong>Success!</strong> Data Updated Successfully.
                           </div>
                           <script>
                               window.setTimeout(function() {
                               $('.alert').fadeTo(500, 0).slideUp(500, function(){
                                   $(this).remove();
                               });
                           }, 4000);
                           </script>";
                   redirect(ADMIN_PATH."ChangePassword");
              }
              else
              {
                $_SESSION['msg'] ="<div class='alert alert-danger' role='alert'>
                             <button type='button' class='close' data-dismiss='alert' aria-label='Close'><span aria-hidden='true'>&times;</span></button>
                             <strong>Warning!</strong> Somthing Went Wrong.
                           </div>
                           <script>
                               window.setTimeout(function() {
                               $('.alert').fadeTo(500, 0).slideUp(500, function(){
                                   $(this).remove();
                               });
                           }, 4000);
                           </script>";
                   redirect(ADMIN_PATH."ChangePassword");
              }
    
    
    
  
  ?>