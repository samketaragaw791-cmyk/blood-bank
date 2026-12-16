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
     
<?php
include 'connection/config.php';
if (isset($_POST["submit"]))
{
$did = $_POST["DID"];
   $result = mysql_query("SELECT Don_no,DID,Don_camp,Don_time,Don_date,Don_ex_date from realdonor WHERE DID= '$did'");
   echo "<h1 align=center> The Donor Search Result </h1>";
   print( "<table border='1' align='center' bgcolor=''>");
   print("<tr class=table-head>");
   print("<th width=150>Donor no </th>");
   print("<th width=150>Donor ID</th>");
   print("<th width=150>Donation camp</th>");
   print("<th width=100>Donation time</th>");
   print("<th width=100>Donation date</th>");
   print("<th width=100>Donation ex_date</th>");
  
  if(mysql_num_rows($result) == 0) {
			echo "<script> alert('No donated person found in DID ' + $did );
			window.location = 'searchrealdonor.php';</script>";
		}
		
		else  
   while($row = mysql_fetch_array($result))
     {
      print ("<tr align=center height=40>");
      print ("<td>" . $row['Don_no'] . "</td>");
      print ("<td>" . $row['DID'] . "</td>");
      print "<td>" . $row['Don_camp'] . "</td>";
	  print "<td>" . $row['Don_time']. "</td>";
	  print ("<td>" . $row['Don_date']. "</td>");
	  print ("<td>" . $row['Don_ex_date'] . "</td>");
	
      print( "</tr>");
        }
    print("</table>");
    }
    mysql_close();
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