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
   $result = mysql_query("SELECT * FROM realdonor");
   echo "<h1 align=center> Available donors </h1>";
   print( "<table border='1' align='center' bgcolor=''>");
   print("<tr class=table-head>");
   print("<th width=150>Donor number </th>");
   print("<th width=150>Donor ID</th>");
   print("<th width=150>Donation camp</th>");
   print("<th width=100>Donation time</th>");
  
   print("<th width=100>Donation date </th>");
   print("<th width=100>Donation ex_date   </th>");
   print("<th width=80 colspan=2>Action</th>");

   while($row = mysql_fetch_array($result))
     {
        $ctrl = $row['Don_no'];
      print ("<tr align=center height=40>");
      print ("<td>" . $row['Don_no'] . "</td>");
      print ("<td>" . $row['DID'] . "</td>");
      print "<td>" . $row['Don_camp'] . "</td>";
	  print "<td>" . $row['Don_time'] . "</td>";
	  print ("<td>" . $row['Don_date'] . "</td>");
	  print ("<td>" . $row['Don_ex_date'] . "</td>");
 
      print("<td align = 'center' width = '1'><a href = 'nurseupdatedonor.php?key=".$ctrl."'>
	        <img src = 'image/edit.jpg' border = '0' title='Update' width=50 height=30 '></img></a>
		</td>");
	  /*print("<td align = 'center' width = '1'><a href = 'delete_flight.php?key=".$ctrl."'>
	        <img src = 'image/remove.png' border = '0' title='Delete' width=50 height=30 onclick='isdelete();'></img></a>
		</td>");*/
      print( "</tr>");
        }
    print("</table>");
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