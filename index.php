<!DOCTYPE html>
<html>
<head>
    <title>GAD Master Registry</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .container { text-align: center; margin-top: 40px; max-width: 900px; margin-left: auto; margin-right: auto; }
        .section-title { text-align: left; border-bottom: 2px solid #2ecc71; color: #34495e; padding-bottom: 5px; margin-top: 40px; }
        .menu-cards { display: flex; justify-content: flex-start; gap: 15px; margin-top: 20px; flex-wrap: wrap; }
        .card { 
            background: white; padding: 15px; border-radius: 8px; 
            box-shadow: 0 4px 15px rgba(0,0,0,0.05); width: 180px; 
            transition: 0.2s; text-decoration: none; color: inherit; display: block; text-align: center;
        }
        .card:hover { transform: translateY(-4px); box-shadow: 0 6px 20px rgba(0,0,0,0.1); }
        .card h3 { margin-top: 0; margin-bottom: 10px; color: #2ecc71; font-size: 1.1em; }
        .card p { margin: 0; font-size: 0.85em; color: #666; }
        .dash-btn { background: #34495e; color: white; padding: 15px 30px; text-decoration: none; border-radius: 8px; font-size: 1.2em; font-weight: bold; display: inline-block; margin-bottom: 10px; }
        .dash-btn:hover { background: #2c3e50; }
    </style>
</head>
<body>

<div class="container">
    <h2>GAD Database: Master Registry</h2>
    <p>Select an action below to get started.</p>
    

    <a href="dashboard.php" class="dash-btn">📊 Open Master Dashboard</a>

    <h3 class="section-title">First Sector Beneficiaries</h3>
    <div class="menu-cards">
        <a href="add_profile.php" class="card">
            <h3>➕ Add Profile</h3>
            <p>Register Beneficiary</p>
        </a>
        <a href="view_profiles.php" class="card">
            <h3>🔍 View Profiles</h3>
            <p>Manage Beneficiaries</p>
        </a>
        <a href="import_csv.php" class="card">
            <h3>📥 Import CSV</h3>
            <p>Upload External Data</p>
        </a>
    </div>

    <h3 class="section-title">LGU & GFPS Internal Records</h3>
    <div class="menu-cards">
        <a href="add_gfps.php" class="card">
            <h3>📋 Add GFPS</h3>
            <p>Register Member</p>
        </a>
        <a href="view_gfps.php" class="card">
            <h3>👁️ View GFPS</h3>
            <p>Manage Members</p>
        </a>
        <a href="add_lgu.php" class="card">
            <h3>🏢 Add Employee</h3>
            <p>Register LGU Staff</p>
        </a>
        <a href="view_lgu.php" class="card">
            <h3>👁️ View LGU</h3>
            <p>Manage Staff</p>
        </a>
        <a href="add_training.php" class="card">
            <h3>🎓 Log Training</h3>
            <p>Record Session</p>
        </a>
        <a href="view_training.php" class="card">
            <h3>👁️ View Training</h3>
            <p>Manage Logs</p>
        </a>
        

        
    </div>
    <h3 class="section-title">Export All Data</h3>
    <div class="menu-cards"> 
        <a href="lgu_dashboard.php" class="card" style="border: 2px solid #3498db;">
        <h3>📊 Dashboard</h3>
        <p>View Summary Report</p>
    </a>
    <a href="export_csv.php" class="button card" style="border: 2px solid #000000;"> <h3>📥 Export All Data</h3> <p> (CSV/ZIP)</p></a>
    <a href="import_csvALL.php" class="button card" style="border: 2px solid #000000;"> <h3>📤 Import CSV Data</h3> <p> (CSV/ZIP)</p></a>
    
    </div>
    <div class="admin-tools" style="margin-top: 30px; text-align: center;">
    <h3>Database Tools</h3>
    <a href="export_csv.php" class="button" style="background: #f39c12;">📥 Export Database (ZIP)</a>
    <a href="import_csv.php" class="button" style="background: #3498db; margin-left: 10px;"></a>
</div>

</div>

</body>
</html>