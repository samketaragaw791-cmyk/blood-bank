<?php
session_start();
if(!isset($_SESSION["sess_user"])){
	header("location:index.php");
} else {
include 'connection/config.php';
?>
<?php
 include 'labtechheader.php';
 $date1=date("Y-m-d");
$sql2="select * from blood ";
$up=mysql_query($sql2);
if(mysql_num_rows($up)>=1)
{
while($row=mysql_fetch_array($up))
{
$pack=$row['Pack_no'];
$exdate=$row['Expire_date'];
 if(strtotime($date1)>=strtotime($exdate))
 {
echo "<script>alert('The pack number {$pack} blood is expired since from {$exdate}, please reject this expired blood.')</script>"; 
 }
  else{
  $diff=abs(strtotime($exdate)-strtotime($date1));
$years=floor($diff / (365*60*60*24));
$months=floor(($diff - $years*365*60*60*24) / (30*60*60*24));
$days=floor(($diff-$years*365*60*60*24-$months*30*60*60*24)/(60*60*24));
if($days<=5 and $months==0 and $years==0){
                echo "<script>alert('pack number {$pack} have left {$days} days to expire. ')</script>";
}
              }
}	
} 
 ?>
 
   <td  style="border:0px solid #3366CC;border-radius:5px;">		
<table align="left" width="650px" height="500px" bgcolor="white" style="margin-left:20px;border-radius:25px;">
   <tr>
      <td align="center" >
      <br/>
   <h1 style=" height:100px;margin-top:0px"><font size=3 color=green>
   &nbsp;WELCOME TO LAB TECHNICIAN PAGE</font></h1>
   <p><img src="image/lb.jpg" style="float:center;margin-top:20px;margin-left:10px;width:40%;height:220"></p>
</td>

</tr>
</table>	
<?php
include 'footer.php';
?>
<?php
}
?>