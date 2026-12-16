 <?php
session_start();
if(!isset($_SESSION["sess_user"])){
	header("location:index.php");
} else {
include 'connection/config.php';
?>
<?php
include 'administratorpageheader.php';
?>	
<table align="left" width="650px" height="570px" bgcolor="white" style="margin-left:20px;border-radius:25px;">
   <tr>
      <td align="center" >
 <center><h3><font color="blue">Update Status</font></h3></center>

<?php
include 'connection/config.php';
@$ctrl = $_REQUEST['key'];
$query="SELECT * FROM account where EmailAddress='{$ctrl}'";

$result=mysql_query($query);
$count=mysql_num_rows($result);
if(!$result){
die("Result not Found!".mysql_error());
}
if($count==1){
while($row=mysql_fetch_array($result)){
   $r0=$row[0];
   $r1=$row[1];
   $r2=$row[2];
   $r3=$row[3];
   $r4=$row[4];
    
}
?>
<form id="form1" method="POST" action="activate.php"  onsubmit='return formValidation()'>
   <table bgcolor=white valign="top" style="border:1px solid #336699;width:40%;height:350px;border-radius:15px;box-shadow:1px 8px 8px "
      align="center">
      <tr>
	  <tr><td><b>User name:</b></td><td><input type='text' name='username' readonly value="<?php echo "$r0"?>" required></td></tr>
	  <tr><td><b>Password:</b></td><td><input type='text' name='password' readonly value="<?php echo "$r1"?>" required></td></tr>
	  <tr><td><b>Email:</b></td><td><input type='text'name='email' readonly value="<?php echo "$r2"?>" required></td></tr>
	  <tr><td><b>Account type:</b></td><td><input type='text'name='at' readonly value="<?php echo "$r3"?>" required></td></tr>
	  <tr><td><b>Status:</b></td><td><input type='text'name='st' readonly value="<?php echo "$r4"?>" required></td></tr>
      <tr><td><b>Change Status:</b></td><td><select name='isActive' width="100"  required>
	     <option>Active</option>
		 <option>Deactive</option>
	  </select></td></tr>
	  <tr><td colspan=2 align='center'><input type='submit' name='update' style="margin-left:10%" value='Update' >
	  <input type='Reset' value='Reset' style="margin-left:10%"></td></tr>
   </table>
</form>
 <?php
}
?>
 
 <?php
  if(isset($_POST['update']))
  {
                 $id=$_POST['email'];
	            //$departure=$_POST['departure'];
				//$destination=$_POST['destination'];
				$isActive=$_POST['isActive'];		
				
$update = mysql_query("update account set action='$isActive' WHERE EmailAddress='{$id}'");
  if($update){
  echo"<script> alert('Status updated successfully!');</script>";
   echo "<script>window.location='viewAccount.php';</script>";
   }
   else{
	   echo"status is not Updated!";
	   }
  }
  ?>
</td>
</tr>
</table>							
<?php
include 'footer.php';
?>
<?php
}
?>