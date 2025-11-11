<?php
  include "../libs/config.php";
 
  if(isset($_POST['save']))
  {
    $id = get_safe_value($db,$_POST['id']);
    $blog_title = get_safe_value($db,$_POST['blog_title']);
    $blog_desc = get_safe_value($db,$_POST['blog_desc']);
    $blog_video = $_POST['blog_video'];
    $blog_tag = $_POST['blog_tag'];
      
    $blog_title = htmlentities($blog_title);
    $blog_desc = htmlentities($blog_desc);
    $blog_tag = implode(',', $blog_tag);
    

 if($_FILES["banner"]["name"] !="")
  { 
      $sel = "select * from `blog` where `blog_id`= '$id'";
      $run = mysqli_query($db, $sel);
      while($row = mysqli_fetch_array($run))
      {
        extract($row);
      }
        if($blog_banner != '')
        {
         unlink(SERVER_IMAGE_PATH.'blog/'.$blog_banner);
        }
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
           $query_upload="update  `blog` set `blog_banner`='$filename' where `blog_id`='$id'";
             mysqli_query($db,$query_upload);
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

  elseif($_FILES["images"]["name"] !="")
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
            }
           $sel = "select `blog_images` from `blog` where `blog_id`= '$id'";
                    $run = mysqli_query($db, $sel);
                    while($row = mysqli_fetch_array($run))
                    {
                      extract($row);
                      $b_img = $blog_images;
                    }
                     $target_path1 = implode(',',$photos);
                     if($b_img != '')
                     {
                      $tt=  $b_img.','.$target_path1;
                     }
                     else
                     {
                      $tt = $target_path1;
                     }
                  if($target_path1)
                  {
                    $query_upload="update  `blog` set `blog_images`='$tt' where `blog_id`='$id'";
                  mysqli_query($db,$query_upload);
                  }
                  
          
     }

     $query_upload="update  `blog` set `blog_title`='$blog_title',`blog_desc`='$blog_desc',`blog_video`='$blog_video',`blog_date`='$current_date',`blog_tag`='$blog_tag' where `blog_id`='$id'";
                mysqli_query($db,$query_upload);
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
  ?>