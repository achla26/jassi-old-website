<?php
   include "includes/header.php";
   ?>
<div id="main-wrapper">
   <?php
      include "includes/header_bottom.php";
      ?>
   <?php
      include "includes/sidebar.php";
      ?>
   <div class="page-wrapper">
      <?php           
         include "includes/breadcrumb.php";
         ?>
      <div class="container-fluid">
        <div class="text-right">
            <a href="<?php echo ADMIN_PATH;?>AddBlog" class="btn btn-lg btn-success">Add</a><br><br>
         </div>
         <div style="width: 300px; ">
          <?php 
                  if(isset($_SESSION['msg']))
                  {
                    echo $_SESSION['msg'];
                    unset($_SESSION['msg']);
                  }
                  ?></div>
         <div class="card">
            <div class="card-body">
               <h5 class="card-title">Blog</h5>
               <div class="table-responsive">
                  <table id="zero_config" class="table table-striped table-bordered">
                     <thead>
                        <tr>
                           <th>Sr No.</th>
                           <th>Banner</th>
                           <th>Title</th>
                           <th>Status</th>
                           <th>Action</th>
                        </tr>
                     </thead>
                     <tbody> 
                        <?php
                           $blog = blog();
                           $count =1;
                           while($blog_row = mysqli_fetch_array($blog))
                           {
                            extract($blog_row);
                            $image = IMAGE_PATH.'blog/'.$blog_banner;
                        ?>
                        <tr>
                           <td><?php echo $count++;?></td>
                           <td><img src="<?php echo $image;?>" class="img-thumbnail" style="width: 100px; height: 80px;"></td>
                           <td><?php echo $blog_title;?></td>
                         
                           <td>
                              <?php
                                 if($status ==1)
                                 {
                                     $class='success';
                                     $text = 'Activate';
                                 }
                                 else
                                 {
                                   $class='danger';
                                   $text = 'Deactivate';
                                 }
                                 ?>
                              <div id="status_change<?php echo $blog_id;?>">
                                 <button type="button" id="status1" onclick="status_change(<?php echo $blog_id;?>,<?php echo $status;?>,'blog');" class="btn btn-<?php echo $class;?>"><?php echo $text;?></button> 
                              </div>
                           </td>
                           <td>
                              <div class="row">                                      
                                 <a href="<?php echo ADMIN_PATH;?>UpdateBlog/<?php echo $blog_id;?>"  class="btn btn-primary btn-sm"><i class=" fas fa-edit"></i></a>&nbsp;&nbsp;
                                 <button data-toggle="modal" data-target="#delete<?php echo $blog_id?>" class="btn btn-danger btn-sm"><i class=" fas fa-trash-alt"></i></button>
                              </div>
                           </td>
                        </tr>
                       
                
                        <div class="modal fade" id="delete<?php echo $blog_id?>" tabindex="-1" role="dialog" aria-labelledby="delete<?php echo $blog_id?>" aria-hidden="true">
                           <div class="modal-dialog ">
                              <div class="modal-content">
                                 <div class="modal-header">
                                    <h4 class="modal-title" id="myModalLabel">Delete record</h4>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                    </button>
                                 </div>
                                 <form method='get' action='<?php echo FORM_PATH;?>delete.php' enctype="multipart/form-data">
                                    <input type="hidden" name="blog_id" value="<?php echo $blog_id;?>">
                                    <div class="modal-body">
                                       <div class="form-group row">
                                         <center> <h3>Are you sure you want to delete this record?</h3></center>
                                       </div>
                                    </div>
                                    <div class="modal-footer">
                                       <button type="button" class="btn btn btn-outline-warning" data-dismiss="modal">Close</button>
                                       <input name="blog" value="Delete" type="submit" class="btn btn-danger" id="Save">
                                    </div>
                                 </form>
                              </div>
                           </div>
                        </div>
                        <?php }?>
                     </tbody>
                  </table>
               </div>
               
            </div>
         </div>
      </div>
    
      <?php
         include "includes/footer_area.php";
         ?>
   </div>
</div>
<?php
   include "includes/footer.php";
   ?>