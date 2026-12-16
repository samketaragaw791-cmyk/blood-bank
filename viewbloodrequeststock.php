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
   $result = mysql_query("SELECT * FROM `bloodrequest`");
   echo "<h2 align=center> The blood request from the client seeker </h2>";
  print("<br><br>");
   print( "<table border='1' align='center' bgcolor='' width='90%' border-collapse=collapse>");
   print("<tr class=table-head>");
   print("<th width=100>HIC </th>");
   print("<th width=100>HIN</th>");
   print("<th width=50>Patient name</th>");
   print("<th width=50>Patient sex</th>");
   print("<th width=50>Pa_blood type</th>");
   print("<th width=100>Required bt</th>");
   print("<th width=100>No_units neeeded</th>");
   print("<th width=50>Request type</th>");
   print("<th width=100>Request date</th>");
   print("<th width=100>Priority</th>");
    
   while($row = mysql_fetch_array($result))
     {
      print ("<tr align=center height=40>");
      print ("<td>" . $row['HIC'] . "</td>");
      print ("<td>" . $row['HIN'] . "</td>");
	  print ("<td>" . $row['Patient_name'] . "</td>");
      print "<td>" . $row['Sex'] . "</td>";
	  print "<td>" . $row['Pat_blood_type'] . "</td>";
	  print ("<td>" . $row['Required_blood_type'] . "</td>");
	  print ("<td>" . $row['No_Units_Needed'] . "</td>");
      print "<td>" . $row['Request_type'] . "</td>";
	  print "<td>" . $row['Request_date'] . "</td>";
	  print ("<td>" . $row['Priority'] . "</td>");
      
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