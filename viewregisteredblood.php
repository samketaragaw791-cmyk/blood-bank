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
   $result = mysql_query("SELECT * FROM collectblood");
   if(mysql_num_rows($result)>0){
   echo "<h1 align=center> Available bloods </h1>";
   print( "<table border='1' align='center' bgcolor=''>");
   print("<tr class=table-head>");
   print("<th width=150>Donor ID </th>");
   print("<th width=150>Blood type</th>");
   print("<th width=150>Small unit</th>");
   print("<th width=100>Collected by</th>");
  
   print("<th width=100>Collect date </th>");
   print("<th width=100 colspan=2>Action </th>");
    
   while($row = mysql_fetch_array($result))
     {
        $ctrl = $row['DID'];
      print ("<tr align=center height=40>");
	  print ("<td>" . $row['DID'] . "</td>");
      print ("<td>" . $row['Blood_type'] . "</td>");
      print ("<td>" . $row['Small_unit'] . "</td>");
      print "<td>" . $row['Collected_by'] . "</td>";
	  print "<td>" . $row['Coll_date'] . "</td>";
 
      print("<td align = 'center' width = '1'><a href = 'nurseupdateregisteredblood.php?key=".$ctrl."'>
	        <img src = 'image/edit.jpg' border = '0' title='Update' width=50 height=30 '></img></a>
		</td>");
	   print("<td align = 'center' width = '1'><a href = 'nursedeleteregisteredblood.php?key=".$ctrl."'>
	        <p title='confirm' width=50 height=30 onclick='isdelete();'>Confirm</p></a>
		</td>");
      print( "</tr>");
        }
    print("</table>");
   }
   else{
	   print ("<br>");
	   echo  "There is no registered blood!!!";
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