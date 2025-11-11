<?php
  include "../libs/config.php";
   
   if(isset($_POST['update']))
  {
      $about_name = get_safe_value($db,$_POST['about_name']);
      $about_detail = get_safe_value($db,$_POST['about_detail']);

  if($_FILES["file"]["name"] !="")
  {
      $tmp_name = $_FILES["file"]["tmp_name"];
      $name = $_FILES["file"]["name"];
      $target_dir = SERVER_IMAGE_PATH."other/".$name;

    
      $target_file = $target_dir . basename($_FILES["file"]["name"]);
      $imageFileType = strtolower(pathinfo($target_file,PATHINFO_EXTENSION));

      $extensions_arr = array("jpg","jpeg","gif","png","ico");
      
      $size = $_FILES['file']['size'];

      if(in_array($imageFileType,$extensions_arr)   )
      {
          $move_file = (move_uploaded_file($tmp_name, $target_dir) );
          if($move_file)
          {
            $query_upload = mysqli_query($db,"UPDATE `gernal_setting` SET `about_image` = '$name' , `about_name`='$about_name',`about_detail`='$about_detail' WHERE `gernal_setting_id` = 1");
          

        $run = mysqli_query($db,$query_upload);
            if($sql)
            {
              $_SESSION['msg'] = "<div class='alert alert-success' role='alert'>
                 <button type='button' class='close' data-dismiss='alert' aria-label='Close'><span aria-hidden='true'>&times;</span></button>
                 <strong>Success!</strong>Data update successfully!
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
                 <strong>Alert!</strong>Something went wrong.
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
       else
      {
        $_SESSION['msg'] ="<div class='alert alert-danger' role='alert'>
                 <button type='button' class='close' data-dismiss='alert' aria-label='Close'><span aria-hidden='true'>&times;</span></button>
                 <strong>Alert</strong> Format is not valid.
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
    $query_upload = mysqli_query($db,"UPDATE `gernal_setting` SET  `about_name`='$about_name',`about_detail`='$about_detail' WHERE `gernal_setting_id` = 1");
          

        $run = mysqli_query($db,$query_upload);
            if($sql)
            {
              $_SESSION['msg'] = "<div class='alert alert-success' role='alert'>
                 <button type='button' class='close' data-dismiss='alert' aria-label='Close'><span aria-hidden='true'>&times;</span></button>
                 <strong>Success!</strong>Data update successfully!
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
                 <strong>Alert!</strong>Something went wrong.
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