<?php
session_start();
if(!isset($_SESSION["sess_user"])){
	header("location:index.php");
} else {
include 'connection/config.php';
?>
<?php 
include 'nurseheader.php';
?>
   <td  style="border:0px solid #3366CC;border-radius:5px;">		
<table align="left" width="650px" height="400px" bgcolor="white" style="margin-left:20px;border-radius:25px;">
   <tr>
      <td align="center" >
     
<?php
@$ctrl = $_REQUEST['key'];
$query="SELECT * FROM realdonor where Don_no='{$ctrl}'";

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
$r5=$row[5];
 

}
?>
<form id="form1" method="POST" action="nurseupdatedonor.php"  onsubmit='return formValidation()'>
   <table bgcolor=white valign="top" style="border:1px solid #336699;width:40%;height:350px;border-radius:15px;box-shadow:1px 8px 8px "
      align="center">
      <tr>
      <tr><td><b>Donor number:</b></td><td><input type='text' name='dn' readonly style="width:95%" value="<?php echo "$r0"?>" required></td></tr>
	  <tr><td><b>Donor ID:</b></td><td><input type='text' name='di' style="width:95%" value="<?php echo "$r1"?>" required></td></tr>
	  <tr><td><b>Donation camp:</b></td><td ><input type='text' name='dc' style="width:95%" value="<?php echo "$r2"?>" required></td></tr>
	  <tr><td><b>Donation time:</b></td><td ><input  type='time' name='dt'  style="width:95%"  value="<?php echo "$r3"?>" required></td></tr>
	  <tr><td><b>Donation date:</b></td><td><input type='date' name='dd' style="width:95%" value="<?php echo "$r4"?>" required></tr></td>
	  <tr><td><b>Donation ex_date:</b></td><td><input type='date' name='ded' style="width:95%" value="<?php echo "$r5"?>" required></tr></td>
	   
	  <tr><td colspan=2 align='center'><input style="margin-left:10% " type='submit' name='update' value='Update'  >
	  <input style="margin-left:10% " type='Reset' value='Reset'></td></tr>
   </table>
</form>
 <?php
}
?>
 
 <?php
  if(isset($_POST['update']))
  {
                 $dn=$_POST['dn'];
	            $di=$_POST['di'];
				$dc=$_POST['dc'];
				$dt=$_POST['dt'];
				$dd=$_POST['dd'];
				$ded=$_POST['ded'];
				 
$update = mysql_query("update realdonor set DID='$di',Don_camp='$dc',
Don_time='$dt', Don_date='$dd' , Don_ex_date='$ded' WHERE Don_no='{$dn}'");
  if($update){
  echo"<script> alert('Registerd donor updated successfully!');</script>";
   echo "<script>window.location='updateregistereddonor.php';</script>";
   }
   else{
	   echo"Data is not Updated!";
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