<?php
include 'db_connect.php';

// This tells the browser to treat the output as an Excel file
header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=Beneficiary_Registry.xls");
header("Pragma: no-cache");
header("Expires: 0");

$sql = "SELECT * FROM profiles ORDER BY id DESC";
$result = $conn->query($sql);

echo '<table border="1">';
echo '<tr>
        <th>ID</th>
        <th>Sector</th>
        <th>Last Name</th>
        <th>First Name</th>
        <th>Sex</th>
        <th>Age</th>
        <th>Birthdate</th>
        <th>Civil Status</th>
        <th>Barangay</th>
        <th>Contact No</th>
        <th>Disability Type</th>
        <th>Occupation</th>
        <th>Income Level</th>
        <th>Date Registered</th>
      </tr>';

if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        echo "<tr>
                <td>{$row['id']}</td>
                <td>{$row['sector']}</td>
                <td>{$row['last_name']}</td>
                <td>{$row['first_name']}</td>
                <td>{$row['sex']}</td>
                <td>{$row['age']}</td>
                <td>{$row['birthdate']}</td>
                <td>{$row['civil_status']}</td>
                <td>{$row['barangay']}</td>
                <td>{$row['contact_no']}</td>
                <td>{$row['disability_type']}</td>
                <td>{$row['occupation']}</td>
                <td>{$row['income_level']}</td>
                <td>{$row['date_registered']}</td>
              </tr>";
    }
}
echo '</table>';
?>