<!DOCTYPE html>
<html>
<head>
    <title>GAD Master Registry</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .container { text-align: center; margin-top: 50px; }
        .menu-cards { display: flex; justify-content: center; gap: 20px; margin-top: 30px; flex-wrap: wrap; }
        .card { 
            background: white; padding: 30px; border-radius: 8px; 
            box-shadow: 0 4px 15px rgba(0,0,0,0.1); width: 200px; 
            transition: 0.3s; text-decoration: none; color: inherit; display: block;
        }
        .card:hover { transform: translateY(-5px); }
        .card h3 { margin-bottom: 15px; color: #2ecc71; }
    </style>
</head>
<body>

<div class="container">
    <h2>GAD Database: Master Beneficiary Registry</h2>
    <p>Welcome! Select an action below to get started.</p>

    <div class="menu-cards">
        <a href="dashboard.php" class="card">
            <h3>📊 Dashboard</h3>
            <p>View Sectoral Summaries</p>
        </a>

        <a href="add_profile.php" class="card">
            <h3>➕ Add Profile</h3>
            <p>Register a New Beneficiary</p>
        </a>

        <a href="view_profiles.php" class="card">
            <h3>🔍 View Database</h3>
            <p>Search & Manage Records</p>
        </a>

        <a href="import_csv.php" class="card">
            <h3>📥 Import CSV</h3>
            <p>Upload External Data</p>
        </a>
    </div>
</div>

</body>
</html>