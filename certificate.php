<?php
session_start();
include 'connection/config.php';
 	
$current=date_create(date('Y-m-d H:i:s'));
$currnt=date_format($current,"Y-m-d");

 if (isset($_POST["submit"]))
{
$did = $_POST["DID"];
$user = $_SESSION["sess_user"];
$aa=mysql_query("select * from realdonor,screenblood,donor_registration where   
 realdonor.DID=$did and screenblood.DID=$did and donor_registration.DID=$did " );
$count=mysql_num_rows($aa);
if($count==0){
	echo "<script>alert('There is no data in this donor ID !')</script>";
	echo "<script>windows: location='certificatestock.php'</script>"; 
}
   else if($count>0){
	   $row=mysql_fetch_array($aa);
	   $did1=$row['DID'];
	   $fn=$row['Fname'];
       $ln=$row['Lname'];
	   $sex=$row['Sex'];
	   $age=$row['Age'];
       $bw=$row['Bweight'];
	   $bt=$row['Blood_type'];
	   $rh=$row['Rh'];
       $dc=$row['Don_camp'];
	   $dt=$row['Don_time'];
	   $dd=$row['Don_date'];
	   $bs=$row['Current_status'];
require("fpdf/fpdf.php");
$pdf=new FPDF();
$pdf->AliasNbPages();
$pdf->AddPage();

$width=$pdf -> w; // Width of Current Page
$height=$pdf -> h; // Height of Current Page
$edge=2; // Gap between line and border , change this value
 



 $pdf->Line($edge, $edge,$width-$edge,$edge); // Horizontal line at top
$pdf->Line($edge, $height-$edge,$width-$edge,$height-$edge); // Horizontal line at bottom
$pdf->Line($edge, $edge,$edge,$height-$edge); // Vetical line at left 
$pdf->Line($width-$edge, $edge,$width-$edge,$height-$edge); // Vetical line at Right 

$pdf->Image('image/a.PNG',0,0,212,298);
 
$pdf->SetFont("Arial","B",18);
$pdf->cell(0,10,$currnt,0,1,"R");
$pdf->cell(0,10,"  ",0,1,"C");

$pdf->cell(0,30," DEBRE TABOR BLOOD BANK ",0,1,"C");
$pdf->Image('image/bbbb.jpg',100,10,22,30);
$pdf->cell(0,0,"  ",0,1,"C");
$pdf->cell(0,15," Donor certificate ",0,1,"C");
 
$pdf->SetFont("Arial","B",14);
/*$pdf->cell(50,10,"Full name:",0,0);
$pdf->cell(10,10,$fn .' '. $ln,0,1);
$pdf->cell(50,10,"Donor sex:",0,0); 
$pdf->cell(10,10,$sex,0,1);*/
 

 
//$pdf->cell(50,10,"Blood status:",0,0);
//$pdf->cell(10,10,$bs,0,1);
$pdf->Cell(0,10,"This certificate card is given to the donor {$fn} {$ln} for donating the",0,1,"L" );
$pdf->Cell(0,10,"blood type {$bt} and Rh type {$rh} to debre tabor blood bank by your free ",0,1,"L");
$pdf->Cell(0,10," willingness on {$dc} donation camp.",0,1,"L");

/*$pdf->cell(50,10,"Blood type:",0,0);
$pdf->cell(10,10,$bt,0,1);
$pdf->cell(50,10,"RH type :",0,0);
$pdf->cell(10,10,$rh,0,1);*/
$pdf->Cell(10,10,"                                                 Certified by: {$user} ",0,1);
$pdf->Cell(10,10,'                                                 Signature:    ___________________',0,1);
 
$pdf->Output();

}}
 
?>
