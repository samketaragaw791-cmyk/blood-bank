<?php
session_start();
include 'connection/config.php';
 	
$current=date_create(date('Y-m-d H:i:s'));
$currnt=date_format($current,"Y-m-d");
 
 $aa=mysql_query("select * from blood where Blood_status='Available' and  Blood_type='A+' ");
$row=mysql_num_rows($aa);
  $bb=mysql_query("select * from blood where Blood_status='Available' and  Blood_type='B+'  ");
$row1=mysql_num_rows($bb);
  $ab=mysql_query("select * from blood where Blood_status='Available' and  Blood_type='AB+'   ");
$row2=mysql_num_rows($ab);
 $oo=mysql_query("select * from blood where Blood_status='Available' and  Blood_type='O+'   ");
$row3=mysql_num_rows($oo);
$a=mysql_query("select * from blood where Blood_status='Available' and  Blood_type='A-' ");
$row4=mysql_num_rows($a);
  $b=mysql_query("select * from blood where Blood_status='Available' and  Blood_type='B-'  ");
$row5=mysql_num_rows($b);
  $abab=mysql_query("select * from blood where Blood_status='Available' and  Blood_type='AB-'   ");
$row6=mysql_num_rows($abab);
 $o=mysql_query("select * from blood where Blood_status='Available' and  Blood_type='O-'   ");
$row7=mysql_num_rows($o);

$a=mysql_query("select * from screenblood where Current_status='safe'   ");
$r=mysql_num_rows($a);
  $b=mysql_query("select * from screenblood where Current_status='unsafe'  ");
$r1=mysql_num_rows($b);

$b1=mysql_query("select * from realdonor where Don_date='$currnt'");
$ro=mysql_num_rows($b1);

require("fpdf/fpdf.php");
$pdf=new FPDF();
$pdf->AliasNbPages();
$pdf->AddPage();
$width=$pdf -> w; // Width of Current Page
$height=$pdf -> h; // Height of Current Page
$edge=2; // Gap between line and border , change this value

 $pdf->Line($edge, $edge,$width-$edge,$edge); // Horizontal line at top
$pdf->Line($edge, $height-$edge,$width-$edge,$height-$edge); // Horizontal line at bottom
$pdf->Line($edge, $edge,$edge,$height-$edge); // Vertical line at left 
$pdf->Line($width-$edge, $edge,$width-$edge,$height-$edge); // Vertical line at Right 
$pdf->SetFont("Arial","B",16);
$pdf->cell(0,10," GENERAL BLOOD BANK REPORT ON DATE {$currnt}",0,1,"C");
$pdf->cell(0,10,"  ",0,1,"C");
$pdf->cell(0,10," Available blood in Debretabor blood bank report ",0,1,"L");
$pdf->cell(80,10,"Total A+ blood:",1,0);
$pdf->cell(110,10,$row,1,1);
$pdf->cell(80,10,"Total B+ blood:",1,0);
$pdf->cell(110,10,$row1,1,1);
$pdf->cell(80,10,"Total AB+ blood:",1,0);
$pdf->cell(110,10,$row2,1,1);
$pdf->cell(80,10,"Total O+ blood:",1,0);
$pdf->cell(110,10,$row3,1,1);
$pdf->cell(80,10,"Total A- blood:",1,0);
$pdf->cell(110,10,$row4,1,1);
$pdf->cell(80,10,"Total B- blood:",1,0);
$pdf->cell(110,10,$row5,1,1);
$pdf->cell(80,10,"Total AB- blood:",1,0);
$pdf->cell(110,10,$row6,1,1);
$pdf->cell(80,10,"Total O- blood:",1,0);
$pdf->cell(110,10,$row7,1,1);


$pdf->cell(0,10,"  ",0,1,"C");
$pdf->cell(0,10," Total safe and unsafe screened blood ",0,1,"L");
$pdf->cell(80,10,"Total safe blood:",1,0);
$pdf->cell(110,10,$r,1,1);
$pdf->cell(80,10,"Total unsafe blood:",1,0);
$pdf->cell(110,10,$r1,1,1);

$pdf->cell(0,10,"  ",0,1,"C");
$pdf->cell(0,10," Total blood donor on date {$currnt}. ",0,1,"L");
$pdf->cell(80,10,"Total blood donor:",1,0);
$pdf->cell(110,10,$ro,1,1);

$pdf->cell(0,10,"  ",0,1,"C");
$pdf->Cell(80,20,'The report is approved by',0,1);
$pdf->Cell(80,10,'                              Name:         ___________________________',0,1);
$pdf->Cell(80,10,'                              Signature:    ___________________________',0,1);
$pdf->output();
?>
 