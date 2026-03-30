<?php
include 'db_connect.php';

// 1. Fetch existing record
if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $record = $conn->query("SELECT * FROM gfps_members WHERE id=$id")->fetch_assoc();
}

// 2. Handle Update
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = intval($_POST['id']);
    $gfps_id = $conn->real_escape_string($_POST['gfps_id']);
    $last_name = $conn->real_escape_string($_POST['last_name']);
    $first_name = $conn->real_escape_string($_POST['first_name']);
    $sex = $conn->real_escape_string($_POST['sex']);
    $age = $conn->real_escape_string($_POST['age']);
    $department = $conn->real_escape_string($_POST['department']);
    $position = $conn->real_escape_string($_POST['position']);
    $gfps_role = $conn->real_escape_string($_POST['gfps_role']);
    $contact_number = $conn->real_escape_string($_POST['contact_number']);
    $email = $conn->real_escape_string($_POST['email']);
    $date_designated = $conn->real_escape_string($_POST['date_designated']);

    $sql = "UPDATE gfps_members SET 
            gfps_id='$gfps_id', last_name='$last_name', first_name='$first_name', sex='$sex', 
            age='$age', department='$department', position='$position', gfps_role='$gfps_role', 
            contact_number='$contact_number', email='$email', date_designated='$date_designated'
            WHERE id=$id";

    if ($conn->query($sql) === TRUE) {
        header("Location: view_gfps.php");
        exit();
    } else {
        echo "Error updating record: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit GFPS Member</title>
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
    <h2>Edit GFPS Member</h2>
    <form method="POST" action="">
        <input type="hidden" name="id" value="<?php echo $record['id']; ?>">
        
        <label>GFPS ID:</label> <input type="text" name="gfps_id" value="<?php echo $record['gfps_id']; ?>" required><br><br>
        <label>Last Name:</label> <input type="text" name="last_name" value="<?php echo $record['last_name']; ?>" required><br><br>
        <label>First Name:</label> <input type="text" name="first_name" value="<?php echo $record['first_name']; ?>" required><br><br>
        
        <label>Sex:</label>
        <select name="sex" required>
            <option value="Male" <?php if($record['sex'] == 'Male') echo 'selected'; ?>>Male</option>
            <option value="Female" <?php if($record['sex'] == 'Female') echo 'selected'; ?>>Female</option>
        </select><br><br>
        
        <label>Age:</label> <input type="number" name="age" value="<?php echo $record['age']; ?>"><br><br>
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
        <label>Position:</label> <input type="text" name="position" value="<?php echo $record['position']; ?>" required><br><br>
        
        <label>GFPS Role:</label>
        <select name="gfps_role" required>
            <?php 
            $roles = ['Executive Committee Chairperson', 'Executive Committee Co-Chair', 'Technical Working Group Head', 'TWG Member', 'Secretariat'];
            foreach($roles as $r) {
                $sel = ($record['gfps_role'] == $r) ? 'selected' : '';
                echo "<option value='$r' $sel>$r</option>";
            }
            ?>
        </select><br><br>

        <label>Contact Number:</label> <input type="text" name="contact_number" value="<?php echo $record['contact_number']; ?>"><br><br>
        <label>Email:</label> <input type="email" name="email" value="<?php echo $record['email']; ?>"><br><br>
        <label>Date Designated:</label> <input type="date" name="date_designated" value="<?php echo $record['date_designated']; ?>"><br><br>

        <input type="submit" value="Update Member">
        <br><br>
        <a href="view_gfps.php">Cancel & Go Back</a>
    </form>
    </div>
</body>
</html>