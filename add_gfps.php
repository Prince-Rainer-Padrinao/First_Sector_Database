<?php
include 'db_connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // We add real_escape_string to fix apostrophes and secure the form
    $gfps_id = $conn->real_escape_string($_POST['gfps_id']);
    $last_name = $conn->real_escape_string($_POST['last_name']);
    $first_name = $conn->real_escape_string($_POST['first_name']);
    $sex = $conn->real_escape_string($_POST['sex']);
    $age = $conn->real_escape_string($_POST['age']);
    $department = $conn->real_escape_string($_POST['department']); // This fixes "Mayor's Office"
    $position = $conn->real_escape_string($_POST['position']);
    $gfps_role = $conn->real_escape_string($_POST['gfps_role']);
    $contact_number = $conn->real_escape_string($_POST['contact_number']);
    $email = $conn->real_escape_string($_POST['email']);
    $date_designated = $conn->real_escape_string($_POST['date_designated']);

    $sql = "INSERT INTO gfps_members (gfps_id, last_name, first_name, sex, age, department, position, gfps_role, contact_number, email, date_designated)
            VALUES ('$gfps_id', '$last_name', '$first_name', '$sex', '$age', '$department', '$position', '$gfps_role', '$contact_number', '$email', '$date_designated')";

    if ($conn->query($sql) === TRUE) {
        echo "<b>New GFPS Member registered successfully!</b><br><br>";
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add GFPS Member</title>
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
            box-sizing: border-box; /* Crucial for width alignment */
        }
        .btn-group { display: flex; gap: 10px; }
        input[type="submit"] { background-color: #2ecc71; color: white; border: none; padding: 12px 20px; border-radius: 6px; cursor: pointer; font-weight: bold; flex: 2; }
        input[type="submit"]:hover { background-color: #27ae60; }
        .autofill-btn { background-color: #34495e; color: white; border: none; padding: 12px; border-radius: 6px; cursor: pointer; flex: 1; }
    </style>
</head>
<body>
    <div class="form-container">
    <h2>Register GFPS Member</h2>
    <br><a href="index.php" class="back-link">🏠 Back to Home</a>
    
    <form method="POST" action="">
        <label>GFPS ID:</label> <input type="text" name="gfps_id" placeholder="e.g., GFPS-001" required><br><br>
        <label>Last Name:</label> <input type="text" name="last_name" required><br><br>
        <label>First Name:</label> <input type="text" name="first_name" required><br><br>
        
        <label>Sex:</label>
        <select name="sex" required>
            <option value="" disabled selected>Select</option>
            <option value="Male">Male</option>
            <option value="Female">Female</option>
        </select><br><br>
        
        <label>Age:</label> <input type="number" name="age"><br><br>
        <label>Department/Office:</label>
        <select name="department" required>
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
        </select><br><br>
        <label>Position:</label> <input type="text" name="position" required><br><br>
        
        <label>GFPS Role:</label>
        <select name="gfps_role" required>
            <option value="" disabled selected>Select Role</option>
            <option value="Executive Committee Chairperson">Executive Committee Chairperson</option>
            <option value="Executive Committee Co-Chair">Executive Committee Co-Chair</option>
            <option value="Technical Working Group Head">Technical Working Group Head</option>
            <option value="TWG Member">TWG Member</option>
            <option value="Secretariat">Secretariat</option>
        </select><br><br>

        <label>Contact Number:</label> <input type="text" name="contact_number"><br><br>
        <label>Email:</label> <input type="email" name="email"><br><br>
        <label>Date Designated:</label> <input type="date" name="date_designated"><br><br>

        <button type="button" onclick="autofill()">Autofill (Test)</button>
        <input type="submit" value="Save Member">
    </form>
    </div>

    <script>
        function autofill() {
            document.getElementsByName('gfps_id')[0].value = "GFPS-001";
            document.getElementsByName('last_name')[0].value = "Santos";
            document.getElementsByName('first_name')[0].value = "Maria";
            document.getElementsByName('sex')[0].value = "Female";
            document.getElementsByName('age')[0].value = "42";
            document.getElementsByName('department')[0].value = "Mayor's Office";
            document.getElementsByName('position')[0].value = "Administrative Officer";
            document.getElementsByName('gfps_role')[0].value = "Executive Committee Chairperson";
            document.getElementsByName('contact_number')[0].value = "09171234567";
            document.getElementsByName('email')[0].value = "maria@email.com";
            document.getElementsByName('date_designated')[0].value = new Date().toISOString().split('T')[0];
        }
    </script>
</body>
</html>