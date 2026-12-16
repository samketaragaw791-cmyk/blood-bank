<?Php
require('fpdf/fpdf.php');
$pdf = new FPDF(); 
$pdf->AddPage();

$width=$pdf -> w; // Width of Current Page
$height=$pdf -> h; // Height of Current Page
$edge=2; // Gap between line and border , change this value

$pdf->Line($edge, $edge,$width-$edge,$edge); // Horizontal line at top
$pdf->Line($edge, $height-$edge,$width-$edge,$height-$edge); // Horizontal line at bottom
$pdf->Line($edge, $edge,$edge,$height-$edge); // Vetical line at left 
$pdf->Line($width-$edge, $edge,$width-$edge,$height-$edge); // Vetical line at Right
$pdf->Output();
?>
