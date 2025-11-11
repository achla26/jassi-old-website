<?php
  include "../libs/config.php";
   
  if($_FILES["header_logo"]["name"] !="")
  {
    $tmp_name = $_FILES["header_logo"]["tmp_name"];
      $name = $_FILES["header_logo"]["name"];
      $target_dir = SERVER_IMAGE_PATH."logo/".$name;

    
      $target_file = $target_dir . basename($_FILES["header_logo"]["name"]);
      $imageFileType = strtolower(pathinfo($target_file,PATHINFO_EXTENSION));

      $extensions_arr = array("jpg","jpeg","gif","png","ico");
      
      $size = $_FILES['header_logo']['size'];

      if(in_array($imageFileType,$extensions_arr)   )
      {
          $move_file = (move_uploaded_file($tmp_name, $target_dir) );
          if($move_file)
          {
            $sql = mysqli_query($db,"UPDATE `gernal_setting` SET `header_logo` = '$name' WHERE `gernal_setting_id` = 1");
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
              
                redirect(ADMIN_PATH.'Logo');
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
             redirect(ADMIN_PATH.'Logo');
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
        redirect(ADMIN_PATH.'Logo');
      }
      
    
    
  }

    if($_FILES["footer_logo"]["name"]!="")
  {
    $tmp_name = $_FILES["footer_logo"]["tmp_name"];
      $name = $_FILES["footer_logo"]["name"];
      $target_dir = SERVER_IMAGE_PATH."logo/".$name;

    
      $target_file = $target_dir . basename($_FILES["footer_logo"]["name"]);
      $imageFileType = strtolower(pathinfo($target_file,PATHINFO_EXTENSION));

      $extensions_arr = array("jpg","jpeg","gif","png","ico");
      
      $size = $_FILES['footer_logo']['size'];

      if(in_array($imageFileType,$extensions_arr)   )
      {
          $move_file = (move_uploaded_file($tmp_name, $target_dir) );
          if($move_file)
          {
            $sql = mysqli_query($db,"UPDATE `gernal_setting` SET  `footer_logo` = '$name' WHERE `gernal_setting_id` = 1");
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
              
                redirect(ADMIN_PATH.'Logo');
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
             redirect(ADMIN_PATH.'Logo');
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
        redirect(ADMIN_PATH.'Logo');
      }
      
    
    
  }

  if($_FILES["invoice_logo"]["name"]!="")
  {
    $tmp_name = $_FILES["invoice_logo"]["tmp_name"];
      $name = $_FILES["invoice_logo"]["name"];
      $target_dir = SERVER_IMAGE_PATH."logo/".$name;

    
      $target_file = $target_dir . basename($_FILES["invoice_logo"]["name"]);
      $imageFileType = strtolower(pathinfo($target_file,PATHINFO_EXTENSION));

      $extensions_arr = array("jpg","jpeg","gif","png","ico");
      
      $size = $_FILES['invoice_logo']['size'];

      if(in_array($imageFileType,$extensions_arr)   )
      {
          $move_file = (move_uploaded_file($tmp_name, $target_dir) );
          if($move_file)
          {
            $sql = mysqli_query($db,"UPDATE `gernal_setting` SET `invoice_logo` = '$name' WHERE `gernal_setting_id` = 1");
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
              
                redirect(ADMIN_PATH.'Logo');
            }
            else
            {
              $_SESSION['msg'] ="<div class='alert alert-danger' role='alert'>
                 <button type='button' class='close' data-dismiss='alert' aria-label='Close'><span aria-hidden='true'>&times;</span></button>
                 <strong>Alert! </strong>Something went wrong.
               </div>
               <script>
                   window.setTimeout(function() {
                   $('.alert').fadeTo(500, 0).slideUp(500, function(){
                       $(this).remove();
                   });
               }, 4000);
               </script>";     
             redirect(ADMIN_PATH.'Logo');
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
        redirect(ADMIN_PATH.'Logo');
      }
      
    
    
  }

  if($_FILES["favicon"]["name"]!="")
  {
    $tmp_name = $_FILES["favicon"]["tmp_name"];
      $name = $_FILES["favicon"]["name"];
      $target_dir = SERVER_IMAGE_PATH."logo/".$name;

    
      $target_file = $target_dir . basename($_FILES["favicon"]["name"]);
      $imageFileType = strtolower(pathinfo($target_file,PATHINFO_EXTENSION));

      $extensions_arr = array("jpg","jpeg","gif","png","ico");
      
      $size = $_FILES['favicon']['size'];

      if(in_array($imageFileType,$extensions_arr)   )
      {
          $move_file = (move_uploaded_file($tmp_name, $target_dir) );
          if($move_file)
          {
            $sql = mysqli_query($db,"UPDATE `gernal_setting` SET `favicon` = '$name' WHERE `gernal_setting_id` = 1");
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
              
                redirect(ADMIN_PATH.'Logo');
            }
            else
            {
              $_SESSION['msg'] ="<div class='alert alert-danger' role='alert'>
                 <button type='button' class='close' data-dismiss='alert' aria-label='Close'><span aria-hidden='true'>&times;</span></button>
                 <strong>Alert! </strong>Something went wrong.
               </div>
               <script>
                   window.setTimeout(function() {
                   $('.alert').fadeTo(500, 0).slideUp(500, function(){
                       $(this).remove();
                   });
               }, 4000);
               </script>";     
             redirect(ADMIN_PATH.'Logo');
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
        redirect(ADMIN_PATH.'Logo');
      }
      
    
    
  }



   if($_FILES["big_banner"]["name"] !="")
  {
        $tmp_name = $_FILES["big_banner"]["tmp_name"];
      $name = $_FILES["big_banner"]["name"];
      $target_dir = SERVER_IMAGE_PATH."logo/".$name;

    
      $target_file = $target_dir . basename($_FILES["big_banner"]["name"]);
      $imageFileType = strtolower(pathinfo($target_file,PATHINFO_EXTENSION));

      $extensions_arr = array("jpg","jpeg","gif","png","ico");
      
      $size = $_FILES['big_banner']['size'];

      if(in_array($imageFileType,$extensions_arr)   )
      {
          $move_file = (move_uploaded_file($tmp_name, $target_dir) );
          if($move_file)
          {
            $sql = mysqli_query($db,"UPDATE `gernal_setting` SET `big_banner` = '$name' WHERE `gernal_setting_id` = 1");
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
              
                redirect(ADMIN_PATH.'Logo');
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
             redirect(ADMIN_PATH.'Logo');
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
        redirect(ADMIN_PATH.'Logo');
      }
      
    
    
  }
  ?>