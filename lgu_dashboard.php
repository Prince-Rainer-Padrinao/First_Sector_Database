<?php
include 'db_connect.php';

// Helper function to count data easily
// Helper function to count data easily
function countGen($conn, $table, $field, $val, $sex) {
    $sql = "SELECT COUNT(id) as c FROM $table WHERE 1=1";
    if ($field) {
        // Escape the value to fix apostrophes like in "Mayor's Office"
        $safe_val = $conn->real_escape_string($val); 
        if (strpos($safe_val, '%') !== false) {
            $sql .= " AND $field LIKE '$safe_val'";
        } else {
            $sql .= " AND $field='$safe_val'";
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
    <title>LGU & GFPS Dashboard</title>
    <link rel="stylesheet" href="style.css">
    <style>
        body { background-color: #f4f7f6; margin: 20px; font-family: sans-serif; }
        .header-actions { margin-bottom: 20px; }
        .header-actions a { padding: 10px 15px; background: #2ecc71; color: white; text-decoration: none; border-radius: 5px; font-weight: bold; }
        .header-actions button { padding: 10px 15px; background: #34495e; color: white; border: none; border-radius: 5px; font-weight: bold; cursor: pointer; margin-left: 10px; }
        .report-section { background: white; padding: 20px; margin-bottom: 30px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); max-width: 800px; }
        h3 { color: #2c3e50; border-bottom: 2px solid #34495e; padding-bottom: 5px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #333; padding: 8px; text-align: center; }
        th { background-color: #2ecc71; }
        td:first-child { text-align: left; font-weight: bold; width: 40%; }
        .total-row { background-color: #f8f9fa; font-weight: bold; }
    </style>
</head>
<body>

    <div class="header-actions">
        <a href="index.php">🏠 Home Menu</a>
        <button onclick="window.print()">🖨️ Print Report</button>
    </div>

    <h2>LGU & GFPS Sex-Disaggregated Data (SDD)</h2>

    <div class="report-section">
        <h3>1. GFPS Members Sex-Disaggregated Data Summary</h3>
        <table>
            <tr><th>Category</th><th>Male</th><th>Female</th><th>Total</th></tr>
            <?php
            $exec_m = countGen($conn, 'gfps_members', 'gfps_role', 'Executive Committee%', 'Male');
            $exec_f = countGen($conn, 'gfps_members', 'gfps_role', 'Executive Committee%', 'Female');
            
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

    <div class="report-section">
        <h3>2. LGU Employees Sex-Disaggregated Data (SDD)</h3>
        <table>
            <tr><th>Indicator</th><th>Male</th><th>Female</th><th>Total</th></tr>
            <?php 
            $emp_types = ['Permanent', 'Contractual', 'Job Order', 'Casual'];
            $tm=0; $tf=0;
            foreach($emp_types as $type) {
                $m = countGen($conn, 'lgu_employees', 'employment_status', $type, 'Male');
                $f = countGen($conn, 'lgu_employees', 'employment_status', $type, 'Female');
                $tm+=$m; $tf+=$f;
                $label = $type == 'Permanent' ? 'Permanent Employees' : $type . ' Employees';
                if($type == 'Job Order' || $type == 'Casual') $label = $type;
                echo "<tr><td>$label</td><td>$m</td><td>$f</td><td>".($m+$f)."</td></tr>";
            }
            ?>
            <tr class="total-row"><td>Total Employees</td><td><?php echo $tm; ?></td><td><?php echo $tf; ?></td><td><?php echo $tm+$tf; ?></td></tr>
        </table>
    </div>

    <div class="report-section">
        <h3>3. LGU Employees by Salary Grade (SDD)</h3>
        <table>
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

    <div class="report-section">
        <h3>4. LGU Employees by Office/Department (SDD)</h3>
        <table>
            <tr><th>Office/Department</th><th>Male</th><th>Female</th><th>Total</th></tr>
            <?php 
            // Hardcoded to match your exact paper list
            $departments = [
                "Mayor's Office", "Municipal/City Planning Office", "Engineering Office", 
                "Agriculture Office", "Social Welfare Office", "Health Office", 
                "Treasurer's Office", "Assessor's Office", "Administrative Office"
            ];
            $tm=0; $tf=0;
            foreach($departments as $dept) {
                $m = countGen($conn, 'lgu_employees', 'department', $dept, 'Male');
                $f = countGen($conn, 'lgu_employees', 'department', $dept, 'Female');
                $tm+=$m; $tf+=$f;
                echo "<tr><td>$dept</td><td>$m</td><td>$f</td><td>".($m+$f)."</td></tr>";
            }
            ?>
            <tr class="total-row"><td>Total</td><td><?php echo $tm; ?></td><td><?php echo $tf; ?></td><td><?php echo $tm+$tf; ?></td></tr>
        </table>
    </div>

    <div class="report-section">
        <h3>5. LGU Employees in Leadership Positions (SDD)</h3>
        <table>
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

</body>
</html>