<?php
session_start();
// export user_reports from session as CSV
$data = $_SESSION['user_reports'] ?? [];

header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename=reports.csv');

$out = fopen('php://output', 'w');
fputcsv($out, ['id','lokasi','deskripsi','severity','hotspot','time']);

foreach ($data as $row) {
    fputcsv($out, [
        $row['id'] ?? '',
        $row['lokasi'] ?? '',
        $row['deskripsi'] ?? '',
        $row['severity'] ?? '',
        $row['hotspot'] ?? '',
        $row['time'] ?? ''
    ]);
}
fclose($out);
exit();