<?php
include 'db_connect.php';

// Helper function for specific category counts
function countStat($conn, $sector, $field, $val, $sex = null) {
    $sql = "SELECT COUNT(id) as c FROM profiles WHERE sector='$sector'";
    if ($field && $val) $sql .= " AND $field='$val'";
    if ($sex) $sql .= " AND sex='$sex'";
    $res = $conn->query($sql);
    return $res->fetch_assoc()['c'];
}

// Helper function for age brackets (Senior Citizens)
function countAge($conn, $sector, $min, $max, $sex = null) {
    $sql = "SELECT COUNT(id) as c FROM profiles WHERE sector='$sector' AND age >= $min";
    if ($max) $sql .= " AND age <= $max";
    if ($sex) $sql .= " AND sex='$sex'";
    $res = $conn->query($sql);
    return $res->fetch_assoc()['c'];
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Sectoral Dashboard</title>
    <link rel="stylesheet" href="style.css">
    <style>
        body { background-color: #f4f7f6; margin: 20px; }
        .header-actions { margin-bottom: 20px; text-align: right; }
        .header-actions a { padding: 10px 15px; background: #2ecc71; color: white; text-decoration: none; border-radius: 5px; margin-left: 10px; font-weight: bold; }
        .dashboard-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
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

    <h2>Sectoral Summary with Sex-Disaggregated Data (SDD)</h2>
    
    <div class="header-actions">
        <a href="index.php">🏠 Home</a>
        <a href="add_profile.php">➕ Register Profile</a>
        <a href="view_profiles.php">🔍 View Database</a>
    </div>

    <div class="dashboard-grid">

        <div class="stat-card">
            <h3>2.1 PWD Sector</h3>
            <table class="stat-table">
                <tr><th>Indicator</th><th>Male</th><th>Female</th><th>Total</th></tr>
                <?php 
                $pwd_types = ['Physical Disability', 'Visual Disability', 'Hearing Disability', 'Intellectual Disability', 'Psychosocial Disability', 'Multiple Disability'];
                $total_m = 0; $total_f = 0;
                foreach($pwd_types as $type) {
                    $m = countStat($conn, 'PWD', 'disability_type', $type, 'M');
                    $f = countStat($conn, 'PWD', 'disability_type', $type, 'F');
                    $total_m += $m; $total_f += $f;
                    echo "<tr><td>$type</td><td>$m</td><td>$f</td><td>".($m+$f)."</td></tr>";
                }
                ?>
                <tr class="total-row"><td>Total PWD</td><td><?php echo $total_m; ?></td><td><?php echo $total_f; ?></td><td><?php echo $total_m + $total_f; ?></td></tr>
            </table>
        </div>
        <div class="stat-card">
            <h3>PWD Additional Fields</h3>
            <table class="stat-table">
                <tr><th>Age Group</th><th>Male</th><th>Female</th><th>Total</th></tr>
                <?php 
                $pwd_ages = [['0-14', 0, 14], ['15-30', 15, 30], ['31-59', 31, 59], ['60+', 60, 999]];
                foreach($pwd_ages as $age) {
                    $m = countAge($conn, 'PWD', $age[1], $age[2], 'M');
                    $f = countAge($conn, 'PWD', $age[1], $age[2], 'F');
                    echo "<tr><td>{$age[0]}</td><td>$m</td><td>$f</td><td>".($m+$f)."</td></tr>";
                }
                ?>
            </table>
        </div>
        <div class="stat-card">
            <h3>2.2 Youth Sector (Age 15-30)</h3>
            <table class="stat-table">
                <tr><th>Category</th><th>Male</th><th>Female</th><th>Total</th></tr>
                <?php 
                $youth_types = ['In School', 'Out of School Youth', 'Employed', 'Unemployed', 'Youth Leaders'];
                $total_m = 0; $total_f = 0;
                foreach($youth_types as $type) {
                    $m = countStat($conn, 'Youth', 'youth_status', $type, 'M');
                    $f = countStat($conn, 'Youth', 'youth_status', $type, 'F');
                    $total_m += $m; $total_f += $f;
                    echo "<tr><td>$type</td><td>$m</td><td>$f</td><td>".($m+$f)."</td></tr>";
                }
                ?>
                <tr class="total-row"><td>Total Youth</td><td><?php echo $total_m; ?></td><td><?php echo $total_f; ?></td><td><?php echo $total_m + $total_f; ?></td></tr>
            </table>
        </div>

        <div class="stat-card">
            <h3>2.3 Solo Parent Sector</h3>
            <table class="stat-table">
                <tr><th>Type of Solo Parent</th><th>Male</th><th>Female</th><th>Total</th></tr>
                <?php 
                $solo_types = ['Widow/Widower', 'Separated/Divorced', 'Unmarried Parent', 'Spouse Detained', 'Spouse Overseas'];
                $total_m = 0; $total_f = 0;
                foreach($solo_types as $type) {
                    $m = countStat($conn, 'Solo Parent', 'solo_parent_status', $type, 'M');
                    $f = countStat($conn, 'Solo Parent', 'solo_parent_status', $type, 'F');
                    $total_m += $m; $total_f += $f;
                    echo "<tr><td>$type</td><td>$m</td><td>$f</td><td>".($m+$f)."</td></tr>";
                }
                ?>
                <tr class="total-row"><td>Total Solo Parents</td><td><?php echo $total_m; ?></td><td><?php echo $total_f; ?></td><td><?php echo $total_m + $total_f; ?></td></tr>
            </table>
        </div>

        <div class="stat-card">
            <h3>2.4 Women Sector</h3>
            <table class="stat-table">
                <tr><th>Indicator</th><th>Count</th></tr>
                <?php 
                $women_types = [
                    'Reproductive Age' => 'Women of Reproductive Age (15-49)',
                    'Pregnant' => 'Pregnant Women',
                    'Lactating' => 'Lactating Mothers',
                    'Heads of Household' => 'Women Heads of Household',
                    'Employed' => 'Women Employed',
                    'Entrepreneurs' => 'Women Entrepreneurs',
                    'Leadership' => 'Women in Leadership Positions'
                ];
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
                $age_groups = [
                    ['60-69', 60, 69], ['70-79', 70, 79], ['80-89', 80, 89], ['90+', 90, 999]
                ];
                $total_m = 0; $total_f = 0;
                foreach($age_groups as $age) {
                    $m = countAge($conn, 'Senior Citizen', $age[1], $age[2], 'M');
                    $f = countAge($conn, 'Senior Citizen', $age[1], $age[2], 'F');
                    $total_m += $m; $total_f += $f;
                    echo "<tr><td>{$age[0]}</td><td>$m</td><td>$f</td><td>".($m+$f)."</td></tr>";
                }
                ?>
                <tr class="total-row"><td>Total Senior Citizens</td><td><?php echo $total_m; ?></td><td><?php echo $total_f; ?></td><td><?php echo $total_m + $total_f; ?></td></tr>
            </table>
        </div>

        <div class="stat-card">
            <h3>2.6 TODA Members</h3>
            <table class="stat-table">
                <tr><th>Category</th><th>Male</th><th>Female</th><th>Total</th></tr>
                <?php 
                $toda_types = ['Driver' => 'Tricycle Drivers', 'Operator' => 'Operators', 'Driver-Operator' => 'Driver-Operator'];
                $total_m = 0; $total_f = 0;
                foreach($toda_types as $db_val => $label) {
                    $m = countStat($conn, 'TODA Member', 'toda_role', $db_val, 'M');
                    $f = countStat($conn, 'TODA Member', 'toda_role', $db_val, 'F');
                    $total_m += $m; $total_f += $f;
                    echo "<tr><td>$label</td><td>$m</td><td>$f</td><td>".($m+$f)."</td></tr>";
                }
                ?>
                <tr class="total-row"><td>Total TODA Members</td><td><?php echo $total_m; ?></td><td><?php echo $total_f; ?></td><td><?php echo $total_m + $total_f; ?></td></tr>
            </table>
        </div>
        <div class="stat-card">
            <h3>Optional GAD Indicators</h3>
            <table class="stat-table">
                <tr><th>Indicator</th><th>Male</th><th>Female</th><th>Total</th></tr>
                <?php 
                $gad_inds = ['toda_safety' => 'Attended Road Safety Training', 'toda_livelihood' => 'Received Livelihood Support'];
                foreach($gad_inds as $db_col => $label) {
                    // Counting "Yes" answers from the TODA members
                    $m = countStat($conn, 'TODA Member', $db_col, 'Yes', 'M');
                    $f = countStat($conn, 'TODA Member', $db_col, 'Yes', 'F');
                    echo "<tr><td>$label</td><td>$m</td><td>$f</td><td>".($m+$f)."</td></tr>";
                }
                ?>
            </table>
        </div>
        <div class="stat-card">
            <h3>2.7 Farmers Sector</h3>
            <table class="stat-table">
                <tr><th>Indicator</th><th>Male</th><th>Female</th><th>Total</th></tr>
                <?php 
                $farmer_types = ['Land Owner' => 'Land Owners', 'Tenant' => 'Tenant Farmers', 'Farm Worker' => 'Farm Workers', 'Organic' => 'Organic Farmers', 'Association Member' => 'Members of Farmer Association'];
                $total_m = 0; $total_f = 0;
                foreach($farmer_types as $db_val => $label) {
                    $m = countStat($conn, 'Farmer', 'farmer_status', $db_val, 'M');
                    $f = countStat($conn, 'Farmer', 'farmer_status', $db_val, 'F');
                    $total_m += $m; $total_f += $f;
                    echo "<tr><td>$label</td><td>$m</td><td>$f</td><td>".($m+$f)."</td></tr>";
                }
                ?>
                <tr class="total-row"><td>Total Farmers</td><td><?php echo $total_m; ?></td><td><?php echo $total_f; ?></td><td><?php echo $total_m + $total_f; ?></td></tr>
            </table>
        </div>

        <div class="stat-card">
            <h3>2.8 Fisherfolk Sector</h3>
            <table class="stat-table">
                <tr><th>Category</th><th>Male</th><th>Female</th><th>Total</th></tr>
                <?php 
                $fisher_types = ['Boat Owner' => 'Boat Owners', 'Fisher' => 'Fishers', 'Fish Vendor' => 'Fish Vendors', 'Fish Processor' => 'Fish Processors', 'Organization Member' => 'Members of Fisherfolk Organization'];
                $total_m = 0; $total_f = 0;
                foreach($fisher_types as $db_val => $label) {
                    $m = countStat($conn, 'Fisherfolk', 'fisherfolk_status', $db_val, 'M');
                    $f = countStat($conn, 'Fisherfolk', 'fisherfolk_status', $db_val, 'F');
                    $total_m += $m; $total_f += $f;
                    echo "<tr><td>$label</td><td>$m</td><td>$f</td><td>".($m+$f)."</td></tr>";
                }
                ?>
                <tr class="total-row"><td>Total Fisherfolk</td><td><?php echo $total_m; ?></td><td><?php echo $total_f; ?></td><td><?php echo $total_m + $total_f; ?></td></tr>
            </table>
        </div>

    </div>

</body>
</html>