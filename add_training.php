<?php
include 'db_connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = $conn->real_escape_string($_POST['training_title']);
    $male = (int)$_POST['participants_male'];
    $female = (int)$_POST['participants_female'];
    $office = $conn->real_escape_string($_POST['office']); // The DB still expects 'office'
    $date = $conn->real_escape_string($_POST['date_conducted']);

    $sql = "INSERT INTO capacity_trainings (training_title, participants_male, participants_female, office, date_conducted)
            VALUES ('$title', '$male', '$female', '$office', '$date')";

    if ($conn->query($sql) === TRUE) {
        echo "<div style='text-align:center; color:green; padding:10px;'><b>New Training Record added successfully!</b></div>";
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Capacity Training</title>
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
        .autofill-btn { background-color: #34495e; color: white; border: none; padding: 12px; border-radius: 6px; cursor: pointer; flex: 1; }
    </style>
</head>
<body>
    <div class="form-container">
    <h2>Log Capacity Building / Training</h2>
    <a href="index.php" class="nav-link">🏠 Back to Home</a>
    
    <form method="POST" action="">
        <label>Training Title:</label>
        <select name="training_title" required>
            <option value="" disabled selected>Select Training</option>
            <option value="Gender Sensitivity Training">Gender Sensitivity Training</option>
            <option value="GAD Planning Workshop">GAD Planning Workshop</option>
            <option value="Gender Analysis Training">Gender Analysis Training</option>
            <option value="Other">Other (Custom)</option>
        </select>

        <label>Participants (Male):</label> 
        <input type="number" name="participants_male" min="0" required>
        
        <label>Participants (Female):</label> 
        <input type="number" name="participants_female" min="0" required>
        
        <label>Department/Office:</label>
        <select name="office" required>
            <option value="" disabled selected>Select Department/Office</option>
            <option value="Mayor's Office">Mayor's Office</option>
            <option value="Municipal/City Planning Office">Municipal/City Planning Office</option>
            <option value="Engineering Office">Engineering Office</option>
            <option value="Agriculture Office">Agriculture Office</option>
            <option value="Social Welfare Office">Social Welfare Office</option>
            <option value="Health Office">Health Office</option>
            <option value="Treasurer's Office">Treasurer's Office</option>
            <option value="Assessor's Office">Assessor's Office</option>
            <option value="Administrative Office">Administrative Office</option>
        </select>
        
        <label>Date Conducted:</label> 
        <input type="date" name="date_conducted" required>

        <div class="btn-group">
            <button type="button" class="autofill-btn" onclick="autofill()">Test Fill</button>
            <input type="submit" value="Save Training Record">
        </div>
    </form>
    </div>

    <script>
        function autofill() {
            document.getElementsByName('training_title')[0].value = "Gender Sensitivity Training";
            document.getElementsByName('participants_male')[0].value = "15";
            document.getElementsByName('participants_female')[0].value = "25";
            // Updated the autofill script to select a valid option from your new dropdown list
            document.getElementsByName('office')[0].value = "Health Office"; 
            document.getElementsByName('date_conducted')[0].value = new Date().toISOString().split('T')[0];
        }
    </script>
</body>
</html>