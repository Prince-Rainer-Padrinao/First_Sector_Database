<?php
include 'db_connect.php';

// Handle Delete Logic
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $conn->query("DELETE FROM gfps_members WHERE id=$id");
    header("Location: view_gfps.php");
    exit();
}

// Handle Search
$search = isset($_GET['search']) ? $conn->real_escape_string($_GET['search']) : '';
$sql = "SELECT * FROM gfps_members WHERE first_name LIKE '%$search%' OR last_name LIKE '%$search%' OR gfps_role LIKE '%$search%' ORDER BY id DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>View GFPS Members</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .action-btns { display: flex; align-items: center; gap: 5px; }
        .action-btns a, .action-btns button { 
            font-size: 0.85em; text-decoration: none; 
            padding: 5px 10px; border-radius: 4px; border: none; cursor: pointer;
            display: inline-block;
        }
        .edit-btn { background: #3498db; color: white; }
        .delete-btn { background: #e74c3c; color: white; }
        
        /* Minimalist Arrow Button */
        .arrow-btn { 
            background:  color: white; font-weight: bold; 
            transition: transform 0.2s; width: 35px; height: 30px;
        }
        .rotated { transform: rotate(180deg); }
        
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; text-align: left; padding: 12px; }
        th { background-color: #2ecc71; color: white; }
        
        /* Expanded Row Styling */
        .details-row { display: none; background-color: #fcfcfc; }
        /* .details-box { padding: 15px 40px; border-left: 5px solid #f39c12; } */

        /* Nested table for alignment */
        .info-table { width: 100%; border: none; margin: 0; }
        .info-table td { 
            border: none !important; 
            padding: 8px 0; 
            font-size: 0.95em; 
            vertical-align: top;
        }
        
        /* This creates the gap between columns */
        .info-table td.spacer {
            padding-left: 80px; 
        }

        .label { font-weight: bold; color: #34495e; min-width: 140px; }
    </style>
</head>
<body>
    <h2>GFPS Members Registry</h2>

    <div class="search-container" style="margin-bottom: 20px;">
        <form method="GET">
            <input type="text" name="search" placeholder="Search name or role..." value="<?php echo htmlspecialchars($search); ?>">
            <button type="submit">Search</button>
            <a href="view_gfps.php" style="margin-left: 10px;">Reset</a>
            <a href="index.php" style="margin-left:20px;">🏠 Home</a>
        </form>
    </div>

    <table>
        <tr>
            <th style="width: 10%;">ID</th>
            <th>Name</th>
            <th>Office</th>
            <th>Role</th>
            <th style="width: 15%;">Actions</th>
        </tr>
        <?php
        if ($result && $result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
                echo "<tr>
                        <td>{$row['gfps_id']}</td>
                        <td><b>{$row['last_name']}, {$row['first_name']}</b></td>
                        <td>{$row['department']}</td>
                        <td>{$row['gfps_role']}</td>
                        <td class='action-btns'>
                            <button id='btn-{$row['id']}' class='arrow-btn' onclick='toggleDetails({$row['id']})'>⌵</button>
                            <a href='edit_gfps.php?id={$row['id']}' class='edit-btn'>Edit</a>
                            <a href='view_gfps.php?delete={$row['id']}' class='delete-btn' onclick='return confirm(\"Delete record?\")'>Del</a>
                        </td>
                      </tr>";
                
                echo "<tr id='details-{$row['id']}' class='details-row'>
                        <td colspan='5'>
                            <div class='details-box'>
                                <table class='info-table'>
                                    <tr>
                                        <td class='label'>Position:</td><td>{$row['position']}</td>
                                        <td class='label spacer'>Contact Number:</td><td>{$row['contact_number']}</td>
                                    </tr>
                                    <tr>
                                        <td class='label'>Sex:</td><td>{$row['sex']}</td>
                                        <td class='label spacer'>Email:</td><td>{$row['email']}</td>
                                    </tr>
                                    <tr>
                                        <td class='label'>Age:</td><td>{$row['age']}</td>
                                        <td class='label spacer'>Date Designated:</td><td>{$row['date_designated']}</td>
                                    </tr>
                                </table>
                            </div>
                        </td>
                      </tr>";
            }
        } else {
            echo "<tr><td colspan='5' style='text-align:center;'>No records found</td></tr>";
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
</body>
</html>