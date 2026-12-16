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
<div id="contentcenter" style="width:650px;height: 530px; 
		margin-left:0%;
		border:solid 4px #dldbeg;
		overflow:scroll;
		overflow-x:scroll;">
<?php
include 'connection/config.php';
   $result = mysql_query("SELECT * FROM `realdonor`");
   echo "<h2 align=center> The blood donor details </h2>";
  print("<br><br>");
   print( "<table border='1' align='center' bgcolor='' width='90%' border-collapse=collapse>");
   print("<tr class=table-head>");
   print("<th width=100>Donor number </th>");
   print("<th width=100>Donor ID</th>");
   print("<th width=50>Donation camp</th>");
   print("<th width=50>Donation time</th>");
   print("<th width=100>Donation date</th>");
   print("<th width=100>Donation ex-date</th>");
    
   while($row = mysql_fetch_array($result))
     {
      print ("<tr align=center height=40>");
      print ("<td>" . $row['Don_no'] . "</td>");
      print ("<td>" . $row['DID'] . "</td>");
	  print ("<td>" . $row['Don_camp'] . "</td>");
      print "<td>" . $row['Don_time'] . "</td>";
	  print "<td>" . $row['Don_date'] . "</td>";
	  print ("<td>" . $row['Don_ex_date'] . "</td>");
      
      print( "</tr>");
        }
    print("</table>");
    mysql_close();

	?></div>
</td>
</tr>
</table>	
<?php
include 'footer.php';
?>
<?php
}
?>