<?php
  session_start();
  include "../libs/config.php";
   
   if(isset($_POST['save']))
  {
      $blog_category_name = mysqli_real_escape_string($db,$_POST['blog_category_name']);
    
      $blog_category_name = htmlentities($blog_category_name);
   
      if($_FILES["file"]["name"] !="")
      { 
        $filename = time().str_replace(' ', '_',$_FILES['file']['name']);
        $tmp_name = $_FILES["file"]["tmp_name"];    
        $imageFileType = strtolower(pathinfo($filename,PATHINFO_EXTENSION));
        $extensions_arr = array("jpg","jpeg","gif","png","ico");
        $size = $_FILES['file']['size'];
        $location = "../images/blog/category/".$filename;
        if( in_array($imageFileType,$extensions_arr) )
        {
            $move_file = move_uploaded_file($tmp_name, $location); 
            $query_upload="insert into  `blog_category`(`blog_category_name`,`blog_category_image`,`status`)values('$blog_category_name','$filename','1')";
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
                  header("location: $admin_url/blog_category.php");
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
                  header("location: $admin_url/blog_category.php");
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
            header("location: $admin_url/blog_category.php");
        }
      }
      else
      {
        $query_upload="insert into  `blog_category`(`blog_category_name`,`status`)values('$blog_category_name','$status')";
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
                  header("location: $admin_url/blog_category.php");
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
                  header("location: $admin_url/blog_category.php");
              }
      }
      
    }
  ?>