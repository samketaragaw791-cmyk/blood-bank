<?php
session_start();
if(!isset($_SESSION["sess_user"])){
	header("location:index.php");
} else {
include 'connection/config.php';
?>
<?php
include'stockheader.php';
 /*$date1=date("Y-m-d");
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
echo "<script>alert('The pack number {$pack} blood is expired, please rejet this expired blood.')</script>"; 
 }
}	
} */
?>
   <td  style="border:0px solid #3366CC;border-radius:5px;">		
<table align="left" width="650px" height="500px" bgcolor="white" style="margin-left:20px;border-radius:25px;">
   <tr>
      <td align="center" >

   <h1 style=" height:100px;margin-top:0px"><font size=3 color=green>
   &nbsp;WELCOME TO STOCK MANAGER PAGE</font></h1>
   <p><img src="image/stock.png" style="float:center;margin-top:20px;margin-left:10px;width:60%;height:320"></p>
</td>
</tr>
</table>	
<?php
include 'footer.php';
?>
<?php
}
?>