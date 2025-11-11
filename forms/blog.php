<?php
  include "../libs/config.php";
 
  if(isset($_POST['save']))
  {
    $blog_title = get_safe_value($db,$_POST['blog_title']);
    $blog_desc = get_safe_value($db,$_POST['blog_desc']);
    $blog_video = get_safe_value($db,$_POST['blog_video']);
    $blog_tag = $_POST['blog_tag'];
      
    $blog_title = htmlentities($blog_title);
    $blog_desc = htmlentities($blog_desc);
      $blog_tag = implode(',', $blog_tag);
    
       
    
  if($_FILES["banner"]["name"] !="")
  { 
        $filename = str_replace(' ', '_',$_FILES['banner']['name']);
        $filename = str_replace('(', '_',$filename);
        $filename = time().str_replace(')', '_',$filename);
        $tmp_name = $_FILES["banner"]["tmp_name"];    
        $imageFileType = strtolower(pathinfo($filename,PATHINFO_EXTENSION));
        $extensions_arr = array("jpg","jpeg","gif","png","ico");
        $location = SERVER_IMAGE_PATH."blog/".$filename;
        $move_file = move_uploaded_file($tmp_name, $location); 
        if(in_array($imageFileType,$extensions_arr) )
        {
          $photos = array();
          for ($i = 0; $i < count($_FILES['images']['name']); $i++)
          {
              $filename1 = str_replace(' ', '_',$_FILES['images']['name'][$i]);
              $filename1 = str_replace('(', '_',$filename1);
              $filename1 = time().str_replace(')', '_',$filename1);

              $tmp_name1 = $_FILES["images"]["tmp_name"][$i];    
              $imageFileType1 = strtolower(pathinfo($filename1,PATHINFO_EXTENSION));
              $extensions_arr1 = array("jpg","jpeg","gif","png","ico");
              $location1 = SERVER_IMAGE_PATH."blog/".$filename1;
              if( in_array($imageFileType1,$extensions_arr1) )
              {
                $move_file1 = move_uploaded_file($tmp_name1, $location1); 
                $photos[] = $filename1;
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
                  redirect(ADMIN_PATH."Blog");
              }
            }
             $target_path1 = implode(',',$photos);
          $query_upload="insert into  `blog`(`blog_title`,`blog_desc`,`blog_video`,`blog_date`,`blog_banner`,`blog_tag`,`status`,`blog_images`)values('$blog_title','$blog_desc','$blog_video','$current_date','$filename','$blog_tag','1','$target_path1')";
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
                  redirect(ADMIN_PATH."Blog");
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
                  redirect(ADMIN_PATH."Blog");
              }

        }
}

  }
  ?>