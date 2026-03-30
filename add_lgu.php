<?php
include 'db_connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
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

    $sql = "INSERT INTO lgu_employees (employee_id, last_name, first_name, sex, age, civil_status, department, position_title, employment_status, salary_grade, years_in_service, is_leadership_position)
            VALUES ('$emp_id', '$last_name', '$first_name', '$sex', '$age', '$civil_status', '$department', '$position', '$emp_status', '$salary_grade', '$years', '$leadership')";

    if ($conn->query($sql) === TRUE) {
        echo "<div style='text-align:center; color:green; padding:10px;'><b>New LGU Employee registered successfully!</b></div>";
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add LGU Employee</title>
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
    <h2>Register LGU Employee</h2>
    <a href="index.php" class="nav-link">🏠 Back to Home</a>
    
    <form method="POST" action="">
        <label>Employee ID:</label> <input type="text" name="employee_id" placeholder="e.g., EMP-001" required>
        <label>Last Name:</label> <input type="text" name="last_name" required>
        <label>First Name:</label> <input type="text" name="first_name" required>
        
        <label>Sex:</label>
        <select name="sex" required>
            <option value="" disabled selected>Select</option>
            <option value="Male">Male</option>
            <option value="Female">Female</option>
        </select>
        
        <label>Age:</label> <input type="number" name="age">
        <label>Civil Status:</label> <input type="text" name="civil_status">
        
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
        </select>

        <label>Position Title:</label> <input type="text" name="position_title" required>

        <label>Employment Status:</label>
        <select name="employment_status" required>
            <option value="" disabled selected>Select Status</option>
            <option value="Permanent">Permanent</option>
            <option value="Contractual">Contractual</option>
            <option value="Job Order">Job Order</option>
            <option value="Casual">Casual</option>
        </select>

        <label>Salary Grade:</label>
        <select name="salary_grade" required>
            <option value="" disabled selected>Select SG</option>
            <option value="SG 1-10">SG 1-10</option>
            <option value="SG 11-15">SG 11-15</option>
            <option value="SG 16-20">SG 16-20</option>
            <option value="SG 21-24">SG 21-24</option>
            <option value="SG 25+">SG 25+</option>
        </select>

        <label>Years in Service:</label> <input type="number" name="years_in_service">

        <label>Leadership Position</label>
        <select name="is_leadership_position">
            <option value="No">No / N/A</option>
            <option value="Department Heads">Department Head</option>
            <option value="Division Chiefs">Division Chief</option>
            <option value="Supervisors">Supervisor</option>
        </select>

        <div class="btn-group">
            <button type="button" class="autofill-btn" onclick="autofill()">Test Fill</button>
            <input type="submit" value="Save Employee">
        </div>
    </form>
    </div>

    <script>
        function autofill() {
            document.getElementsByName('employee_id')[0].value = "EMP-001";
            document.getElementsByName('last_name')[0].value = "Dela Cruz";
            document.getElementsByName('first_name')[0].value = "Juan";
            document.getElementsByName('sex')[0].value = "Male";
            document.getElementsByName('age')[0].value = "38";
            document.getElementsByName('civil_status')[0].value = "Married";
            document.getElementsByName('department')[0].value = "Engineering Office";
            document.getElementsByName('position_title')[0].value = "Engineer II";
            document.getElementsByName('employment_status')[0].value = "Permanent";
            document.getElementsByName('salary_grade')[0].value = "SG 16-20";
            document.getElementsByName('years_in_service')[0].value = "10";
            document.getElementsByName('is_leadership_position')[0].value = "Supervisors";
        }
    </script>
</body>
</html>