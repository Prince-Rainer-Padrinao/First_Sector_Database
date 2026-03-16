<?php
include 'db_connect.php';

// 1. Fetch existing record
if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $record = $conn->query("SELECT * FROM profiles WHERE id=$id")->fetch_assoc();
}

// 2. Handle Update
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = $_POST['id'];
    $sector = $_POST['sector'];
    $last_name = $_POST['last_name'];
    $first_name = $_POST['first_name'];
    $sex = $_POST['sex'];
    $age = $_POST['age'];
    $birthdate = $_POST['birthdate'];
    $civil_status = $_POST['civil_status'];
    $barangay = $_POST['barangay'];
    $contact_no = $_POST['contact_no'];
    $occupation = $_POST['occupation'];
    $income_level = $_POST['income_level'];
    $date_registered = $_POST['date_registered'];

    $disability_type = 'NA'; $youth_status = ''; $solo_parent_status = ''; 
    $women_status = ''; $toda_role = ''; $toda_safety = ''; $toda_livelihood = ''; 
    $farmer_status = ''; $fisherfolk_status = '';

    if ($sector == 'PWD') { $disability_type = $_POST['disability_type']; }
    if ($sector == 'Youth') { $youth_status = $_POST['youth_status']; }
    if ($sector == 'Solo Parent') { $solo_parent_status = $_POST['solo_parent_status']; }
    if ($sector == 'Women') { $women_status = $_POST['women_status']; }
    if ($sector == 'TODA Member') { 
        $toda_role = $_POST['toda_role']; 
        $toda_safety = $_POST['toda_safety']; 
        $toda_livelihood = $_POST['toda_livelihood']; 
    }
    if ($sector == 'Farmer') { $farmer_status = $_POST['farmer_status']; }
    if ($sector == 'Fisherfolk') { $fisherfolk_status = $_POST['fisherfolk_status']; }

    $sql = "UPDATE profiles SET 
            sector='$sector', last_name='$last_name', first_name='$first_name', sex='$sex', 
            age='$age', birthdate='$birthdate', civil_status='$civil_status', barangay='$barangay', 
            contact_no='$contact_no', occupation='$occupation', income_level='$income_level', 
            date_registered='$date_registered', disability_type='$disability_type', 
            youth_status='$youth_status', solo_parent_status='$solo_parent_status', 
            women_status='$women_status', toda_role='$toda_role', toda_safety='$toda_safety', 
            toda_livelihood='$toda_livelihood', farmer_status='$farmer_status', fisherfolk_status='$fisherfolk_status'
            WHERE id=$id";

    if ($conn->query($sql) === TRUE) {
        header("Location: view_profiles.php");
        exit();
    } else {
        echo "Error updating record: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Profile</title>
    <link rel="stylesheet" href="style.css">
</head>
<body onload="toggleFields()">
    <h2>Edit Beneficiary Record</h2>
    <form method="POST" action="">
        <input type="hidden" name="id" value="<?php echo $record['id']; ?>">
        
        <label>Sector:</label>
        <select name="sector" id="sector" onchange="toggleFields()" required>
            <?php 
            $sectors = ['PWD', 'Youth', 'Solo Parent', 'Women', 'Senior Citizen', 'TODA Member', 'Farmer', 'Fisherfolk'];
            foreach($sectors as $s) {
                $sel = ($record['sector'] == $s) ? 'selected' : '';
                echo "<option value='$s' $sel>$s</option>";
            }
            ?>
        </select><br><br>

        <div id="PWD_fields" class="sector-group" style="display:none;">
            <label>Disability Type:</label>
            <select name="disability_type">
                <?php
                $opts = ['NA', 'Physical Disability', 'Visual Disability', 'Hearing Disability', 'Intellectual Disability', 'Psychosocial Disability', 'Multiple Disability'];
                foreach($opts as $o) {
                    $sel = ($record['disability_type'] == $o) ? 'selected' : '';
                    echo "<option value='$o' $sel>$o</option>";
                }
                ?>
            </select><br><br>
        </div>

        <div id="Youth_fields" class="sector-group" style="display:none;">
            <label>Youth Status:</label>
            <select name="youth_status">
                <?php
                $opts = ['In School', 'Out of School Youth', 'Employed', 'Unemployed', 'Youth Leaders'];
                foreach($opts as $o) {
                    $sel = ($record['youth_status'] == $o) ? 'selected' : '';
                    echo "<option value='$o' $sel>$o</option>";
                }
                ?>
            </select><br><br>
        </div>

        <div id="Solo Parent_fields" class="sector-group" style="display:none;">
            <label>Solo Parent Category:</label>
            <select name="solo_parent_status">
                <?php
                $opts = ['Widow/Widower', 'Separated/Divorced', 'Unmarried Parent', 'Spouse Detained', 'Spouse Overseas'];
                foreach($opts as $o) {
                    $sel = ($record['solo_parent_status'] == $o) ? 'selected' : '';
                    echo "<option value='$o' $sel>$o</option>";
                }
                ?>
            </select><br><br>
        </div>

        <div id="Women_fields" class="sector-group" style="display:none;">
            <label>Women Category:</label>
            <select name="women_status">
                <?php
                $opts = ['Reproductive Age', 'Pregnant', 'Lactating', 'Heads of Household', 'Employed', 'Entrepreneurs', 'Leadership'];
                foreach($opts as $o) {
                    $sel = ($record['women_status'] == $o) ? 'selected' : '';
                    echo "<option value='$o' $sel>$o</option>";
                }
                ?>
            </select><br><br>
        </div>

        <div id="TODA Member_fields" class="sector-group" style="display:none;">
            <label>TODA Role:</label>
            <select name="toda_role">
                <option value="Driver" <?php if($record['toda_role']=='Driver') echo 'selected'; ?>>Tricycle Drivers</option>
                <option value="Operator" <?php if($record['toda_role']=='Operator') echo 'selected'; ?>>Operators</option>
                <option value="Driver-Operator" <?php if($record['toda_role']=='Driver-Operator') echo 'selected'; ?>>Driver-Operator</option>
            </select><br><br>
            <label>Attended Road Safety Training?</label>
            <select name="toda_safety">
                <option value="No" <?php if($record['toda_safety']=='No') echo 'selected'; ?>>No</option>
                <option value="Yes" <?php if($record['toda_safety']=='Yes') echo 'selected'; ?>>Yes</option>
            </select><br><br>
            <label>Received Livelihood Support?</label>
            <select name="toda_livelihood">
                <option value="No" <?php if($record['toda_livelihood']=='No') echo 'selected'; ?>>No</option>
                <option value="Yes" <?php if($record['toda_livelihood']=='Yes') echo 'selected'; ?>>Yes</option>
            </select><br><br>
        </div>

        <div id="Farmer_fields" class="sector-group" style="display:none;">
            <label>Farmer Category:</label>
            <select name="farmer_status">
                <?php
                $opts = ['Land Owner', 'Tenant', 'Farm Worker', 'Organic', 'Association Member'];
                foreach($opts as $o) {
                    $sel = ($record['farmer_status'] == $o) ? 'selected' : '';
                    echo "<option value='$o' $sel>$o</option>";
                }
                ?>
            </select><br><br>
        </div>

        <div id="Fisherfolk_fields" class="sector-group" style="display:none;">
            <label>Fisherfolk Category:</label>
            <select name="fisherfolk_status">
                <?php
                $opts = ['Boat Owner', 'Fisher', 'Fish Vendor', 'Fish Processor', 'Organization Member'];
                foreach($opts as $o) {
                    $sel = ($record['fisherfolk_status'] == $o) ? 'selected' : '';
                    echo "<option value='$o' $sel>$o</option>";
                }
                ?>
            </select><br><br>
        </div>

        <label>Last Name:</label> <input type="text" name="last_name" value="<?php echo $record['last_name']; ?>" required><br><br>
        <label>First Name:</label> <input type="text" name="first_name" value="<?php echo $record['first_name']; ?>" required><br><br>
        <label>Sex:</label>
        <select name="sex" required>
            <option value="M" <?php if($record['sex'] == 'M') echo 'selected'; ?>>Male</option>
            <option value="F" <?php if($record['sex'] == 'F') echo 'selected'; ?>>Female</option>
        </select><br><br>
        <label>Age:</label> <input type="number" name="age" value="<?php echo $record['age']; ?>"><br><br>
        <label>Birthdate:</label> <input type="date" name="birthdate" value="<?php echo $record['birthdate']; ?>"><br><br>
        <label>Civil Status:</label> <input type="text" name="civil_status" value="<?php echo $record['civil_status']; ?>"><br><br>
        <label>Barangay:</label> <input type="text" name="barangay" value="<?php echo $record['barangay']; ?>"><br><br>
        <label>Contact No.:</label> <input type="text" name="contact_no" value="<?php echo $record['contact_no']; ?>"><br><br>
        <label>Occupation:</label> <input type="text" name="occupation" value="<?php echo $record['occupation']; ?>"><br><br>
        <label>Income Level:</label> <input type="text" name="income_level" value="<?php echo $record['income_level']; ?>"><br><br>
        <label>Date Registered:</label> <input type="date" name="date_registered" value="<?php echo $record['date_registered']; ?>"><br><br>

        <input type="submit" value="Update Profile">
        <br><br>
        <a href="view_profiles.php">Cancel & Go Back</a>
    </form>

    <script>
    function toggleFields() {
        let groups = document.getElementsByClassName('sector-group');
        for (let i = 0; i < groups.length; i++) {
            groups[i].style.display = 'none';
        }
        let sector = document.getElementById('sector').value;
        let activeGroup = document.getElementById(sector + '_fields');
        if (activeGroup) {
            activeGroup.style.display = 'block';
        }
    }
    </script>
</body>
</html>