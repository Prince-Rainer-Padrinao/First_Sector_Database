<?php
include 'db_connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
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

    $disability_type = 'NA';
    $youth_status = '';
    $solo_parent_status = '';
    $women_status = '';
    $toda_role = '';
    $toda_safety = '';
    $toda_livelihood = '';
    $farmer_status = '';
    $fisherfolk_status = '';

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

    $sql = "INSERT INTO profiles (sector, last_name, first_name, sex, age, birthdate, civil_status, barangay, contact_no, disability_type, occupation, income_level, date_registered, youth_status, solo_parent_status, women_status, toda_role, toda_safety, toda_livelihood, farmer_status, fisherfolk_status)
            VALUES ('$sector', '$last_name', '$first_name', '$sex', '$age', '$birthdate', '$civil_status', '$barangay', '$contact_no', '$disability_type', '$occupation', '$income_level', '$date_registered', '$youth_status', '$solo_parent_status', '$women_status', '$toda_role', '$toda_safety', '$toda_livelihood', '$farmer_status', '$fisherfolk_status')";

    if ($conn->query($sql) === TRUE) {
        echo "<b>New record created successfully!</b><br><br>";
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Beneficiary</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h2>Register New Beneficiary</h2>
    <br><a href="index.php">🏠 Back to Dashboard</a>
    <form method="POST" action="">
        <label>Sector:</label>
        <select name="sector" id="sector" onchange="toggleFields()" required>
            <option value="" disabled selected>Select Sector</option>
            <option value="PWD">PWD</option>
            <option value="Youth">Youth</option>
            <option value="Solo Parent">Solo Parent</option>
            <option value="Women">Women</option>
            <option value="Senior Citizen">Senior Citizen</option>
            <option value="TODA Member">TODA Member</option>
            <option value="Farmer">Farmer</option>
            <option value="Fisherfolk">Fisherfolk</option>
        </select><br><br>

        <div id="PWD_fields" class="sector-group" style="display:none;">
            <label>Disability Type:</label>
            <select name="disability_type">
                <option value="NA">NA</option>
                <option value="Physical Disability">Physical Disability</option>
                <option value="Visual Disability">Visual Disability</option>
                <option value="Hearing Disability">Hearing Disability</option>
                <option value="Intellectual Disability">Intellectual Disability</option>
                <option value="Psychosocial Disability">Psychosocial Disability</option>
                <option value="Multiple Disability">Multiple Disability</option>
            </select><br><br>
        </div>

        <div id="Youth_fields" class="sector-group" style="display:none;">
            <label>Youth Status:</label>
            <select name="youth_status">
                <option value="In School">In School</option>
                <option value="Out of School Youth">Out of School Youth</option>
                <option value="Employed">Employed</option>
                <option value="Unemployed">Unemployed</option>
                <option value="Youth Leaders">Youth Leaders</option>
            </select><br><br>
        </div>

        <div id="Solo Parent_fields" class="sector-group" style="display:none;">
            <label>Solo Parent Category:</label>
            <select name="solo_parent_status">
                <option value="Widow/Widower">Widow/ Widower</option>
                <option value="Separated/Divorced">Separated / Divorced</option>
                <option value="Unmarried Parent">Unmarried Parent</option>
                <option value="Spouse Detained">Spouse Detained</option>
                <option value="Spouse Overseas">Spouse overseas</option>
            </select><br><br>
        </div>

        <div id="Women_fields" class="sector-group" style="display:none;">
            <label>Women Category:</label>
            <select name="women_status">
                <option value="Reproductive Age">Women of Reproductive Age (15-49)</option>
                <option value="Pregnant">Pregnant Women</option>
                <option value="Lactating">Lactating Mothers</option>
                <option value="Heads of Household">Women Heads of Household</option>
                <option value="Employed">Women Employed</option>
                <option value="Entrepreneurs">Women Entrepreneurs</option>
                <option value="Leadership">Women in Leadership Positions</option>
            </select><br><br>
        </div>

        <div id="TODA Member_fields" class="sector-group" style="display:none;">
            <label>TODA Role:</label>
            <select name="toda_role">
                <option value="Driver">Tricycle Drivers</option>
                <option value="Operator">Operators</option>
                <option value="Driver-Operator">Driver-Operator</option>
            </select><br><br>
            <label>Attended Road Safety Training?</label>
            <select name="toda_safety"><option value="No">No</option><option value="Yes">Yes</option></select><br><br>
            <label>Received Livelihood Support?</label>
            <select name="toda_livelihood"><option value="No">No</option><option value="Yes">Yes</option></select><br><br>
        </div>

        <div id="Farmer_fields" class="sector-group" style="display:none;">
            <label>Farmer Category:</label>
            <select name="farmer_status">
                <option value="Land Owner">Land Owners</option>
                <option value="Tenant">Tenant Farmers</option>
                <option value="Farm Worker">Farm Workers</option>
                <option value="Organic">Organic Farmers</option>
                <option value="Association Member">Members of Farmer Association</option>
            </select><br><br>
        </div>

        <div id="Fisherfolk_fields" class="sector-group" style="display:none;">
            <label>Fisherfolk Category:</label>
            <select name="fisherfolk_status">
                <option value="Boat Owner">Boat Owners</option>
                <option value="Fisher">Fishers</option>
                <option value="Fish Vendor">Fish Vendors</option>
                <option value="Fish Processor">Fish Processors</option>
                <option value="Organization Member">Members of Fisherfolk Organization</option>
            </select><br><br>
        </div>

        <label>Last Name:</label> <input type="text" name="last_name" required><br><br>
        <label>First Name:</label> <input type="text" name="first_name" required><br><br>
        <label>Sex:</label>
        <select name="sex" required>
            <option value="" disabled selected>Select</option>
            <option value="M">Male</option>
            <option value="F">Female</option>
        </select><br><br>
        <label>Age:</label> <input type="number" name="age"><br><br>
        <label>Birthdate:</label> <input type="date" name="birthdate"><br><br>
        <label>Civil Status:</label> <input type="text" name="civil_status"><br><br>
        <label>Barangay:</label> <input type="text" name="barangay"><br><br>
        <label>Contact No.:</label> <input type="text" name="contact_no"><br><br>
        <label>Occupation:</label> <input type="text" name="occupation"><br><br>
        
        <label>Income Level:</label>
        <select name="income_level">
            <option value="below 10k">below 10k</option>
            <option value="11k-20k">11k-20k</option>
            <option value="21k-30k">21k-30k</option>
            <option value="31k-40k">31k-40k</option>
            <option value="41k-50k">41k-50k</option>
            <option value="50k-100k">50k-100k</option>
            <option value="100k above">100k above</option>
        </select><br><br>
        
        <label>Date Registered:</label> <input type="date" name="date_registered"><br><br>

        <button type="button" onclick="autofill()">Autofill (Test)</button>
        <input type="submit" value="Save Profile">
    </form>

    <script>
        function autofill() {
            // Basic Details
            document.getElementsByName('last_name')[0].value = "Dela Cruz";
            document.getElementsByName('first_name')[0].value = "Juan";
            document.getElementsByName('sex')[0].value = "M";
            document.getElementsByName('age')[0].value = "25";
            document.getElementsByName('birthdate')[0].value = "2001-01-01";
            document.getElementsByName('civil_status')[0].value = "Single";
            document.getElementsByName('barangay')[0].value = "San Jose";
            document.getElementsByName('contact_no')[0].value = "09123456789";
            document.getElementsByName('occupation')[0].value = "Testing";
            document.getElementsByName('income_level')[0].value = "below 10k";
            document.getElementsByName('date_registered')[0].value = new Date().toISOString().split('T')[0];

            // Pick a sector and trigger the dropdown visibility
            let sectorSelect = document.getElementById('sector');
            sectorSelect.value = "PWD"; 
            toggleFields(); 
            
            // Fill a dynamic field
            document.getElementsByName('disability_type')[0].value = "Physical Disability";
        }

        function toggleFields() {
            // Hide all extra fields first
            let groups = document.getElementsByClassName('sector-group');
            for (let i = 0; i < groups.length; i++) {
                groups[i].style.display = 'none';
            }
            
            // Get the chosen sector
            let sector = document.getElementById('sector').value;
            
            // Show the matching fields if they exist
            let activeGroup = document.getElementById(sector + '_fields');
            if (activeGroup) {
                activeGroup.style.display = 'block';
            }
        }
    </script>
</body>
</html>