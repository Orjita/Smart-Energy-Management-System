<?php
session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

include '../backend/db.php';
require '../libraries/fpdf/fpdf.php';

// Get Bill ID
$bill_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($bill_id <= 0) {
    die("Invalid Bill ID!");
}

// Get Bill Information
$stmt = $conn->prepare("
    SELECT bills.id,
           customers.customer_name,
           bills.units,
           bills.rate,
           bills.total_amount,
           bills.bill_date
    FROM bills
    LEFT JOIN customers
    ON bills.customer_id = customers.id
    WHERE bills.id = ?
");

$stmt->bind_param("i", $bill_id);
$stmt->execute();

$result = $stmt->get_result();

if ($result->num_rows == 0) {
    die("Bill Not Found!");
}

$bill = $result->fetch_assoc();
$stmt->close();

// Convert text for FPDF
function pdfText($text) {
    $converted = iconv(
        'UTF-8',
        'ISO-8859-1//TRANSLIT',
        (string)$text
    );

    return $converted !== false ? $converted : '';
}

// Create PDF
$pdf = new FPDF();
$pdf->AddPage();

// Heading
$pdf->SetFont('Arial', 'B', 20);
$pdf->Cell(190, 15, 'PowerCalc', 0, 1, 'C');

$pdf->SetFont('Arial', '', 12);
$pdf->Cell(190, 10, 'Electricity Bill Invoice', 0, 1, 'C');

$pdf->Ln(10);

// Bill Details
$pdf->SetFont('Arial', 'B', 12);

$pdf->Cell(50, 10, 'Bill ID:', 0, 0);
$pdf->SetFont('Arial', '', 12);
$pdf->Cell(130, 10, $bill['id'], 0, 1);

$pdf->SetFont('Arial', 'B', 12);
$pdf->Cell(50, 10, 'Customer Name:', 0, 0);
$pdf->SetFont('Arial', '', 12);
$pdf->Cell(
    130,
    10,
    pdfText($bill['customer_name'] ?? 'Unknown'),
    0,
    1
);

$pdf->SetFont('Arial', 'B', 12);
$pdf->Cell(50, 10, 'Units Consumed:', 0, 0);
$pdf->SetFont('Arial', '', 12);
$pdf->Cell(130, 10, $bill['units'] . ' Units', 0, 1);

$pdf->SetFont('Arial', 'B', 12);
$pdf->Cell(50, 10, 'Rate:', 0, 0);
$pdf->SetFont('Arial', '', 12);
$pdf->Cell(
    130,
    10,
    'BDT ' . number_format($bill['rate'], 2),
    0,
    1
);

$pdf->SetFont('Arial', 'B', 12);
$pdf->Cell(50, 10, 'Total Amount:', 0, 0);
$pdf->SetFont('Arial', '', 12);
$pdf->Cell(
    130,
    10,
    'BDT ' . number_format($bill['total_amount'], 2),
    0,
    1
);

$pdf->SetFont('Arial', 'B', 12);
$pdf->Cell(50, 10, 'Bill Date:', 0, 0);
$pdf->SetFont('Arial', '', 12);
$pdf->Cell(130, 10, $bill['bill_date'], 0, 1);

$pdf->Ln(15);

$pdf->SetFont('Arial', 'I', 10);
$pdf->Cell(190, 10, 'Thank you for using PowerCalc!', 0, 1, 'C');

// Download PDF
$pdf->Output('D', 'PowerCalc_Bill_' . $bill_id . '.pdf');

exit();
?>