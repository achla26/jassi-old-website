<?php
  include "../libs/config.php";
   
   if(isset($_POST['save']))
  {
      $category = get_safe_value($db,$_POST['category']); 
      $category = htmlentities($category);
    
      if($_FILES["images"]["name"] !="")
      { 

        $photos = array();
    for ($i = 0; $i < count($_FILES['images']['name']); $i++)
    {
        $filename = str_replace(' ', '_',$_FILES['images']['name'][$i]);
        $filename = str_replace('(', '_',$filename);
        $filename = time().str_replace(')', '_',$filename);

        $tmp_name = $_FILES["images"]["tmp_name"][$i];    
        $imageFileType = strtolower(pathinfo($filename,PATHINFO_EXTENSION));
        $extensions_arr = array("jpg","jpeg","gif","png","ico");
        $size = $_FILES['images']['size'][$i];
        $location = SERVER_IMAGE_PATH."gallery/".$filename;
        if( in_array($imageFileType,$extensions_arr) )
        {
          $move_file = move_uploaded_file($tmp_name, $location); 
          //$photos[] = $filename;
           
              $query_upload="insert into  `gallery`(`category`,`gallery_image`)values('$category','$filename')";
          mysqli_query($db,$query_upload) or die ('MySQL connect failed. '.$query_upload . mysqli_error());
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
            redirect(ADMIN_PATH."Gallery");
        }
}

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
                redirect(ADMIN_PATH."Gallery");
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
                  redirect(ADMIN_PATH."Gallery");
              }


       
        
      
            }
    }
  ?>