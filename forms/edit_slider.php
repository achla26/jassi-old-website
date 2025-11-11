<?php
  include "../libs/config.php";
   
   if(isset($_POST['save']))
  {
      $id = get_safe_value($db,$_POST['id']);
      
      $slider_title = get_safe_value($db,$_POST['slider_title']);
      $slider_title_size = get_safe_value($db,$_POST['slider_title_size']);
      $slider_title_color = get_safe_value($db,$_POST['slider_title_color']);
      $slider_title_anim = get_safe_value($db,$_POST['slider_title_anim']);
      $slider_title_style = get_safe_value($db,$_POST['slider_title_style']);

      $slider_description = get_safe_value($db,$_POST['slider_description']);
      $slider_description_size = get_safe_value($db,$_POST['slider_description_size']);
      $slider_description_color = get_safe_value($db,$_POST['slider_description_color']);
      $slider_description_anim = get_safe_value($db,$_POST['slider_description_anim']);
      $slider_title_style = get_safe_value($db,$_POST['slider_title_style']);

      $slider_position = get_safe_value($db,$_POST['slider_position']);

     $slider_title = htmlentities($slider_title);
      $slider_title_size = htmlentities($slider_title_size);
      $slider_title_color = htmlentities($slider_title_color);
      $slider_title_anim = htmlentities($slider_title_anim);
      $slider_description_anim = htmlentities($slider_description_anim);

      $slider_description = htmlentities($slider_description);
      $slider_description_size = htmlentities($slider_description_size);
      $slider_description_color = htmlentities($slider_description_color);
      $slider_description_anim = htmlentities($slider_description_anim);
      $slider_description_anim = htmlentities($slider_description_anim);

      $slider_position = htmlentities($slider_position);


      if($_FILES["file"]["name"] !="")
      { 
        $filename = time().str_replace(' ', '_',$_FILES['file']['name']);
        $tmp_name = $_FILES["file"]["tmp_name"];    
        $imageFileType = strtolower(pathinfo($filename,PATHINFO_EXTENSION));
        $extensions_arr = array("jpg","jpeg","gif","png","ico");
        $size = $_FILES['file']['size'];
        $location = "../images/slider/".$filename;
        if( in_array($imageFileType,$extensions_arr) )
        {
            $move_file = move_uploaded_file($tmp_name, $location);
            $query_upload="update `slider` set `slider_title`='$slider_title',`slider_title_size`='$slider_title_size',`slider_title_color`='$slider_title_color',`slider_title_anim`='$slider_title_anim',`slider_description`='$slider_description',`slider_description_size`='$slider_description_size',`slider_description_color`='$slider_description_color',`slider_description_anim`='$slider_description_anim',`slider_image`='$filename',`slider_position`='$slider_position' where `slider_id`='$id'";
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
                  redirect(ADMIN_PATH."Slider");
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
                  redirect(ADMIN_PATH."Slider");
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
            redirect(ADMIN_PATH."Slider");
        }
      }
      else
      {
         $query_upload="update `slider` set `slider_title`='$slider_title',`slider_title_size`='$slider_title_size',`slider_title_color`='$slider_title_color',`slider_title_anim`='$slider_title_anim',`slider_description`='$slider_description',`slider_description_size`='$slider_description_size',`slider_description_color`='$slider_description_color',`slider_description_anim`='$slider_description_anim',`slider_position`='$slider_position' where `slider_id`='$id'";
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
                  redirect(ADMIN_PATH."Slider");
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
                  redirect(ADMIN_PATH."Slider");
              }
      }
      
    }
  ?>