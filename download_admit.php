<?php
require 'db.php';
require('fpdf/fpdf.php');

if(!isset($_POST['id'])) die("Invalid request!");
$id = $_POST['id'];

$stmt = $connection->prepare("SELECT * FROM applications WHERE id=?");
$stmt->bind_param("i",$id);
$stmt->execute();
$result = $stmt->get_result();
if($result->num_rows==0) die("Application not found!");
$app = $result->fetch_assoc();

// generate PDF
$pdf = new FPDF();
$pdf->AddPage();
$pdf->SetFont('Arial','B',16);
$pdf->Cell(0,10,'IIUC Applicant Copy / Admit Card',0,1,'C');
$pdf->Ln(5);

if($app['photo'] && file_exists('uploads/'.$app['photo'])){
    $pdf->Image('uploads/'.$app['photo'],150,20,40,50);
}

$pdf->SetFont('Arial','B',12);
$pdf->SetFillColor(12,61,32);
$pdf->SetTextColor(255,255,255);
$pdf->Cell(60,10,'Field',1,0,'C',true);
$pdf->Cell(0,10,'Details',1,1,'C',true);

$pdf->SetFont('Arial','',12);
$pdf->SetTextColor(0,0,0);

$fields = [
'Applicant Code'=>$app['applicant_code'],
'Full Name'=>$app['student_name'],
"Father's Name"=>$app['father_name'],
"Mother's Name"=>$app['mother_name'],
'Email'=>$app['email'],
'Phone'=>$app['phone'],
'Department'=>$app['department'],
'DOB'=>$app['dob'],
'Gender'=>$app['gender'],
'Religion'=>$app['religion'],
'Blood Group'=>$app['blood_group'],
'SSC GPA'=>$app['ssc'],
'HSC GPA'=>$app['hsc'],
'Address'=>$app['address'],
'Payment'=>$app['payment_method'].' ('.$app['transaction_id'].')'
];

foreach($fields as $f=>$v){
    $pdf->Cell(60,10,$f,1);
    $pdf->Cell(0,10,$v,1,1);
}

$pdf->Ln(10);
$pdf->SetFont('Arial','I',10);
$pdf->Cell(0,10,'This is a system-generated applicant copy.',0,1,'C');

$pdf->Output("I","Applicant_Copy_".$app['applicant_code'].".pdf");
?>
