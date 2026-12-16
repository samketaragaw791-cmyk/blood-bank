<?php
session_start();
if(!isset($_SESSION["sess_user"])){
	header("location:index.php");
} else {
include 'connection/config.php';
?>
<?php
include'stockheader.php';
?>
 <td  style="border:0px solid #3366CC;border-radius:5px;">		
<table align="left" width="650px" height="500px" bgcolor="white" style="margin-left:20px;border-radius:25px;">
   <tr>
      <td align="center" >
	  
	  <?php
@$ctrl = $_REQUEST['key'];
//@$ctrl0 = $_REQUEST['key'];
$query="SELECT * FROM bloodrequest where Request_type='{$ctrl}' ";

$result=mysql_query($query);
$count=mysql_num_rows($result);
if(!$result){
die("Result not Found!".mysql_error());
}
if($count>0){
while($row=mysql_fetch_array($result)){
$r0=$row[0];
$r1=$row[1];
$r2=$row[2];
$r3=$row[3];
$r4=$row[4];
$r5=$row[5];
$r6=$row[6];
$r7=$row[7];
$r8=$row[8];
$r11=$row[11];
}
?>
<form id="form1" method="POST" action="stockgiveresponse.php"  onsubmit='return formValidation()'>
   <table bgcolor=white valign="top" style="border:1px solid #336699;width:40%;height:350px;border-radius:15px;box-shadow:1px 8px 8px "
      align="center">
      <tr>
      <tr><td><b>HIC:</b></td><td><input type='text' name='hic' style="width:100%" value="<?php echo "$r0"?>" readonly required></td></tr>
	  <tr><td><b>HIN:</b></td><td><input type='text' name='hin' style="width:100%" value="<?php echo "$r1"?>" readonly required></td></tr>
	  <tr><td><b>Patient name:</b></td><td ><input type='text' name='pn' style="width:100%" value="<?php echo "$r2"?>" readonly required></td></tr>
	  <tr><td><b>Sex:</b></td><td ><input  type='text' name='sex' style="width:100%" value="<?php echo "$r3"?>" readonly required></td></tr>
	  <tr><td><b>Pa_blood_type:</b></td><td><input type='text' name='pbt' style="width:100%" value="<?php echo "$r4"?>" readonly required></tr></td>
	  <tr><td><b>Req_blood_type:</b></td><td><input type='text' name='rbt' style="width:100%" value="<?php echo "$r5"?>" readonly required></tr></td>
	  <tr><td><b>Req_units:</b></td><td ><input  type='text' name='ru' style="width:100%" value="<?php echo "$r6"?>" readonly required></td></tr>
	  <tr><td><b>Request type:</b></td><td><input type='text' name='rt' style="width:100%" value="<?php echo "$r7"?>" readonly required></tr></td>
	  <tr><td><b>Request date:</b></td><td><input type='date' name='rd' value="<?php echo "$r8"?>" readonly required></tr></td>
	  <tr><td><b>Priority:</b></td><td><input type='text' name='prio' style="width:100%" value="<?php echo "$r11"?>" readonly required></tr></td>
	  <tr><td><b>Response:</b></td><td><textarea name = "re" id="re" rows = "3" cols = "10" style= "width: 98%;" required ></textarea>
	  <tr><td><b>Reserve_PN:</b></td><td><textarea name = "rep" id="rep" rows = "3" cols = "10" style= "width: 98%;" ></textarea>
	    </tr></td>
	  <tr><td colspan=2 align='center'><input type='submit' name='update' style='margin-left:40px' value='Give'>
	  <input type='Reset' style='margin-left:5px' value='Reset'></td></tr>
   </table>
</form>
 <?php
}
?>
 
 <?php
  if(isset($_POST['update']))
  {
                $hic=$_POST['hic'];
	            $hin=$_POST['hin'];
				$pn=$_POST['pn'];
				$sex=$_POST['sex'];
				$pbt=$_POST['pbt'];
				$rbt=$_POST['rbt'];
				$ru=$_POST['ru'];
				$rt=$_POST['rt'];
				$rd=$_POST['rd'];
				$prio=$_POST['prio'];
				$re=$_POST['re'];
				$rep=$_POST['rep'];
				 
$update = mysql_query("update bloodrequest set Unread='no',Status='no' WHERE Request_type='$rt' and Patient_name='$pn'");
$update1 = mysql_query("Insert into response values('$hic','$hin','$pn','$sex','$pbt','$rbt','$ru','$rt','$rd','$prio','$re','$rep')");
$query1= mysql_query ("select * from blood where Pack_no='$rep'");
  if($update && $update1){
	  $count1=mysql_num_rows($query1);
	  if( $count1==1){
		  $update = mysql_query("update blood set Blood_status='reserved' WHERE  Pack_no='$rep' and Blood_status='Available' ");
  echo"<script> alert('You give response successfully!');</script>";
   echo "<script>window.location='giveresponse.php';</script>";
  }}
   else{
	   echo"Response is not given to the seeker!";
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