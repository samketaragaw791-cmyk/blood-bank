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
    <h1>
		  <p align="center">Update Collect Blood</p> 
		</h2> 
		<table align="center" cellpadding="0" cellspacing="0" border="1" id="resultTable">
          <thead>

            <tr bgcolor="#FFCC33" style="margin-bottom:10px;">
			<th style='height:50px;	color:#000;	font-weight:bold;background-color:#000;'><font color='white' size='2'>Donor ID</th>
			<th style='height:50px;	color:#000;	font-weight:bold;background-color:#000;'><font color='white' size='2'>Blood type</th>
			<th style='height:50px;	color:#000;	font-weight:bold;background-color:#000;'><font color='white' size='2'>Small unit</th>
			<th style='height:50px;	color:#000;	font-weight:bold;background-color:#000;'><font color='white' size='2'>Collected by</th>
			<th style='height:50px;	color:#000;	font-weight:bold;background-color:#000;'><font color='white' size='2'>Collect date</th>
			<th style='height:50px;	color:#000;	font-weight:bold;background-color:#000;'><font color='white' size='2'>Action</th>
			
            </tr>
          </thead>
          <tbody>
         <?php
include 'connection/config.php';				
								
								$result3 = mysql_query("SELECT * FROM collectblood");
																
								while($row3 = mysql_fetch_array($result3))
								  {
								 echo '<tr>';
								 
									echo '<td>'.$row3['DID'].'</td>';
									echo '<td>'.$row3['Blood_type'].'</td>';
									echo '<td>'.$row3['Small_unit'].'</td>';
									echo '<td>'.$row3['Collected_by'].'</td>';
									echo '<td>'.$row3['Coll_date'].'</td>';
									echo '<td>';
									?>
<a rel="facebook" href="editcollectblood.php?DID=<?php echo $row3['DID']; ?> & view=delete" 
 onClick="return confirm('Are you sure want to Edit??')"> <strong>Edit</strong></a>  <?php

echo "</td> </tr>";
	//$i++;
  }
 ?>
</td></tr></table></form>
</td>
</tr>
</table>							
<?php
include 'footer.php';
?>
<?php
}
?>