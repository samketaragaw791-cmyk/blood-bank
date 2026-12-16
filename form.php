<?php
if(!empty($_POST['submit'])) 
{
	$fname=$_POST['fname'];
	$lname=$_POST['lname'];
	$gender=$_POST['gender'];
	$dob=$_POST['dob'];
	
}
require("fpdf/fpdf.php");
$pdf=new FPDF();
$pdf->AddPage();
$pdf->SetFont("Arial","B",16);
$pdf->cell(0,10,"welcome {$fname}",1,1,"C");
$pdf->cell(80,10,"FName:",1,0);
$pdf->cell(110,10,$fname,1,1);
$pdf->cell(80,10,"LName:",1,0);
$pdf->cell(110,10,$lname,1,1);
$pdf->cell(80,10,"Gender:",1,0);
$pdf->cell(110,10,$gender,1,1);
$pdf->cell(80,10,"DOB:",1,0);
$pdf->cell(110,10,$dob,1,1);
$pdf->output();

?>