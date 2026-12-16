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
 
    <div class="mid-right" style=" width:675px; height:550px; border-bottom: 1px solid #483C32;		
	margin-left:0%;
		border:solid 4px #dldbeg;
		overflow:scroll;
		overflow-x:scroll; ">	
          
	  
		  <p style=" height:25px;margin-top:0px"><font size=4 color=green>
   <b>&nbsp;Donors who sent donation request</b></font></p>
   <p>
<table align='center' border="2" style="border-radius:5px" width="100%">
<tr style="background-color:white">

 
<th style='height:30px;	'><font color='black' size='2'>DID</th>
<th style='height:30px;	'><font color='black' size='2'>Region</th>
<th style='height:30px;	'><font color='black' size='2'>Zone</th>
<th style='height:30px;	'><font color='black' size='2'>Woreda</th>
<th style='height:30px;	'><font color='black' size='2'>Kebele</th>
 
<th style='height:30px;	'><font color='black' size='2'>Request_Date</th>
<th style='height:50px;	'><font color='black' size='2'>Pnumber</th>
<th style='height:50px;	'><font color='black' size='2'>Email</th>

</tr>  
	<?php
$result = mysql_query("SELECT * FROM donation_request");
while($row = mysql_fetch_array($result))
  {
$did=$row['DID'];
$re=$row['Region'];
$zo=$row['Zone'];
$wo=$row['Woreda'];
$ke=$row['Kebele'];
$rd=$row['Request_Date'];
$pn=$row['Pnumber'];
$em=$row['Email'];
?>
<tr>
 
<td><?php echo $did;?></td>
<td><?php echo $re;?></td>
<td><?php echo $zo;?></td>
<td><?php echo $wo;?></td>
 	
<td><?php echo $ke;?></td>
<td><?php echo $rd;?></td>
<td><?php echo $pn;?></td>
<td><?php echo $em;?></td>
<?php
/*print("<td style='height:30px;' align = 'center' width = '0'><a href = 'deletedonor1.php?key=".$did."'>
<img width='35px' height='25px' src = 'images/wrong.png' title='Delete' onclick='isdelete();'></img></a></td>
		");*/?>


		</tr>
<?php
  }
print( "</table>");

?>



</p>
</td>
</tr>
</table>	
<?php
include 'footer.php';
?>
<?php
}
?>