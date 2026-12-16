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
$sql=mysql_query("update bloodrequest set Priority='1' where Request_type='Accidents' ");
$sql=mysql_query("update bloodrequest set Priority='2' where Request_type='Pregenanet women' ");
$sql=mysql_query("update bloodrequest set Priority='3' where Request_type='Surgery' ");
$sql=mysql_query("update bloodrequest set Priority='4' where Request_type='Cancer' ");
$sql=mysql_query("update bloodrequest set Priority='5' where Request_type='sickle cell' ");

   $result = mysql_query("SELECT * FROM bloodrequest where Unread='yes' and Status='yes'");
   $count =mysql_num_rows($result);
if($count>0){
   echo "<h1 align=center style='margin-top:0px'> Blood requests</h1>";
   print( "<table border='1' align='center' bgcolor=''>");
   print("<tr class=table-head>");
   print("<th width=150>HIC</th>");
   print("<th width=150>HIN</th>");
   print("<th width=150>Patient name</th>");
   print("<th width=100>Sex</th>");
  
   print("<th width=100>Patient blood_type </th>");
   print("<th width=100>Required blood_type</th>");
   print("<th width=100>Req_units </th>");
   print("<th width=100>Request type</th>");
   print("<th width=100>Request date</th>");
   print("<th width=100>Priority </th>");
   
   print("<th width=80 colspan=2>Action</th>");
   
   $count=mysql_num_rows($result);
    while($row = mysql_fetch_array($result))
     {
     $ctrl = $row['Request_type'];
	 //$ctrl0 = $row['Required_blood_type'];
      print ("<tr align=center height=40>");
      print ("<td>" . $row['HIC'] . "</td>");
      print ("<td>" . $row['HIN'] . "</td>");
      print "<td>" . $row['Patient_name'] . "</td>";
	  print "<td>" . $row['Sex'] . "</td>";
	  print ("<td>" . $row['Pat_blood_type'] . "</td>");
	  print ("<td>" . $row['Required_blood_type'] . "</td>");
	  print "<td>" . $row['No_Units_Needed'] . "</td>";
	  print ("<td>" . $row['Request_type'] . "</td>");
	  print ("<td>" . $row['Request_date'] . "</td>");
	  print ("<td>" . $row['Priority']. "</td>");
 
      print("<td align = 'center' width = '1'><a href = 'stockgiveresponse.php?key=".$ctrl."' title='give response' style='text-decoration:none;color:green '>
	  response</a>
		</td>");
      print( "</tr>");
     }
    print("</table>");
	}
	//print("<br/><br/><br/>");
	 echo "Sorry, There is no blood request!!!";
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