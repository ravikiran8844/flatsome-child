<?php
/**
 * Template Name: FD Download
 */

require_once(dirname(__DIR__, 3) . '/wp-load.php'); // Correct path to wp-load.php

// Include FPDF & FPDI
require_once(get_stylesheet_directory() . '/lib/fpdf186/fpdf.php'); // Use child theme path
require_once(get_stylesheet_directory() . '/lib/FPDI-2.6.3/src/autoload.php'); // FPDI autoloader

use setasign\Fpdi\Fpdi;
use setasign\Fpdi\PdfReader;

$pdfPath = ABSPATH . 'wp-content/uploads/fixed-deposit-form.pdf';

if (!file_exists($pdfPath)) {
    die('Error: Pre-generated PDF not found.');
}

global $wpdb;

// Fetch the last application number
$result = $wpdb->get_var("SELECT application_no FROM fixed_deposite_form ORDER BY application_no DESC LIMIT 1");

$new_app_no = $result ? 'OFDA' . str_pad((int)str_replace("OFDA", "", $result) + 1, 4, "0", STR_PAD_LEFT) : 'OFDA0001';

// Insert into database
$wpdb->insert('fixed_deposite_form', ['application_no' => $new_app_no]);

// Generate PDF
$pdf = new FPDI();
$pageCount = $pdf->setSourceFile($pdfPath);
for ($i = 1; $i <= $pageCount; $i++) {
    $tplIdx = $pdf->importPage($i);
    $pdf->AddPage();
    $pdf->useTemplate($tplIdx, 0, 0, 210);
    $pdf->SetFont('Arial', 'B', 9);
    $pdf->SetTextColor(0, 0, 255);
    $pdf->SetXY(130, 5);
    $pdf->Cell(60, 10, "Application No.: $new_app_no", 0, 1, 'R');
}

// Force PDF download
$filename = "FD_Application_{$new_app_no}.pdf";
header('Content-Type: application/pdf');
header("Content-Disposition: attachment; filename=\"$filename\"");
header('Cache-Control: no-store, no-cache, must-revalidate');
header('Pragma: no-cache');
header('Expires: 0');

$pdf->Output('D', $filename);
exit;
?>
