<?php
  include "../libs/config.php";
     
 if(isset($_GET['category']))
 {
    $id =$_GET['category_id'];
    $sel = "select * from `category` where `category_id`= '$id'";
    $run = mysqli_query($db, $sel);
    while($row = mysqli_fetch_array($run))
    {
      extract($row);
    }
    $sql = "delete from `category` where `category_id`= '$id'";
    $res = mysqli_query($db,$sql);
    if($sql)
    {
      if($category_image != '')
        {
         unlink(SERVER_IMAGE_PATH.'category/'.$category_image);
        }
      redirect(ADMIN_PATH."Category");
    }
 }
 
  if(isset($_GET['gallery']))
 {
    $id =$_GET['gallery_id'];
    $sel = "select * from `gallery` where `gallery_id`= '$id'";
    $run = mysqli_query($db, $sel);
    while($row = mysqli_fetch_array($run))
    {
      extract($row);
    }
    $sql = "delete from `gallery` where `gallery_id`= '$id'";
    $res = mysqli_query($db,$sql);
    if($sql)
    {
      if($gallery_image != '')
        {
         unlink(SERVER_IMAGE_PATH.'gallery/'.$gallery_image);
        }
      redirect(ADMIN_PATH."Gallery");
    }
 }
  if(isset($_GET['contact_us']))
 {
    $id =$_GET['contact_us_id'];
    
    $sql = "delete from `contact_us` where `contact_us_id`= '$id'";
    $res = mysqli_query($db,$sql);
    if($sql)
    {
     
      redirect(ADMIN_PATH."Contact");
    }
 }

  if(isset($_GET['service']))
 {
    $id =$_GET['service_id'];
    $sel = "select * from `services` where `service_id`= '$id'";
    $run = mysqli_query($db, $sel);
    while($row = mysqli_fetch_array($run))
    {
      extract($row);
    }
    
    $sql = "delete from `services` where `service_id`= '$id'";
    $res = mysqli_query($db,$sql);
    if($sql)
    {
     if($service_image != '')
        {
         unlink(SERVER_IMAGE_PATH.'Slider/'.$service_image);
        }
      redirect(ADMIN_PATH."Permotions");
    }
 }

 if(isset($_GET['slider']))
 {
    $id =$_GET['slider_id'];
    $sel = "select * from `slider` where `slider_id`= '$id'";
    $run = mysqli_query($db, $sel);
    while($row = mysqli_fetch_array($run))
    {
      extract($row);
    }
    $sql = "delete from `slider` where `slider_id`= '$id'";
    $res = mysqli_query($db,$sql);
    if($sql)
    {
      if($slider_image != '')
        {
         unlink(SERVER_IMAGE_PATH.'slider/'.$slider_image);
        }
      redirect(ADMIN_PATH."Slider");
    }
 }
 if(isset($_GET['blog_tag']))
 {
    $id =$_GET['blog_tag_id'];
    $sel = "select * from `blog_tag` where `blog_tag_id`= '$id'";
    $run = mysqli_query($db, $sel);
    while($row = mysqli_fetch_array($run))
    {
      extract($row);
    }
    $sql = "delete from `blog_tag` where `blog_tag_id`= '$id'";
    $res = mysqli_query($db,$sql);
    if($sql)
    {
      if($blog_tag_image != '')
        {
         unlink(SERVER_IMAGE_PATH.'blog/'.$blog_tag_image);
        }
      redirect(ADMIN_PATH."BlogTags");
    }
 }
 if(isset($_GET['blog']))
 {
    $id =$_GET['blog_id'];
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
        $blog_images = explode(',', $blog_images);
        for($i=0;$i<count($blog_images);$i++)
        {
          unlink(SERVER_IMAGE_PATH.'blog/'.$blog_images[$i]);
        }
    $sql = "delete from `blog` where `blog_id`= '$id'";
    $res = mysqli_query($db,$sql);
    if($sql)
    {

      redirect(ADMIN_PATH."Blog");
    }
 }
?>