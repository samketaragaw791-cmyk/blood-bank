<?php
session_start();
if(!isset($_SESSION["sess_user"])){
	header("location:index.php");
} else {
include 'connection/config.php';
?>
<?php
include'nurseheader.php';
?>
   <td  style="border:0px solid #3366CC;border-radius:5px;">		
<table align="left" width="650px" height="400px" bgcolor="white" style="margin-left:20px;border-radius:25px;">
   <tr>
      <td align="center" >
	  <div class="mid-right" style=" width:650px; height:550px; border-bottom: 1px solid #483C32;		
	margin-left:0%;
		border:solid 4px #dldbeg;
		overflow:scroll;
		overflow-x:scroll; ">	
    <?php
@$ctrl = $_REQUEST['key'];
$query="SELECT * FROM donation_request where Req_no='{$ctrl}'";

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
$r6=$row[6];
$r7=$row[7];
$r8=$row[8];

}
?>
<form id="form1" method="POST" action="giveappointment.php"  onsubmit='return formValidation()'>
   <table bgcolor=white valign="top" style="border:1px solid #336699;width:40%;height:350px;border-radius:15px;box-shadow:1px 8px 8px "
      align="center">
      <tr>
	  <br><br>
      <tr><td><b>Request number:</b></td><td><input type='text' name='rn' style="width:95%" value="<?php echo "$r0"?>" readonly required></td></tr>
	  <tr><td><b>Donor ID:</b></td><td><input type='text' name='di' style="width:95%" value="<?php echo "$r1"?>" readonly required></td></tr>
	  <tr><td><b>Region:</b></td><td ><input type='text' name='reg' style="width:95%" value="<?php echo "$r2"?>" readonly required></td></tr>
	  <tr><td><b>Zone:</b></td><td ><input  type='text' name='zo'  style="width:95%" value="<?php echo "$r3"?>" readonly required></td></tr>
	  <tr><td><b>Wereda:</b></td><td><input type='text' name='wer' style="width:95%" value="<?php echo "$r4"?>" readonly required></tr></td>
	  <tr><td><b>Kebele:</b></td><td><input type='text' name='ke' style="width:95%" value="<?php echo "$r5"?>" readonly required></tr></td>
      <tr><td><b>Request date:</b></td><td><input type='text' name='rd' style="width:95%" value="<?php echo "$r6"?>" readonly required></tr></td>
	  <tr><td><b>App_camp:</b></td><td><input type='text' name='ac' style="width:95%" required></tr></td>
	  <tr><td><b>App_time:</b></td><td><input type='time' name='at' style="width:92%" required></tr></td>
	  <tr><td><b>App_date:</b></td><td><input type='date' name='ad' style="width:92%" required></tr></td>
	  <tr><td><b>App_by:</b></td><td><input type='text' name='ab' style="width:95%" value="<?php echo $_SESSION["sess_user"]?>" readonly required></tr></td>
	  <tr><td colspan=2 align='center'><input style="margin-left:10%" type='submit' name='update' value='Appoint'>
	  <input style="margin-left:10%" type='Reset' value='Reset'></td></tr>
   </table>
</form>
 <?php
}
?>
 
 <?php
  if(isset($_POST['update']))
  {
  $today= date("Y-m-d");
                $rn=$_POST['rn'];
	            $di=$_POST['di'];
				$re=$_POST['reg'];
				$zo=$_POST['zo'];
				$we=$_POST['wer'];
				$ke=$_POST['ke'];
				$rd=$_POST['rd'];
	            //$pn=$_POST['pn'];
				//$em=$_POST['email'];
				$ac=$_POST['ac'];
				$at=$_POST['at'];
				$ad=$_POST['ad'];
				$ab=$_POST['ab'];
				if($today<=$ad){
				$update1 = mysql_query("select * from appointment where Req_no=$rn && DID=$di");
				$count1=mysql_num_rows($update1);
if($count1==0){
$update = mysql_query("insert into appointment values('$rn','$di','$ac','$at','$ad','$ab')");
  if($update){
  echo"<script> alert('The donor who sent request is appointed successfully!');</script>";
   echo "<script>window.location='viewdonationrequest.php';</script>";
   }
   else{
	   echo"It is not appointed!";
	   echo "<script>window.location='viewdonationrequest.php';</script>";
	   }
				}
	else{
	  echo"<script> alert('This donor is appointed before!');</script>"; 
	  echo "<script>window.location='viewdonationrequest.php';</script>";
  }			
				}
  else{
	  echo"<script> alert('The appointed date must be greater than or equal to today date!, please a valid appointment date.');</script>"; 
	  echo "<script>window.location='viewdonationrequest.php';</script>";
  }
  }
  ?>
</div>
</td>
</tr>
</table>							
<?php
include 'footer.php';
?>
<?php
}
?>