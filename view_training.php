<?php
include 'db_connect.php';

// Handle Delete Logic
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $conn->query("DELETE FROM capacity_trainings WHERE id=$id");
    header("Location: view_training.php");
    exit();
}

// Handle Search
$search = isset($_GET['search']) ? $conn->real_escape_string($_GET['search']) : '';
$sql = "SELECT * FROM capacity_trainings WHERE 
        training_title LIKE '%$search%' OR 
        office LIKE '%$search%' 
        ORDER BY date_conducted DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>View Capacity Trainings</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .action-btns a { margin-right: 10px; font-size: 0.85em; text-decoration: none; padding: 5px 10px; background: #3498db; color: white; border-radius: 4px; display: inline-block; margin-bottom: 5px; }
        .action-btns .delete-btn { background: #e74c3c; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; font-size: 0.95em; }
        th, td { padding: 10px; border: 1px solid #ddd; text-align: left; }
        th { background-color: #2ecc71; }
        .center-text { text-align: center; }
    </style>
</head>
<body>
    <h2>Capacity Building & Training Logs</h2>

    <div class="search-container" style="margin-bottom: 20px;">
        <form method="GET">
            <input type="text" name="search" placeholder="Search title or office..." value="<?php echo htmlspecialchars($search); ?>">
            <button type="submit">Search</button>
            <a href="view_training.php" style="margin-left: 10px;">Reset</a>
            <a href="index.php" style="margin-left:20px;">🏠 Home</a>
        </form>
    </div>

    <table>
        <tr>
            <th>Training Title</th>
            <th class="center-text">Male</th>
            <th class="center-text">Female</th>
            <th class="center-text">Total</th>
            <th>Office / Department</th>
            <th>Date Conducted</th>
            <th>Actions</th>
        </tr>
        <?php
        if ($result && $result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
                $total = $row['participants_male'] + $row['participants_female'];
                echo "<tr>
                        <td><b>{$row['training_title']}</b></td>
                        <td class='center-text'>{$row['participants_male']}</td>
                        <td class='center-text'>{$row['participants_female']}</td>
                        <td class='center-text'><b>$total</b></td>
                        <td>{$row['office']}</td>
                        <td>{$row['date_conducted']}</td>
                        <td class='action-btns'>
                            <a href='edit_training.php?id={$row['id']}'>Edit</a>
                            <a href='view_training.php?delete={$row['id']}' class='delete-btn' onclick='return confirm(\"Delete this training log?\")'>Del</a>
                        </td>
                      </tr>";
            }
        } else {
            echo "<tr><td colspan='7' class='center-text'>No training records found</td></tr>";
        }
        ?>
    </table>
</body>
</html>