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
 if (isset($_REQUEST['view']) =="delete") 
 {
mysql_query("DELETE FROM blood WHERE Pack_no ='$_GET[Pack_no]'");
}
//Convert to date
$datestr=date('Y-m-d'); //Your date
$date=strtotime($datestr);//Converted to a PHP date (a second count)

//Calculate difference
$diff=$date-time();//time returns current time in seconds
$days=floor($diff/(60*60*24));//seconds/minute*minutes/hour*hours/day)
$hours=round(($diff-$days*60*60*24)/(60*60));

//Report

// loop


$result = mysql_query("SELECT * FROM blood where Expire_date <= '$date'");

echo "$days days $hours hours remains to expired <br />";

?>
<div id="stationery_container">
        <div id="stationery_content_rightt"> 
		
  <h1 align="center">Expired Blood List</h1>
 
 
    <table width="528" border="0">
  <tr>
    <th>Pack_No</th>
    <th>ABO</th>
	<th>Rh</th>  
    <th>Small_Units</th>
	<th>Date_Of_Collection</th>  
    <th>exp_date</th>
	<th>Action</th>
  
  
  </tr>
  
  <?php

  while($row = mysql_fetch_array($result))
  {
  echo "<tr>";
    echo "<td>" . $row['Pack_no'] . "</td>";
  echo "<td>" . $row['Blood_type'] . "</td>";
echo "<td>" . $row['Rh'] . "</td>";
echo "<td>" . $row['Small_unit'] . "</td>";
  echo "<td>" . $row['Registration_date'] . "</td>";
echo "<td>" . $row['Expire_date'] . "</td>";

  echo "<td>";
 ?>
<a href="viewexpiredblood.php?Pack_no=<?php echo $row['Pack_no']; ?> & view=delete" onClick="return confirm('Are you sure??')"> Delete</a> 
 <?php

echo "</td> </tr>";
	//$i++;
  }
 ?>
  </table>
  </div> </div>
	  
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