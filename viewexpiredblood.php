<?php
session_start();
if(!isset($_SESSION["sess_user"])){
	header("location:index.php");
} else {
include 'connection/config.php';
?>

<?php
 include 'labtechheader.php';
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
    
   $result = mysql_query("SELECT * FROM `blood` where Blood_status='Expired'");
   $count=mysql_num_rows($result);
   if($count>0){
   echo "<h2 align=center> Expired blood </h2>";
   print( "<br><br>");
   print( "<table border='1' align='center' bgcolor='' width='100%' border-collapse=collapse>");
   print("<tr class=table-head>");
   print("<th width=100>Pack number </th>");
   print("<th width=100>Donor ID</th>");
   print("<th width=50>Blood type</th>");
   print("<th width=50>Rh type</th>");
   print("<th width=100>Registration date</th>");
   print("<th width=100>Expired date</th>");
   print("<th width=100>Small unit</th>");
   print("<th width=100>Blood status</th>");
   print("<th width=100>Action </th>");
   while($row = mysql_fetch_array($result))
     {
		 $ctrl = $row['Pack_no'];
      print ("<tr align=center height=40>");
      print ("<td>" . $row['Pack_no'] . "</td>");
      print ("<td>" . $row['DID'] . "</td>");
	  print "<td>" . $row['Blood_type'] . "</td>";
      print "<td>" . $row['Rh'] . "</td>";
	  print "<td>" . $row['Registration_date'] . "</td>";
	  print ("<td>" . $row['Expire_date'] . "</td>");
      print ("<td>" . $row['Small_unit'] . "</td>");
      print ("<td>" . $row['Blood_status'] . "</td>");
       
	   print("<td align = 'center' width = '1'><a href = 'labtechrejectexpiredblood.php?key=".$ctrl."'>
	        <img src = 'image/remove.png' border = '0' title='Reject expired blood' width=50 height=30 onclick='isdelete();'></img></a>
		</td>");
      print( "</tr>");
        }
    print("</table>");
   }
   else{
   print("<br>");
   echo "There is no expired blood!!!";}
    mysql_close();

	?>
</div>
</td>
</tr>
</table>	
<?php
include 'footer.php';
?>
<?php
}
?>