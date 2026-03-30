<?php
include 'db_connect.php';

// Handle Delete Logic
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $conn->query("DELETE FROM profiles WHERE id=$id");
    header("Location: view_profiles.php");
    exit();
}

$search = isset($_GET['search']) ? $conn->real_escape_string($_GET['search']) : '';
$sql = "SELECT * FROM profiles WHERE first_name LIKE '%$search%' OR last_name LIKE '%$search%' OR sector LIKE '%$search%' ORDER BY id DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>View Beneficiaries</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .action-btns { display: flex; align-items: center; gap: 5px; }
        .action-btns a, .action-btns button { 
            font-size: 0.85em; text-decoration: none; 
            padding: 5px 10px; border-radius: 4px; border: none; cursor: pointer;
            display: inline-block;
        }
        .edit-btn { background: #3498db; color: white; }
        .delete-btn { background: #e74c3c !important; color: white !important; }
        
        /* Minimalist Arrow Button */
        .arrow-btn { 
            background:  color: white; font-weight: bold; 
            transition: transform 0.2s; width: 35px; height: 30px;
        }
        .rotated { transform: rotate(180deg); }
        
        table { width: 100%; border-collapse: collapse; margin-top: 20px; font-size: 0.95em; }
        th, td { padding: 12px; border: 1px solid #ddd; text-align: left; }
        th { background-color: #2ecc71; color: white; }
        
        /* Expanded Row Styling */
        .details-row { display: none; background-color: #fcfcfc; }
        /* .details-box { padding: 15px 40px; border-left: 5px solid #f39c12; } */

        .info-table { width: 100%; border: none; margin: 0; }
        .info-table td { 
            border: none !important; 
            padding: 6px 0; 
            font-size: 0.95em; 
            vertical-align: top;
        }
        
        .info-table td.spacer { padding-left: 80px; }
        .label { font-weight: bold; color: #34495e; min-width: 140px; }
        
        .button-link { padding: 10px 15px; background: #2ecc71; color: white; text-decoration: none; border-radius: 5px; font-weight: bold; }
    </style>
</head>
<body>

<h2>Beneficiary Registry</h2>

<div class="search-container" style="margin-bottom: 20px;">
    <form method="GET">
        <input type="text" name="search" placeholder="Search name or sector..." value="<?php echo htmlspecialchars($search); ?>">
        <button type="submit">Search</button>
        <a href="view_profiles.php" style="margin-left: 10px;">Reset</a>
        <a href="index.php" style="margin-left:20px;">🏠 Home</a>
    </form>
</div>

<table>
    <tr>
        <th>Name</th> 
        <th>Sector</th>
        <th>Specific Details</th>
        <th style="width: 15%;">Actions</th>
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
                    <td>{$detail}</td>
                    <td class='action-btns'>
                        <button id='btn-$id' class='arrow-btn' onclick='toggleDetails($id)'>⌵</button>
                        <a href='edit_profile.php?id=$id' class='edit-btn'>Edit</a>
                        <a href='view_profiles.php?delete=$id' class='delete-btn' onclick='return confirm(\"Delete this record?\")'>Del</a>
                    </td>
                  </tr>";

            echo "<tr id='details-$id' class='details-row'>
                    <td colspan='4'>
                        <div class='details-box'>
                            <table class='info-table'>
                                <tr>
                                    <td class='label'>Age / Sex:</td><td>{$row['age']} / {$row['sex']}</td>
                                    <td class='label spacer'>Barangay:</td><td>{$row['barangay']}</td>
                                </tr>
                                <tr>
                                    <td class='label'>Birthdate:</td><td>{$row['birthdate']}</td>
                                    <td class='label spacer'>Contact No:</td><td>{$row['contact_no']}</td>
                                </tr>
                                <tr>
                                    <td class='label'>Civil Status:</td><td>{$row['civil_status']}</td>
                                    <td class='label spacer'>Occupation:</td><td>{$row['occupation']}</td>
                                </tr>
                                <tr>
                                    <td class='label'>Income Level:</td><td>{$row['income_level']}</td>
                                    <td class='label spacer'>Date Registered:</td><td>{$row['date_registered']}</td>
                                </tr>
                            </table>
                        </div>
                    </td>
                  </tr>";
        }
    } else {
        echo "<tr><td colspan='4' style='text-align:center;'>No records found</td></tr>";
    }
    ?>
</table>

<script>
function toggleDetails(id) {
    var row = document.getElementById('details-' + id);
    var btn = document.getElementById('btn-' + id);
    
    if (row.style.display === 'table-row') {
        row.style.display = 'none';
        btn.classList.remove('rotated');
    } else {
        row.style.display = 'table-row';
        btn.classList.add('rotated');
    }
}
</script>

<br><br>
<a href="add_profile.php" class="button-link">➕ Register New</a>
<a href="export_excel.php" class="button-link" style="background:#34495e; margin-left: 10px;">📥 Download Excel</a>

</body>
</html>