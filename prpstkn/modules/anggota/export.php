<?php
require '../../config/database.php';
require '../../vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

// ambil data
$result = $conn->query("SELECT * FROM anggota");

// buat spreadsheet
$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();

// header kolom
$sheet->setCellValue('A1', 'Kode');
$sheet->setCellValue('B1', 'Nama');
$sheet->setCellValue('C1', 'Email');
$sheet->setCellValue('D1', 'Telepon');
$sheet->setCellValue('E1', 'Alamat');
$sheet->setCellValue('F1', 'Tanggal Lahir');
$sheet->setCellValue('G1', 'Jenis Kelamin');
$sheet->setCellValue('H1', 'Pekerjaan');
$sheet->setCellValue('I1', 'Tanggal Daftar');
$sheet->setCellValue('J1', 'Status');

// isi data
$rowNumber = 2;
while ($row = $result->fetch_assoc()) {
    $sheet->setCellValue('A'.$rowNumber, $row['kode_anggota']);
    $sheet->setCellValue('B'.$rowNumber, $row['nama']);
    $sheet->setCellValue('C'.$rowNumber, $row['email']);
    $sheet->setCellValue('D'.$rowNumber, $row['telepon']);
    $sheet->setCellValue('E'.$rowNumber, $row['alamat']);
    $sheet->setCellValue('F'.$rowNumber, $row['tanggal_lahir']);
    $sheet->setCellValue('G'.$rowNumber, $row['jenis_kelamin']);
    $sheet->setCellValue('H'.$rowNumber, $row['pekerjaan']);
    $sheet->setCellValue('I'.$rowNumber, $row['tanggal_daftar']);
    $sheet->setCellValue('J'.$rowNumber, $row['status']);
    $rowNumber++;
}

// auto size kolom
foreach(range('A','J') as $col){
    $sheet->getColumnDimension($col)->setAutoSize(true);
}

// download file
$filename = "data_anggota.xlsx";

header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header("Content-Disposition: attachment; filename=\"$filename\"");
header('Cache-Control: max-age=0');

$writer = new Xlsx($spreadsheet);
$writer->save('php://output');
exit;