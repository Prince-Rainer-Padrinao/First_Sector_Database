<?php
include 'db_connect.php';

if (isset($_POST["import"])) {
    $fileName = $_FILES["file"]["tmp_name"];

    if ($_FILES["file"]["size"] > 0) {
        $file = fopen($fileName, "r");
        
        // Skip the first line (the header row in your CSV)
        fgetcsv($file);

        while (($column = fgetcsv($file, 10000, ",")) !== FALSE) {
            $sqlInsert = "INSERT INTO profiles (sector, last_name, first_name, sex, age, birthdate, civil_status, barangay, contact_no, disability_type, occupation, income_level, date_registered) 
                          VALUES ('" . $column[0] . "', '" . $column[1] . "', '" . $column[2] . "', '" . $column[3] . "', '" . $column[4] . "', '" . $column[5] . "', '" . $column[6] . "', '" . $column[7] . "', '" . $column[8] . "', '" . $column[9] . "', '" . $column[10] . "', '" . $column[11] . "', '" . $column[12] . "')";
            
            $result = $conn->query($sqlInsert);
        }

        if (!empty($result)) {
            echo "<b>CSV Data Imported Successfully!</b>";
        } else {
            echo "Problem in importing CSV Data.";
        }
        fclose($file);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Import CSV</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h2>Import Beneficiary Data</h2>
    <form action="" method="post" name="upload_excel" enctype="multipart/form-data">
        <label>Choose CSV File:</label>
        <input type="file" name="file" id="file" accept=".csv" required>
        <button type="submit" name="import">Import</button>
    </form>
    <br>
    <a href="view_profiles.php">Back to List</a>
</body>
</html>