<?php
include 'db_connect.php';

$message = "";
if (isset($_POST['import'])) {
    $table = $_POST['table_name'];
    $filename = $_FILES['csv_file']['tmp_name'];

    if ($_FILES['csv_file']['size'] > 0) {
        $file = fopen($filename, "r");
        
        // Skip the header row
        fgetcsv($file);

        $success_count = 0;
        while (($column = fgetcsv($file, 10000, ",")) !== FALSE) {
            // This part automatically builds the SQL based on the table
            $columns = $conn->query("SHOW COLUMNS FROM $table");
            $fields = [];
            while ($col = $columns->fetch_assoc()) {
                $fields[] = $col['Field'];
            }

            // Map CSV columns to Database columns (skipping the 'id' auto-increment)
            $placeholders = [];
            foreach ($column as $index => $value) {
                $placeholders[] = "'" . $conn->real_escape_string($value) . "'";
            }

            // We assume the CSV doesn't include the 'id' column. 
            // If it does, we remove the first element of $fields (the ID)
            array_shift($fields); 

            $sqlInsert = "INSERT INTO $table (" . implode(',', $fields) . ") 
                          VALUES (" . implode(',', $placeholders) . ")";
            
            if ($conn->query($sqlInsert)) {
                $success_count++;
            }
        }
        $message = "<b style='color:green;'>Successfully imported $success_count records into $table!</b>";
        fclose($file);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Import Data</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .import-container { max-width: 500px; margin: 50px auto; background: white; padding: 30px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        select, input { width: 100%; padding: 10px; margin: 10px 0 20px 0; border: 1px solid #ccc; border-radius: 4px; }
        .btn-import { background: #3498db; color: white; border: none; cursor: pointer; font-weight: bold; }
        .btn-import:hover { background: #2980b9; }
    </style>
</head>
<body>
    <div class="import-container">
        <h2>CSV Data Importer</h2>
        <a href="index.php">🏠 Back to Home</a><br><br>
        
        <?php echo $message; ?>

        <form action="" method="post" enctype="multipart/form-data">
            <label>Select Target Table:</label>
            <select name="table_name" required>
                <option value="profiles">Beneficiary Profiles</option>
                <option value="lgu_employees">LGU Employees</option>
                <option value="gfps_members">GFPS Members</option>
                <option value="capacity_trainings">Training Logs</option>
            </select>

            <label>Choose CSV File:</label>
            <input type="file" name="csv_file" accept=".csv" required>

            <button type="submit" name="import" class="btn-import">Start Import</button>
        </form>
        
        <p style="font-size: 0.8em; color: #666;">
            * Make sure your CSV columns match the database structure (excluding the ID column).
        </p>
    </div>
</body>
</html>