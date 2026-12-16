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
   $result = mysql_query("SELECT DID,Blood_type,Small_unit,Collected_by,Coll_date from collectblood WHERE DID= '$did'");
   echo "<h1 align=center> Collected Blood Search Result </h1>";
   print( "<table border='1' align='center' bgcolor=''>");
   print("<tr class=table-head>");
   print("<th width=150>Donor ID </th>");
   print("<th width=150>Blood type</th>");
   print("<th width=150>Small unit</th>");
   print("<th width=100>Collected by</th>");
   print("<th width=100>Collect date </th>");
  
  if(mysql_num_rows($result) == 0) {
			echo "<script> alert('No collected blood found by donor ID '+$did);
			window.location = 'searchcollectedblood.php';</script>";
		}
		
		else  
   while($row = mysql_fetch_array($result))
     {
      print ("<tr align=center height=40>");
      print ("<td>" . $row['DID'] . "</td>");
      print ("<td>" . $row['Blood_type'] . "</td>");
      print "<td>" . $row['Small_unit'] . "</td>";
	  print "<td>" . $row['Collected_by']. "</td>";
	  print ("<td>" . $row['Coll_date']. "</td>");
	   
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