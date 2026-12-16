<?php
session_start();
if(!isset($_SESSION["sess_user"])){
	header("location:index.php");
} else {
include 'connection/config.php';
?>
<?php
require("fpdf.php");

class PDF extends FPDF
{
// Page header
function Header() //Aa function page ma header nakhva mate 6. jo header nakhvu hoy to j aa function no use kar j.
{
}

// Page footer
function Footer() 
{
}
}

$pdf = new PDF();
$pdf->AliasNbPages();
$pdf->AddPage();

// Logo
    // $pdf->Image('ups/4.jpg',-3,-6,215,310);
    // Arial bold 15
    $pdf->SetFont('Times','',9);
    // Move to the right
	$current=date_create(date('Y-m-d H:i:s'));
    $currnt=date_format($current,"Y-m-d");
// $date=date_create(date('Y-m-d H:i:s'));

$pdf->SetFont('Times','B',24);
$pdf->MultiCell(0,60,'DEBRE  TABOR BLOOD BANK REPORT GENERATED IN  DATE('.$currnt.')','0','C');

$pdf->SetFont('Times','',14);
  $TotalBlood=mysql_query($con,"select count(*) as bloodreport from blood where Blood_status='Available' and Blood_type='A+'");
$row=mysql_fetch_array($TotalBlood);
  $TotalBlood=mysqli_query($con,"select count(*) as bloodreport from blood where Blood_statuS='Available' and Blood_type='A-' ");
$row1=mysql_fetch_array($TotalBlood);
$TotalBlood=mysql_query($con,"select count(*) as bloodreport from blood where Blood_status='Available' and Blood_type='O+'");
$row2=mysql_fetch_array($TotalBlood);
  $TotalBlood=mysqli_query($con,"select count(*) as bloodreport from blood where Blood_status='Available' and Blood_type='B+' ");
$row3=mysql_fetch_array($TotalBlood);
  $TotalBlood=mysql_query($con,"select count(*) as bloodreport from blood where Blood_status='Available' and Blood_type='B-'");
$row4=mysql_fetch_array($TotalBlood);
  $TotalBlood=mysqli_query($con,"select count(*) as bloodreport from blood where Blood_statuS='Available' and Blood_type='AB+' ");
$row5=mysql_fetch_array($TotalBlood);
$TotalBlood=mysql_query($con,"select count(*) as bloodreport from blood where Blood_status='Available' and Blood_type='AB-'");
$row6=mysql_fetch_array($TotalBlood);
  $TotalBlood=mysqli_query($con,"select count(*) as bloodreport from blood where Blood_status='Available' and Blood_type='O-' ");
$row7=mysql_fetch_array($TotalBlood);
			   
		 $pdf->cell(10);
		  $pdf->Cell(100  ,15,'CATAGORY',1,0);
		 $pdf->Cell(50  ,15,'TOTAL',1,1);
		  $pdf->cell(10);;
		   $pdf->Cell(100  ,15,'TOTAL AVAILABLE A+ BLOOD',1,0);
		 $pdf->Cell(50  ,15,' '.$row['bloodreport'],1,1);
		  $pdf->cell(10);
		   $pdf->Cell(100  ,15,'TOTAL AVAILABLE A- BLOOD',1,0);
		 $pdf->Cell(50  ,15,' '.$row1['bloodreport'],1,1);
		$pdf->cell(10);
		  $pdf->Cell(100  ,15,'TOTAL AVAILABLE B- BLOOD',1,0);
		 $pdf->Cell(50  ,15,' '.$row4['bloodreport'],1,1);
		$pdf->cell(10);
		   $pdf->Cell(100  ,15,'TOTAL AVAILABLE O+ BLOOD',1,0);
		 $pdf->Cell(50  ,15,' '.$row2['bloodreport'],1,1);
		$pdf->cell(10);
		   $pdf->Cell(100  ,15,'TOTAL AVAILABLE B+ BLOOD',1,0);
		 $pdf->Cell(50  ,15,' '.$row3['bloodreport'],1,1);
		 $pdf->cell(10);
		 $pdf->Cell(100  ,15,'TOTAL AVAILABLE AB+ BLOOD',1,0);
		 $pdf->Cell(50  ,15,' '.$row5['bloodreport'],1,1);
		 $pdf->cell(10);
		 $pdf->Cell(100  ,15,'TOTAL AVAILABLE AB- BLOOD',1,0);
		 $pdf->Cell(50  ,15,' '.$row6['bloodreport'],1,1);
		 $pdf->cell(10);
		 $pdf->Cell(100  ,15,'TOTAL AVAILABLE O- BLOOD',1,0);
		 $pdf->Cell(50  ,15,' '.$row7['bloodreport'],1,1);
		 $pdf->cell(10);
		 
		   $pdf->Cell(100  ,25,'SIGNATURE________ ',0,0);
		
		 
		


$pdf->Output(); 
	
?>
<?php
}
?>