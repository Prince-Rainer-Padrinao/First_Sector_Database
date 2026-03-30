<?php
include 'db_connect.php';

// 1. Fetch existing record
if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $record = $conn->query("SELECT * FROM lgu_employees WHERE id=$id")->fetch_assoc();
}

// 2. Handle Update
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = intval($_POST['id']);
    $emp_id = $conn->real_escape_string($_POST['employee_id']);
    $last_name = $conn->real_escape_string($_POST['last_name']);
    $first_name = $conn->real_escape_string($_POST['first_name']);
    $sex = $conn->real_escape_string($_POST['sex']);
    $age = $conn->real_escape_string($_POST['age']);
    $civil_status = $conn->real_escape_string($_POST['civil_status']);
    $department = $conn->real_escape_string($_POST['department']);
    $position = $conn->real_escape_string($_POST['position_title']);
    $emp_status = $conn->real_escape_string($_POST['employment_status']);
    $salary_grade = $conn->real_escape_string($_POST['salary_grade']);
    $years = $conn->real_escape_string($_POST['years_in_service']);
    $leadership = $conn->real_escape_string($_POST['is_leadership_position']);

    $sql = "UPDATE lgu_employees SET 
            employee_id='$emp_id', last_name='$last_name', first_name='$first_name', sex='$sex', 
            age='$age', civil_status='$civil_status', department='$department', position_title='$position', 
            employment_status='$emp_status', salary_grade='$salary_grade', years_in_service='$years', 
            is_leadership_position='$leadership'
            WHERE id=$id";

    if ($conn->query($sql) === TRUE) {
        header("Location: view_lgu.php");
        exit();
    } else {
        echo "Error updating record: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit LGU Employee</title>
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
    <h2>Edit LGU Employee</h2>
    <form method="POST" action="">
        <input type="hidden" name="id" value="<?php echo $record['id']; ?>">
        
        <label>Employee ID:</label> <input type="text" name="employee_id" value="<?php echo $record['employee_id']; ?>" required><br><br>
        <label>Last Name:</label> <input type="text" name="last_name" value="<?php echo $record['last_name']; ?>" required><br><br>
        <label>First Name:</label> <input type="text" name="first_name" value="<?php echo $record['first_name']; ?>" required><br><br>
        
        <label>Sex:</label>
        <select name="sex" required>
            <option value="Male" <?php if($record['sex'] == 'Male') echo 'selected'; ?>>Male</option>
            <option value="Female" <?php if($record['sex'] == 'Female') echo 'selected'; ?>>Female</option>
        </select><br><br>
        
        <label>Age:</label> <input type="number" name="age" value="<?php echo $record['age']; ?>"><br><br>
        <label>Civil Status:</label> <input type="text" name="civil_status" value="<?php echo $record['civil_status']; ?>"><br><br>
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
        <label>Position Title:</label> <input type="text" name="position_title" value="<?php echo $record['position_title']; ?>" required><br><br>

        <label>Employment Status:</label>
        <select name="employment_status" required>
            <?php 
            $statuses = ['Permanent', 'Contractual', 'Job Order', 'Casual'];
            foreach($statuses as $s) {
                $sel = ($record['employment_status'] == $s) ? 'selected' : '';
                echo "<option value='$s' $sel>$s</option>";
            }
            ?>
        </select><br><br>

        <label>Salary Grade:</label>
        <select name="salary_grade" required>
            <?php 
            $grades = ['SG 1-10', 'SG 11-15', 'SG 16-20', 'SG 21-24', 'SG 25+'];
            foreach($grades as $g) {
                $sel = ($record['salary_grade'] == $g) ? 'selected' : '';
                echo "<option value='$g' $sel>$g</option>";
            }
            ?>
        </select><br><br>

        <label>Years in Service:</label> <input type="number" name="years_in_service" value="<?php echo $record['years_in_service']; ?>"><br><br>

        <label>Leadership Position?:</label>
        <select name="is_leadership_position">
            <?php 
            $leaders = ['No', 'Department Heads', 'Division Chiefs', 'Supervisors'];
            foreach($leaders as $l) {
                $sel = ($record['is_leadership_position'] == $l) ? 'selected' : '';
                $label = ($l == 'No') ? 'No / N/A' : $l;
                echo "<option value='$l' $sel>$label</option>";
            }
            ?>
        </select><br><br>

        <input type="submit" value="Update Employee">
        <br><br>
        <a href="view_lgu.php">Cancel & Go Back</a>
    </form>
    </div>
</body>
</html>