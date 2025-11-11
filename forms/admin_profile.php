<?php
  include "../libs/config.php";
if(isset($_POST['update']))
{
    $admin_username = get_safe_value($db,$_POST['admin_username']);
    $admin_name = get_safe_value($db,$_POST['admin_name']);
  if($_FILES["file"]["name"] !="")
      { 
        $filename = time().str_replace(' ', '_',$_FILES['file']['name']);
        $tmp_name = $_FILES["file"]["tmp_name"];    
        $imageFileType = strtolower(pathinfo($filename,PATHINFO_EXTENSION));
        $extensions_arr = array("jpg","jpeg","gif","png","ico");
        $size = $_FILES['file']['size']; 
        $location = SERVER_IMAGE_PATH."other/".$filename;
        if(in_array($imageFileType,$extensions_arr) )
        {  
          $move_file = move_uploaded_file($tmp_name, $location); 
            $query_upload = "update  `admin` set `admin_username`='$admin_username',`admin_name`='$admin_name', `admin_image`='$filename' where `admin_id`='".$_SESSION['admin_id']."'";
            $query_run = mysqli_query($db,$query_upload);
            if($query_run)
            {
                 $_SESSION['msg'] ="<div class='alert alert-success' role='alert'>
                         <button type='button' class='close' data-dismiss='alert' aria-label='Close'><span aria-hidden='true'>&times;</span></button>
                         <strong>Success! </strong>Profile Updated.
                       </div>
                       <script>
                           window.setTimeout(function() {
                           $('.alert').fadeTo(500, 0).slideUp(500, function(){
                               $(this).remove();
                           });
                       }, 4000);
                       </script>"; 
                  redirect(ADMIN_PATH.'Profile');
            }
            else
    {
        $_SESSION['msg'] ="<div class='alert alert-danger' role='alert'>
                 <button type='button' class='close' data-dismiss='alert' aria-label='Close'><span aria-hidden='true'>&times;</span></button>
                 <strong>Alert! </strong> Something went wrong.
               </div>
               <script>
                   window.setTimeout(function() {
                   $('.alert').fadeTo(500, 0).slideUp(500, function(){
                       $(this).remove();
                   });
               }, 4000);
               </script>";  
     redirect(ADMIN_PATH.'Profile');
    }
        }
      }
       else
      {
       $query_upload = "update  `admin` set `admin_username`='$admin_username',`admin_name`='$admin_name' where `admin_id`='$admin_id'";
         $query_run= mysqli_query($db,$query_upload) or die ('MySQL connect failed. '.$query_upload . mysqli_error());
            if($query_run==true)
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
                   redirect(ADMIN_PATH.'Profile');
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
                   redirect(ADMIN_PATH.'Profile');
              }
      }
    
}  
?>
