<?php
include 'db_connect.php';

// Handle Delete Logic
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $conn->query("DELETE FROM profiles WHERE id=$id");
    header("Location: view_profiles.php");
}

$search = isset($_GET['search']) ? $_GET['search'] : '';
$sql = "SELECT * FROM profiles WHERE first_name LIKE '%$search%' OR last_name LIKE '%$search%' OR sector LIKE '%$search%' ORDER BY id DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>View Beneficiaries</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .details-row { display: none; background-color: #f1f1f1; font-size: 0.9em; }
        .toggle-btn { cursor: pointer; color: #3498db; font-weight: bold; font-size: 1.2em; }
        .action-btns a { margin-right: 10px; font-size: 0.85em; }
        .delete-btn { color: #e74c3c !important; }
    </style>
</head>
<body>

<h2>Beneficiary Registry</h2>

<div class="search-container">
    <form method="GET">
        <input type="text" name="search" placeholder="Search name or sector..." value="<?php echo $search; ?>">
        <button type="submit">Search</button>
        <a href="view_profiles.php">Reset</a>
        <a href="index.php" style="margin-left:20px;">🏠 Home</a>
    </form>
</div>

<table>
    <tr>
        <th>Name</th> <th>Sector</th>
        <th>Specific Details</th>
        <th>Expand</th>
        <th>Actions</th>
    </tr>
    <?php
    if ($result && $result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            $id = $row['id'];
            // Logic for specific sector detail
            $detail = "N/A";
            if ($row['sector'] == 'PWD') $detail = $row['disability_type'];
            elseif ($row['sector'] == 'Youth') $detail = $row['youth_status'];
            elseif ($row['sector'] == 'Solo Parent') $detail = $row['solo_parent_status'];
            elseif ($row['sector'] == 'Women') $detail = $row['women_status'];
            elseif ($row['sector'] == 'TODA Member') $detail = $row['toda_role'];
            elseif ($row['sector'] == 'Farmer') $detail = $row['farmer_status'];
            elseif ($row['sector'] == 'Fisherfolk') $detail = $row['fisherfolk_status'];

            echo "<tr>
                    <td><b>{$row['last_name']}, {$row['first_name']}</b></td>
                    <td>{$row['sector']}</td>
                    <td><i>{$detail}</i></td>
                    <td align='center'><span class='toggle-btn' onclick='toggleDetails($id)'>▼</span></td>
                    <td class='action-btns'>
                        <a href='edit_profile.php?id=$id'>Edit</a>
                        <a href='view_profiles.php?delete=$id' class='delete-btn' onclick='return confirm(\"Delete this record?\")'>Delete</a>
                    </td>
                  </tr>";

            // The Hidden "Arrow Down" Row
            echo "<tr id='details-$id' class='details-row'>
                    <td colspan='5'>
                        <div style='padding:15px;'>
                            <strong>Full Details:</strong><br>
                            Age: {$row['age']} | Sex: {$row['sex']} | Bday: {$row['birthdate']} | Status: {$row['civil_status']}<br>
                            Barangay: {$row['barangay']} | Contact: {$row['contact_no']}<br>
                            Occupation: {$row['occupation']} | Income: {$row['income_level']} | Registered: {$row['date_registered']}
                        </div>
                    </td>
                  </tr>";
        }
    } else {
        echo "<tr><td colspan='5'>No records found</td></tr>";
    }
    ?>
</table>

<script>
function toggleDetails(id) {
    var x = document.getElementById('details-' + id);
    if (x.style.display === "none" || x.style.display === "") {
        x.style.display = "table-row";
    } else {
        x.style.display = "none";
    }
}
</script>

<br>
<a href="add_profile.php" class="button">➕ Register New</a>
<a href="export_excel.php" style="margin-left: 20px;">📥 Download Excel</a>

</body>
</html>