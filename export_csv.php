<?php
include 'db_connect.php';

$tables = ['capacity_trainings', 'gfps_members', 'lgu_employees', 'profiles'];
$zipName = 'Database_Export_' . date('Y-m-d') . '.zip';

// Create a temporary ZIP file
$zip = new ZipArchive();
if ($zip->open($zipName, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== TRUE) {
    die("Format Error: Could not create ZIP file.");
}

foreach ($tables as $table) {
    $filename = $table . ".csv";
    $f = fopen('php://temp', 'w');

    // 1. Fetch column names for the header row
    $result = $conn->query("SHOW COLUMNS FROM $table");
    $headers = [];
    while ($row = $result->fetch_assoc()) {
        $headers[] = $row['Field'];
    }
    fputcsv($f, $headers);

    // 2. Fetch all data rows
    $data = $conn->query("SELECT * FROM $table");
    while ($row = $data->fetch_assoc()) {
        fputcsv($f, $row);
    }

    // 3. Move pointer to start and add to ZIP
    rewind($f);
    $zip->addFromString($filename, stream_get_contents($f));
    fclose($f);
}

$zip->close();

// 4. Force download the ZIP file
header('Content-Type: application/zip');
header('Content-disposition: attachment; filename=' . $zipName);
header('Content-Length: ' . filesize($zipName));
readfile($zipName);

// Cleanup: Delete the zip from server after download
unlink($zipName);
exit();
?>