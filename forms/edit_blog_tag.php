<?php
 include "../libs/config.php"; 

   if(isset($_POST['update']))
  {
      $id = mysqli_real_escape_string($db,$_POST['id']);
      $blog_tag_name = mysqli_real_escape_string($db,$_POST['blog_tag_name']);
      $id = htmlentities($id);
      $blog_tag_name = htmlentities($blog_tag_name);
      
      if($_FILES["file"]["name"] !="")
      {      

        $sel = "select * from `blog_tag` where `blog_tag_id`= '$id'";
        $run = mysqli_query($db, $sel);
        while($row = mysqli_fetch_array($run))
        {
          extract($row);
        }
        if($blog_tag_image != '')
        {
         unlink(SERVER_IMAGE_PATH.'blog_tag/'.$blog_tag_image);
        }
        $filename = time().str_replace(' ', '_',$_FILES['file']['name']);
        $tmp_name = $_FILES["file"]["tmp_name"];    
        $imageFileType = strtolower(pathinfo($filename,PATHINFO_EXTENSION));
        $extensions_arr = array("jpg","jpeg","gif","png","ico");
        $size = $_FILES['file']['size'];
        $location = SERVER_IMAGE_PATH."blog_tag/".$filename;
        if( in_array($imageFileType,$extensions_arr) )
        {
            $move_file = move_uploaded_file($tmp_name, $location);
            $query_upload="update  `blog_tag` set `blog_tag_name` ='$blog_tag_name',`blog_tag_image`='$filename' where `blog_tag_id` = $id";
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
                redirect(ADMIN_PATH.'BlogTags');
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
                 redirect(ADMIN_PATH.'BlogTags');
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
           redirect(ADMIN_PATH.'BlogTags');
        }
      }
      else
      {
       $query_upload="update  `blog_tag` set `blog_tag_name` ='$blog_tag_name' where `blog_tag_id` = $id";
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
                 redirect(ADMIN_PATH.'BlogTags');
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
                 redirect(ADMIN_PATH.'BlogTags');
              }
      }
      
    }
    
  
  ?>