 <?php
session_start();
if(!isset($_SESSION["sess_user"])){
	header("location:index.php");
} else {
include 'connection/config.php';
?>
<?php
include 'administratorpageheader.php';
?>	
<table align="left" width="650px" height="570px" bgcolor="white" style="margin-left:20px;border-radius:25px;">
   <tr>
      <td align="center" >
	  <div id="contentcenter" style="width:670px;height: 530px; 
		margin-left:0%;
		border:solid 4px #dldbeg;
		overflow:scroll;
		overflow-x:scroll;">
 
<?php
   $result = mysql_query("SELECT * FROM account");
   echo "<h2 align=center> All users </h2>";
   print( "<table border='1' align='center' bgcolor='' width='1 00px' border-collapse=collapse>");
   print("<tr class=table-head>");
   print("<th width=100>User name</th>");
   print("<th width=50>Password</th>");
   print("<th width=100>Email</th>");
  
   print("<th width=100>Account type </th>");
   print("<th width=100 colspan=2>Status</th>");

   while($row = mysql_fetch_array($result))
     {
        $ctrl = $row['EmailAddress'];
      print ("<tr align=center height=40>");
      print ("<td>" . $row['Username'] . "</td>");
      print "<td>" . $row['Password'] . "</td>";
	  print "<td>" . $row['EmailAddress'] . "</td>";
	  print ("<td>" . $row['AccountType'] . "</td>");
      print ("<td>" . $row['action'] . "</td>");
   
      print("<td align = 'center' width = '1'><a href = 'activate.php?key=".$ctrl."'>
	        <img src = 'image/edit.jpg' border = '0' title='activate and deactivate' width=50 height=30 ></img></a>
		</td>");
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