<?php
 include "../libs/config.php"; 

   if(isset($_POST['update']))
  {
      $id = mysqli_real_escape_string($db,$_POST['id']);
      $category_name = mysqli_real_escape_string($db,$_POST['category_name']);
      $id = htmlentities($id);
      $category_name = htmlentities($category_name);
      
      if($_FILES["file"]["name"] !="")
      {      

        $sel = "select * from `category` where `category_id`= '$id'";
        $run = mysqli_query($db, $sel);
        while($row = mysqli_fetch_array($run))
        {
          extract($row);
        }
        if($category_image != '')
        {
         unlink(SERVER_IMAGE_PATH.'category/'.$category_image);
        }
        $filename = time().str_replace(' ', '_',$_FILES['file']['name']);
        $tmp_name = $_FILES["file"]["tmp_name"];    
        $imageFileType = strtolower(pathinfo($filename,PATHINFO_EXTENSION));
        $extensions_arr = array("jpg","jpeg","gif","png","ico");
        $size = $_FILES['file']['size'];
        $location = SERVER_IMAGE_PATH."category/".$filename;
        if( in_array($imageFileType,$extensions_arr) )
        {
            $move_file = move_uploaded_file($tmp_name, $location);
            $query_upload="update  `category` set `category_name` ='$category_name',`category_image`='$filename' where `category_id` = $id";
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
                redirect(ADMIN_PATH.'Category');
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
                 redirect(ADMIN_PATH.'Category');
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
           redirect(ADMIN_PATH.'Category');
        }
      }
      else
      {
       $query_upload="update  `category` set `category_name` ='$category_name' where `category_id` = $id";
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
                 redirect(ADMIN_PATH.'Category');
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
                 redirect(ADMIN_PATH.'Category');
              }
      }
      
    }
    
  
  ?>