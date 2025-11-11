<?php
  include "../libs/config.php";
   
   if(isset($_POST['save']))
  {
       
      $about_title = get_safe_value($db,$_POST['about_title']);
     
      $about_description = get_safe_value($db,$_POST['about_description']);
      
       $about_title = htmlentities($about_title);
     
      $about_description = htmlentities($about_description);
      
     

      if($_FILES["file"]["name"] !="")
      { 
        $filename = time().str_replace(' ', '_',$_FILES['file']['name']);
        $tmp_name = $_FILES["file"]["tmp_name"];    
        $imageFileType = strtolower(pathinfo($filename,PATHINFO_EXTENSION));
        $extensions_arr = array("jpg","jpeg","gif","png","ico");
        $size = $_FILES['file']['size'];
        $location = "../images/banner/".$filename;
        if( in_array($imageFileType,$extensions_arr) )
        {
            $move_file = move_uploaded_file($tmp_name, $location);
            $query_upload="update `gernal_setting` set `about_title`='$about_title',`about_description`='$about_description',`about_banner`='$filename' where `gernal_setting_id` = 1";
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

                           redirect(ADMIN_PATH.'About');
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
                   redirect(ADMIN_PATH.'About');
              }
         
        }
         else
        {
          $_SESSION['msg'] ="<div class='alert alert-danger' role='alert'>
                       <button type='button' class='close' data-dismiss='alert' aria-label='Close'><span aria-hidden='true'>&times;</span></button>
                       <strong>Warning!</strong> Format Is Not Valid.
                     </div>
                     <script>
                         window.setTimeout(function() {
                         $('.alert').fadeTo(500, 0).slideUp(500, function(){
                             $(this).remove();
                         });
                     }, 4000);
                     </script>";
             redirect(ADMIN_PATH.'About');
        }
      }
      else
      {
        $query_upload="insert into  `gernal_setting`(`about_title`,`about_description`)
            values('$about_title','$about_description')";

       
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
                   redirect(ADMIN_PATH.'About');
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
                   redirect(ADMIN_PATH.'About');
              }
      }
      
    }
  ?>