<?php
session_start();
include 'connection/config.php';
 	
$current=date_create(date('Y-m-d H:i:s'));
$currnt=date_format($current,"Y-m-d");
if (isset($_POST["certify"]))
{
$dn =$_POST['dn'];
 $aa=mysql_query("select * from realdonor where Don_no='$dn'");
 if($row=mysql_fetch_assoc($aa)){
	 $dn=$row['Don_no']; 
	  $did=$row['DID']; 
	  $dc=$row['Don_camp']; 
	  $dd=$row['Don_date']; 
if($row1=mysql_fetch_assoc($bb)){
	 $fn=$row1['Fname']; 
	  $ln=$row1['Lname']; 
	  $gender=$row1['Sex']; 
	  $age=$row1['Age']; 
  $ab=mysql_query("select * from blood where DID='$did'");
 if($row2=mysql_fetch_assoc($ab)){
 $bt=$row2['Blood_type']; 
 $rh=$row2['RH']; 
require("fpdf/fpdf.php");
$pdf=new FPDF();
$pdf->AliasNbPages();
$pdf->AddPage();
$pdf->SetFont("Arial","B",16);
$pdf->cell(0,10," General certificate card for the blood donor {$currnt}",0,1,"C");
$pdf->cell(80,10,"Donor name:",1,0);
$pdf->cell(110,10,$fn {$ln},1,1);
$pdf->cell(80,10,"Gender:",1,0);
$pdf->cell(110,10,$gender,1,1);
$pdf->cell(80,10,"Age:",1,0);
$pdf->cell(110,10,$age,1,1);
$pdf->cell(80,10,"Donation number:",1,0);
$pdf->cell(110,10,$dn,1,1);
$pdf->cell(80,10,"Donor ID:",1,0);
$pdf->cell(110,10,$did,1,1);
$pdf->cell(80,10,"Donation camp:",1,0);
$pdf->cell(110,10,$dc,1,1);
$pdf->cell(80,10,"Donation date:",1,0);
$pdf->cell(110,10,$dd,1,1);
$pdf->cell(80,10,"Blood type:",1,0);
$pdf->cell(110,10,$bt,1,1);
$pdf->cell(80,10,"Rh type:",1,0);
$pdf->cell(110,10,$rh,1,1);
$pdf->Cell(80,20,'The report is approved by',0,1);
$pdf->Cell(80,10,'                              Name:         ___________________________',0,1);
$pdf->Cell(80,10,'                              Signature:    ___________________________',0,1);
$pdf->output();
}}}}
?>
 