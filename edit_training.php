<?php
include 'db_connect.php';

// 1. Fetch existing record
if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $record = $conn->query("SELECT * FROM capacity_trainings WHERE id=$id")->fetch_assoc();
}

// 2. Handle Update
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = intval($_POST['id']);
    $title = $conn->real_escape_string($_POST['training_title']);
    $male = (int)$_POST['participants_male'];
    $female = (int)$_POST['participants_female'];
    $office = $conn->real_escape_string($_POST['office']);
    $date = $conn->real_escape_string($_POST['date_conducted']);

    $sql = "UPDATE capacity_trainings SET 
            training_title='$title', participants_male='$male', participants_female='$female', 
            office='$office', date_conducted='$date'
            WHERE id=$id";

    if ($conn->query($sql) === TRUE) {
        header("Location: view_training.php");
        exit();
    } else {
        echo "Error updating record: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Capacity Training</title>
    <link rel="stylesheet" href="style.css">
    <style>
        body { background-color: #f4f7f6; font-family: sans-serif; }
        .form-container {
            max-width: 600px;
            margin: 30px auto;
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.08);
        }
        h2 { text-align: center; color: #2c3e50; margin-bottom: 10px; }
        .nav-link { text-align: center; display: block; margin-bottom: 20px; text-decoration: none; color: #3498db; }
        
        label { display: block; margin-bottom: 8px; font-weight: bold; color: #34495e; }
        input[type="text"], input[type="number"], input[type="date"], select {
            width: 100%;
            padding: 10px;
            margin-bottom: 20px;
            border: 1px solid #ccc;
            border-radius: 6px;
            box-sizing: border-box;
        }
        .btn-group { display: flex; gap: 10px; }
        input[type="submit"] { background-color: #2ecc71; color: white; border: none; padding: 12px 20px; border-radius: 6px; cursor: pointer; font-weight: bold; flex: 2; }
        input[type="submit"]:hover { background-color: #27ae60; }
        .cancel-btn { background-color: #e74c3c; color: white; border: none; padding: 12px; border-radius: 6px; cursor: pointer; flex: 1; text-align: center; text-decoration: none; font-weight: bold; }
        .cancel-btn:hover { background-color: #c0392b; }
    </style>
</head>
<body>
    <div class="form-container">
        <h2>Edit Capacity Training Log</h2>
        <a href="view_training.php" class="nav-link">🔙 Back to Training List</a>
        
        <form method="POST" action="">
            <input type="hidden" name="id" value="<?php echo $record['id']; ?>">
            
            <label>Training Title:</label>
            <select name="training_title" required>
                <?php 
                $titles = ['Gender Sensitivity Training', 'GAD Planning Workshop', 'Gender Analysis Training', 'Other'];
                foreach($titles as $t) {
                    $sel = ($record['training_title'] == $t) ? 'selected' : '';
                    echo "<option value='$t' $sel>$t</option>";
                }
                ?>
            </select>

            <label>Participants (Male):</label> 
            <input type="number" name="participants_male" min="0" value="<?php echo $record['participants_male']; ?>" required>
            
            <label>Participants (Female):</label> 
            <input type="number" name="participants_female" min="0" value="<?php echo $record['participants_female']; ?>" required>
            
            <label>Department/Office:</label>
            <select name="office" required>
                <?php 
                $offices = [
                    "Mayor's Office", "Municipal/City Planning Office", "Engineering Office", 
                    "Agriculture Office", "Social Welfare Office", "Health Office", 
                    "Treasurer's Office", "Assessor's Office", "Administrative Office"
                ];
                foreach($offices as $o) {
                    $sel = ($record['office'] == $o) ? 'selected' : '';
                    // We use htmlspecialchars in case of apostrophes like "Mayor's Office"
                    echo "<option value=\"" . htmlspecialchars($o) . "\" $sel>$o</option>";
                }
                ?>
            </select>
            
            <label>Date Conducted:</label> 
            <input type="date" name="date_conducted" value="<?php echo $record['date_conducted']; ?>" required>

            <div class="btn-group">
                <a href="view_training.php" class="cancel-btn">Cancel</a>
                <input type="submit" value="Update Record">
            </div>
        </form>
    </div>
</body>
</html>