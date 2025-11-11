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
               <h5 class="card-title">Users Query</h5>
               <div class="table-responsive">
                  <table id="zero_config" class="table table-striped table-bordered">
                     <thead>
                        <tr>
                           <th>Sr No.</th>
                                 <th>Name</th>
                                 <th>Email</th>
                                 <th>Mobile</th>
                                 <th>Subject</th>
                                 <th>Message</th>
                                 <th>Action</th>
                        </tr>
                     </thead>
                    <tbody>
                              <?php
                                 $i=1;
                                  mysqli_query($db,"update `contact_us` set `status`='1'");
                                   $res=user_msg();
                                   while($row=mysqli_fetch_array($res))
                                   {
                                     extract($row);
                                   
                                 ?>
                              <tr>
                                 <td><?php echo $i++;?></td>
                                
                                 <td><?php echo $name = $fname.' '. $lname;?></td>
                                 <td><?php echo $email;?></td>
                                 <td><?php echo $mobile;?></td>
                                 <td><?php echo $subject;?></td>
                                 <td><?php echo $message;?></td>
                            
                                
                                 <td>
                                    
                                  
                                 <button data-toggle="modal" data-target="#delete<?php echo $contact_us_id?>" class="btn btn-danger btn-sm"><i class=" fas fa-trash-alt"></i>&nbsp;&nbsp;Delete</button>
                                 </td>
                                 
                                      <div class="modal fade" id="delete<?php echo $contact_us_id;?>" tabindex="-1" role="dialog" aria-labelledby="delete<?php echo $contact_us_id;?>" aria-hidden="true">
                           <div class="modal-dialog ">
                              <div class="modal-content">
                                 <div class="modal-header">
                                    <h4 class="modal-title" id="myModalLabel">Delete record</h4>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                    </button>
                                 </div>
                                 <form method='get' action='<?php echo FORM_PATH;?>delete.php' enctype="multipart/form-data">
                                    <input type="hidden" name="contact_us_id" value="<?php echo $contact_us_id;;?>">
                                    <div class="modal-body">
                                       <div class="form-group row">
                                         <center> <h3>Are you sure you want to delete this record?</h3></center>
                                       </div>
                                    </div>
                                    <div class="modal-footer">
                                       <button type="button" class="btn btn btn-outline-warning" data-dismiss="modal">Close</button>
                                       <input name="contact_us" value="Delete" type="submit" class="btn btn-danger" id="Save">
                                    </div>
                                 </form>
                              </div>
                           </div>
                        </div>
                              </tr>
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