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
$query="SELECT * FROM collectblood where DID='{$ctrl}'";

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
<form id="form1" method="POST" action="nurseupdateregisteredblood.php"  onsubmit='return formValidation()'>
   <table bgcolor=white valign="top" style="border:1px solid #336699;width:40%;height:350px;border-radius:15px;box-shadow:1px 8px 8px "
      align="center">
      <tr>
      <tr><td><b>Donor ID:</b></td><td><input type='text' name='di' readonly value="<?php echo "$r0"?>" required style="width:95%" ></td></tr>
	  <tr><td><b>Blood type:</b></td><td><input type='text' name='bt' value="<?php echo "$r1"?>" required style="width:95%"></td></tr>
	  <tr><td><b>Small unit:</b></td><td ><input type='text' name='su' value="<?php echo "$r2"?>" required style="width:95%"></td></tr>
	  <tr><td><b>Collected by:</b></td><td ><input  type='text' name='cb'  value="<?php echo "$r3"?>" required style="width:95%"></td></tr>
	  <tr><td><b>Collected date:</b></td><td><input type='date' name='cd' value="<?php echo "$r4"?>" required style="width:95%"></tr></td>
	   
	  <tr><td colspan=2 align='center'><input type='submit' style="margin-left:10%" name='update' value='Update' >
	  <input type='Reset' style="margin-left:10%" value='Reset'></td></tr>
   </table>
</form>
 <?php
}
?>
 
 <?php
  if(isset($_POST['update']))
  {
                 $di=$_POST['di'];
	            $bt=$_POST['bt'];
				$su=$_POST['su'];
				$cb=$_POST['cb'];
				$cd=$_POST['cd'];
 
				 
$update = mysql_query("update collectblood set DID='$di',Blood_type='$bt',
Small_unit='$su', Collected_by='$cb' , Coll_date='$cd' WHERE DID='{$di}'");
  if($update){
  echo"<script> alert('Collected blood updated successfully!');</script>";
   echo "<script>window.location='viewregisteredblood.php';</script>";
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