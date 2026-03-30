<?php
include 'db_connect.php';

// Helper function for First Sector (profiles table)
function countStat($conn, $sector, $field, $val, $sex = null) {
    $sql = "SELECT COUNT(id) as c FROM profiles WHERE sector='$sector'";
    if ($field && $val) $sql .= " AND $field='$val'";
    if ($sex) $sql .= " AND sex='$sex'";
    $res = $conn->query($sql);
    return $res->fetch_assoc()['c'] ?? 0;
}

function countAge($conn, $sector, $min, $max, $sex = null) {
    $sql = "SELECT COUNT(id) as c FROM profiles WHERE sector='$sector' AND age >= $min";
    if ($max) $sql .= " AND age <= $max";
    if ($sex) $sql .= " AND sex='$sex'";
    $res = $conn->query($sql);
    return $res->fetch_assoc()['c'] ?? 0;
}

// NEW Helper function for LGU & GFPS tables
function countGen($conn, $table, $field, $val, $sex = null) {
    $sql = "SELECT COUNT(id) as c FROM $table WHERE 1=1";
    if ($field) {
        if (strpos($val, '%') !== false) {
            $sql .= " AND $field LIKE '$val'";
        } else {
            $sql .= " AND $field='$val'";
        }
    }
    if ($sex) $sql .= " AND sex='$sex'";
    $res = $conn->query($sql);
    return $res->fetch_assoc()['c'] ?? 0;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Master Dashboard</title>
    <link rel="stylesheet" href="style.css">
    <style>
        body { background-color: #f4f7f6; margin: 20px; }
        .header-actions { margin-bottom: 20px; text-align: right; }
        .header-actions a { padding: 10px 15px; background: #2ecc71; color: white; text-decoration: none; border-radius: 5px; margin-left: 10px; font-weight: bold; }
        .section-title { margin-top: 40px; border-bottom: 3px solid #34495e; padding-bottom: 10px; color: #34495e; }
        
        .dashboard-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-top: 20px;}
        .full-width { grid-column: span 2; } /* Makes a card stretch across the whole screen */
        
        .stat-card { background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); }
        .stat-card h3 { margin-top: 0; color: #2c3e50; border-bottom: 2px solid #2ecc71; padding-bottom: 10px; }
        .stat-table { width: 100%; border-collapse: collapse; margin-top: 10px; font-size: 0.9em; }
        .stat-table th, .stat-table td { border: 1px solid #eee; padding: 8px; text-align: center; }
        .stat-table th { background-color: #f8f9fa; color: #333; }
        .stat-table td:first-child { text-align: left; font-weight: bold; color: #555; }
        .total-row { background-color: #e8f8f5; font-weight: bold; }
    </style>
</head>
<body>

    <div class="header-actions">
        <a href="index.php">🏠 Home Menu</a>
    </div>

    <h2 class="section-title">Part I: Beneficiary Sector Summaries (SDD)</h2>
    <div class="dashboard-grid">

        <div class="stat-card">
            <h3>2.1 PWD Sector</h3>
            <table class="stat-table">
                <tr><th>Indicator</th><th>Male</th><th>Female</th><th>Total</th></tr>
                <?php 
                $pwd_types = ['Physical Disability', 'Visual Disability', 'Hearing Disability', 'Intellectual Disability', 'Psychosocial Disability', 'Multiple Disability'];
                $tm=0; $tf=0;
                foreach($pwd_types as $type) {
                    $m = countStat($conn, 'PWD', 'disability_type', $type, 'M');
                    $f = countStat($conn, 'PWD', 'disability_type', $type, 'F');
                    $tm+=$m; $tf+=$f;
                    echo "<tr><td>$type</td><td>$m</td><td>$f</td><td>".($m+$f)."</td></tr>";
                }
                ?>
                <tr class="total-row"><td>Total PWD</td><td><?php echo $tm; ?></td><td><?php echo $tf; ?></td><td><?php echo $tm+$tf; ?></td></tr>
            </table>
        </div>

        <div class="stat-card">
            <h3>2.2 Youth Sector (Age 15-30)</h3>
            <table class="stat-table">
                <tr><th>Category</th><th>Male</th><th>Female</th><th>Total</th></tr>
                <?php 
                $youth_types = ['In School', 'Out of School Youth', 'Employed', 'Unemployed', 'Youth Leaders'];
                $tm=0; $tf=0;
                foreach($youth_types as $type) {
                    $m = countStat($conn, 'Youth', 'youth_status', $type, 'M');
                    $f = countStat($conn, 'Youth', 'youth_status', $type, 'F');
                    $tm+=$m; $tf+=$f;
                    echo "<tr><td>$type</td><td>$m</td><td>$f</td><td>".($m+$f)."</td></tr>";
                }
                ?>
                <tr class="total-row"><td>Total Youth</td><td><?php echo $tm; ?></td><td><?php echo $tf; ?></td><td><?php echo $tm+$tf; ?></td></tr>
            </table>
        </div>

        <div class="stat-card">
            <h3>2.3 Solo Parent Sector</h3>
            <table class="stat-table">
                <tr><th>Type of Solo Parent</th><th>Male</th><th>Female</th><th>Total</th></tr>
                <?php 
                $solo_types = ['Widow/Widower', 'Separated/Divorced', 'Unmarried Parent', 'Spouse Detained', 'Spouse Overseas'];
                $tm=0; $tf=0;
                foreach($solo_types as $type) {
                    $m = countStat($conn, 'Solo Parent', 'solo_parent_status', $type, 'M');
                    $f = countStat($conn, 'Solo Parent', 'solo_parent_status', $type, 'F');
                    $tm+=$m; $tf+=$f;
                    echo "<tr><td>$type</td><td>$m</td><td>$f</td><td>".($m+$f)."</td></tr>";
                }
                ?>
                <tr class="total-row"><td>Total Solo Parents</td><td><?php echo $tm; ?></td><td><?php echo $tf; ?></td><td><?php echo $tm+$tf; ?></td></tr>
            </table>
        </div>

        <div class="stat-card">
            <h3>2.4 Women Sector</h3>
            <table class="stat-table">
                <tr><th>Indicator</th><th>Count</th></tr>
                <?php 
                $women_types = ['Reproductive Age' => 'Women of Reproductive Age (15-49)', 'Pregnant' => 'Pregnant Women', 'Lactating' => 'Lactating Mothers', 'Heads of Household' => 'Women Heads of Household', 'Employed' => 'Women Employed', 'Entrepreneurs' => 'Women Entrepreneurs', 'Leadership' => 'Women in Leadership Positions'];
                $total_women = countStat($conn, 'Women', null, null);
                foreach($women_types as $db_val => $label) {
                    $count = countStat($conn, 'Women', 'women_status', $db_val);
                    echo "<tr><td>$label</td><td>$count</td></tr>";
                }
                ?>
                <tr class="total-row"><td>Total Women Registered</td><td><?php echo $total_women; ?></td></tr>
            </table>
        </div>

        <div class="stat-card">
            <h3>2.5 Senior Citizen Sector</h3>
            <table class="stat-table">
                <tr><th>Age Group</th><th>Male</th><th>Female</th><th>Total</th></tr>
                <?php 
                $age_groups = [['60-69', 60, 69], ['70-79', 70, 79], ['80-89', 80, 89], ['90+', 90, 999]];
                $tm=0; $tf=0;
                foreach($age_groups as $age) {
                    $m = countAge($conn, 'Senior Citizen', $age[1], $age[2], 'M');
                    $f = countAge($conn, 'Senior Citizen', $age[1], $age[2], 'F');
                    $tm+=$m; $tf+=$f;
                    echo "<tr><td>{$age[0]}</td><td>$m</td><td>$f</td><td>".($m+$f)."</td></tr>";
                }
                ?>
                <tr class="total-row"><td>Total Senior Citizens</td><td><?php echo $tm; ?></td><td><?php echo $tf; ?></td><td><?php echo $tm+$tf; ?></td></tr>
            </table>
        </div>

        <div class="stat-card">
            <h3>2.6 TODA Members</h3>
            <table class="stat-table">
                <tr><th>Category</th><th>Male</th><th>Female</th><th>Total</th></tr>
                <?php 
                $toda_types = ['Driver' => 'Tricycle Drivers', 'Operator' => 'Operators', 'Driver-Operator' => 'Driver-Operator'];
                $tm=0; $tf=0;
                foreach($toda_types as $db_val => $label) {
                    $m = countStat($conn, 'TODA Member', 'toda_role', $db_val, 'M');
                    $f = countStat($conn, 'TODA Member', 'toda_role', $db_val, 'F');
                    $tm+=$m; $tf+=$f;
                    echo "<tr><td>$label</td><td>$m</td><td>$f</td><td>".($m+$f)."</td></tr>";
                }
                ?>
                <tr class="total-row"><td>Total TODA</td><td><?php echo $tm; ?></td><td><?php echo $tf; ?></td><td><?php echo $tm+$tf; ?></td></tr>
            </table>
        </div>
        
    </div>

    <h2 class="section-title">Part II: LGU & GFPS Internal Records</h2>
    <div class="dashboard-grid">

        <div class="stat-card">
            <h3>GFPS Members Summary</h3>
            <table class="stat-table">
                <tr><th>Category</th><th>Male</th><th>Female</th><th>Total</th></tr>
                <?php
                // Using LIKE % to catch Chairperson and Co-Chair under one umbrella
                $exec_m = countGen($conn, 'gfps_members', 'gfps_role', 'Executive Committee%', 'Male');
                $exec_f = countGen($conn, 'gfps_members', 'gfps_role', 'Executive Committee%', 'Female');
                
                // Catching TWG Head and TWG Member
                $twg_m = countGen($conn, 'gfps_members', 'gfps_role', '%TWG%', 'Male') + countGen($conn, 'gfps_members', 'gfps_role', '%Technical Working Group%', 'Male');
                $twg_f = countGen($conn, 'gfps_members', 'gfps_role', '%TWG%', 'Female') + countGen($conn, 'gfps_members', 'gfps_role', '%Technical Working Group%', 'Female');
                
                $sec_m = countGen($conn, 'gfps_members', 'gfps_role', 'Secretariat', 'Male');
                $sec_f = countGen($conn, 'gfps_members', 'gfps_role', 'Secretariat', 'Female');

                $tot_m = $exec_m + $twg_m + $sec_m;
                $tot_f = $exec_f + $twg_f + $sec_f;
                ?>
                <tr><td>Executive Committee</td><td><?php echo $exec_m; ?></td><td><?php echo $exec_f; ?></td><td><?php echo $exec_m+$exec_f; ?></td></tr>
                <tr><td>Technical Working Group</td><td><?php echo $twg_m; ?></td><td><?php echo $twg_f; ?></td><td><?php echo $twg_m+$twg_f; ?></td></tr>
                <tr><td>Secretariat</td><td><?php echo $sec_m; ?></td><td><?php echo $sec_f; ?></td><td><?php echo $sec_m+$sec_f; ?></td></tr>
                <tr class="total-row"><td>Total GFPS Members</td><td><?php echo $tot_m; ?></td><td><?php echo $tot_f; ?></td><td><?php echo $tot_m+$tot_f; ?></td></tr>
            </table>
        </div>

        <div class="stat-card">
            <h3>LGU Employment Status</h3>
            <table class="stat-table">
                <tr><th>Indicator</th><th>Male</th><th>Female</th><th>Total</th></tr>
                <?php 
                $emp_types = ['Permanent', 'Contractual', 'Job Order', 'Casual'];
                $tm=0; $tf=0;
                foreach($emp_types as $type) {
                    $m = countGen($conn, 'lgu_employees', 'employment_status', $type, 'Male');
                    $f = countGen($conn, 'lgu_employees', 'employment_status', $type, 'Female');
                    $tm+=$m; $tf+=$f;
                    echo "<tr><td>$type Employees</td><td>$m</td><td>$f</td><td>".($m+$f)."</td></tr>";
                }
                ?>
                <tr class="total-row"><td>Total Employees</td><td><?php echo $tm; ?></td><td><?php echo $tf; ?></td><td><?php echo $tm+$tf; ?></td></tr>
            </table>
        </div>

        <div class="stat-card">
            <h3>LGU Employees by Salary Grade</h3>
            <table class="stat-table">
                <tr><th>Salary Grade</th><th>Male</th><th>Female</th><th>Total</th></tr>
                <?php 
                $sg_types = ['SG 1-10', 'SG 11-15', 'SG 16-20', 'SG 21-24', 'SG 25+'];
                $tm=0; $tf=0;
                foreach($sg_types as $type) {
                    $m = countGen($conn, 'lgu_employees', 'salary_grade', $type, 'Male');
                    $f = countGen($conn, 'lgu_employees', 'salary_grade', $type, 'Female');
                    $tm+=$m; $tf+=$f;
                    echo "<tr><td>$type</td><td>$m</td><td>$f</td><td>".($m+$f)."</td></tr>";
                }
                ?>
                <tr class="total-row"><td>Total</td><td><?php echo $tm; ?></td><td><?php echo $tf; ?></td><td><?php echo $tm+$tf; ?></td></tr>
            </table>
        </div>

        <div class="stat-card">
            <h3>LGU Leadership Positions</h3>
            <table class="stat-table">
                <tr><th>Position Category</th><th>Male</th><th>Female</th><th>Total</th></tr>
                <?php 
                $lead_types = ['Department Heads', 'Division Chiefs', 'Supervisors'];
                $tm=0; $tf=0;
                foreach($lead_types as $type) {
                    $m = countGen($conn, 'lgu_employees', 'is_leadership_position', $type, 'Male');
                    $f = countGen($conn, 'lgu_employees', 'is_leadership_position', $type, 'Female');
                    $tm+=$m; $tf+=$f;
                    echo "<tr><td>$type</td><td>$m</td><td>$f</td><td>".($m+$f)."</td></tr>";
                }
                ?>
                <tr class="total-row"><td>Total Leadership Positions</td><td><?php echo $tm; ?></td><td><?php echo $tf; ?></td><td><?php echo $tm+$tf; ?></td></tr>
            </table>
        </div>

        <div class="stat-card full-width">
            <h3>LGU Employees by Office/Department</h3>
            <table class="stat-table">
                <tr><th>Office/Department</th><th>Male</th><th>Female</th><th>Total</th></tr>
                <?php 
                // Grouping by department directly from database
                $dept_sql = "SELECT department, 
                             SUM(CASE WHEN sex='Male' THEN 1 ELSE 0 END) as m,
                             SUM(CASE WHEN sex='Female' THEN 1 ELSE 0 END) as f
                             FROM lgu_employees GROUP BY department ORDER BY department ASC";
                $dept_res = $conn->query($dept_sql);
                $tm=0; $tf=0;

                if ($dept_res && $dept_res->num_rows > 0) {
                    while($row = $dept_res->fetch_assoc()) {
                        $tm += $row['m'];
                        $tf += $row['f'];
                        echo "<tr><td>{$row['department']}</td><td>{$row['m']}</td><td>{$row['f']}</td><td>".($row['m']+$row['f'])."</td></tr>";
                    }
                } else {
                    echo "<tr><td colspan='4'>No department data yet.</td></tr>";
                }
                ?>
                <tr class="total-row"><td>Total</td><td><?php echo $tm; ?></td><td><?php echo $tf; ?></td><td><?php echo $tm+$tf; ?></td></tr>
            </table>
        </div>

        <div class="stat-card full-width">
            <h3>Gender Capacity Building Monitoring</h3>
            <table class="stat-table">
                <tr><th>Training Title</th><th>Male</th><th>Female</th><th>Total</th><th>Office/Dept</th><th>Date Conducted</th></tr>
                <?php
                $train_sql = "SELECT * FROM capacity_trainings ORDER BY date_conducted DESC";
                $train_res = $conn->query($train_sql);
                if ($train_res && $train_res->num_rows > 0) {
                    while($row = $train_res->fetch_assoc()) {
                        $t = $row['participants_male'] + $row['participants_female'];
                        echo "<tr>
                                <td><b>{$row['training_title']}</b></td>
                                <td>{$row['participants_male']}</td>
                                <td>{$row['participants_female']}</td>
                                <td><b>$t</b></td>
                                <td>{$row['office']}</td>
                                <td>{$row['date_conducted']}</td>
                              </tr>";
                    }
                } else {
                    echo "<tr><td colspan='6'>No trainings logged yet.</td></tr>";
                }
                ?>
            </table>
        </div>

    </div>

</body>
</html>