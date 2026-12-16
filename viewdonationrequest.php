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
   $result = mysql_query("SELECT * FROM donation_request");
   if(mysql_num_rows($result)>0){
   echo "<h1 align=center> Donors who sent donation request </h1>";
   print( "<table border='1' align='center' bgcolor=''>");
   print("<tr class=table-head>");
   print("<th width=150>DID </th>");
   print("<th width=150>Region</th>");
   print("<th width=150>Zone</th>");
   print("<th width=100>Woreda</th>");
  
   print("<th width=100>Kebele</th>");
   print("<th width=100>Request_Date</th>");
   print("<th width=100>Pnumber</th>");
   //print("<th width=100>Email</th>");
    print("<th width=80 colspan=2>Action</th>");

   while($row = mysql_fetch_array($result))
     {
      $ctrl = $row['Req_no'];
      print ("<tr align=center height=40>");
      print ("<td>" . $row['DID'] . "</td>");
      print ("<td>" . $row['Region'] . "</td>");
      print "<td>" . $row['Zone'] . "</td>";
	  print "<td>" . $row['Woreda'] . "</td>";
	  print ("<td>" . $row['Kebele'] . "</td>");
	  print ("<td>" . $row['Request_Date'] . "</td>");
	  print ("<td>" . $row['Pnumber'] . "</td>");
	 // print ("<td>" . $row['Email'] . "</td>");
 
  print("<td align = 'center' width = '1'><a href = 'giveappointment.php?key=".$ctrl."'>
	        <img src = 'image/bi.png' border = '0' title='Give appointment' width=50 height=30 '></img></a>
		</td>"); 
 
      print( "</tr>");
        }
    print("</table>");
   }
   else{
	   print ("<br>");
	   echo "There is no donation request!!!";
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