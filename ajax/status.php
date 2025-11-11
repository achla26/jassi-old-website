<?php
 include "../libs/config.php";
   if(isset($_POST['name']))
  {
  	$status1 = $_POST['status1'];
 	  if($status1 == 0)
    {
    	$val = 1;
    	$class='success';
    	$text = 'Activate';
    }
    if($status1 == 1)
    {
    	$val = 0;
    	$class='danger';
    	$text = 'Deactivate';
    }
  	$name = $_POST['name'];
 	$table_id = $name.'_id';
 	$id = $_POST['id'];
    
    $sql="update `$name` set `status` = '$val' where `$table_id`='$id'";
    $sql_run=mysqli_query($db,$sql);
 
  ?>

  <button type="button" id="status1<?php echo $id;?>" onclick="status_change(<?php echo $id;?>,<?php echo $val;?>,<?php echo "'".$name."'"?>);" class="btn btn-<?php echo $class;?>"><?php echo $text;?></button>
  <script type="text/javascript">
function status_change(id,status1,tb_name)
{
$.post("<?php echo SYSTEM_PATH; ?>ajax/status.php",
	{
		name: tb_name,
		id:id,
		status1:status1
	},
	function(data,status)
	{
		$("#status_change"+id).html(data);
	});
}
</script>
<?php }?>