<?php
session_start();
if(!isset($_SESSION["sess_user"])){
	header("location:index.php");
} else {
include 'connection/config.php';
?>
<?php
include'seekerheader.php';
?>
   <td  style="border:0px solid #3366CC;border-radius:5px;">		
<table align="left" width="650px" height="500px" bgcolor="white" style="margin-left:20px;border-radius:25px;">
   <tr>
      <td align="center" >
	  <form action="" method="post">
<table border="0px" bgcolor="#fff9f9" width="500px">
<tr><td colspan="2"><h2 style="font-size:22px;text-align: center;">View Response</h2></td></tr><tr></tr>
<tr><th style="align:left">HIC:</th>
<td><input type="text" name="hic" style= "margin-left:0px;width:70%;height:45px" required /></td></tr>
            <tr>
	           <th style="align:left">Patient_Name:</th>
			   <td><input type="text" name="pn" style= "margin-left:0px;width:70%;height:45px"  required >
			    </td>
               
	        </tr> 	
			
<tr><td>&nbsp;</td><td><input type="submit" value="View"name="register" onclick="validate()"id="id">
&nbsp;&nbsp;&nbsp;&nbsp;<input type="reset" value="Reset" id="id" onclick="validate()"></td></tr>
</table></form>
<?php
if (isset($_POST["register"]))
{
$hic = $_POST["hic"];
$pn = $_POST["pn"];
$sql2="SELECT HIC,Patient_name from bloodrequest WHERE HIC='$hic' and Patient_name='$pn'";
echo "<h1 align=center> We have recieve your blood request </h1>";
echo"<br><center><h1>We will send the blood that match your request immediately for :</h1></center>";
print( "<table border='1' align='center' bgcolor=''>");
   print("<tr class=table-head>");
   print("<th width=150>HIC</th>");
   print("<th width=150>Patient name</th>");
if(mysql_num_rows($sql2) == 0) {
	echo "<script> alert('Sorry!!There is no response given to the HIC {$hic} and patient name {$pn});
	window.location = 'viewresponse1.php';</script>";
		}
		
		else  
   while($row = mysql_fetch_array($sql2))
     {
      print ("<tr align=center height=40>");
      print ("<td>" . $row['HIC'] . "</td>");
      print ("<td>" . $row['Patient_name'] . "</td>");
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








