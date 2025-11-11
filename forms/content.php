<?php
  include "../libs/config.php";
   
   if(isset($_POST['save']))
  {
      $title = get_safe_value($db,$_POST['title']);
      $sub_title = get_safe_value($db,$_POST['sub_title']);
      $description = get_safe_value($db,$_POST['description']);
      $contact_email = get_safe_value($db,$_POST['contact_email']); 
      $system_contact = get_safe_value($db,$_POST['system_contact']);
      $address = get_safe_value($db,$_POST['address']);
      
  $title = htmlentities($title);
      $sub_title = htmlentities($sub_title);
      $description = htmlentities($description);
      $contact_email = htmlentities($contact_email);
      $system_contact = htmlentities($system_contact);
      $address = htmlentities($address);


  if($_FILES["header_logo"]["name"] !="")
  {
      $tmp_name = $_FILES["header_logo"]["tmp_name"];
      $name = $_FILES["header_logo"]["name"];
      $target_dir = SERVER_IMAGE_PATH."other/".$name;

    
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
       redirect(ADMIN_PATH.'Content');
      }
      
    
    
  }

 

 

  if($_FILES["favicon"]["name"]!="")
  {
    $tmp_name = $_FILES["favicon"]["tmp_name"];
      $name = $_FILES["favicon"]["name"];
      $target_dir = SERVER_IMAGE_PATH."other/".$name;

    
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
       redirect(ADMIN_PATH.'Content');
      }
  }
     
    
    

       $query_upload="update `gernal_setting` set `title`='$title',`sub_title`='$sub_title',`description`='$description' ,`contact_email`='$contact_email',`system_contact`='$system_contact',`address`='$address' where `gernal_setting_id` = 1";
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
              redirect(ADMIN_PATH.'Content');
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
             redirect(ADMIN_PATH.'Content');
            }
    }
    
  ?>