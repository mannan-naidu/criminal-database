<?php
session_start();

// Check if user is logged in and is admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: admin_login.html');
    exit;
}

$username = $_SESSION['username'] ?? 'Admin';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Protector's Eye</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="css/styles.css">
</head>
<body>
    <nav class="navbar">
        <div class="container">
            <a href="#" class="navbar-brand">Protector's Eye - Admin Panel</a>
            <ul class="navbar-nav">
                <li><span class="nav-text">Welcome, <?php echo htmlspecialchars($username); ?></span></li>
                <li><a href="logout.php" class="btn btn-outline-light btn-sm">Logout</a></li>
            </ul>
        </div>
    </nav>

    <div class="container">
        <h1 class="title">Admin Dashboard</h1>
        
        <!-- Quick Stats -->
        <div class="row mb-4">
            <div class="col-md-3">
                <div class="card text-center">
                    <div class="card-body">
                        <h5>Criminals</h5>
                        <h3 id="criminalCount">-</h3>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-center">
                    <div class="card-body">
                        <h5>Officers</h5>
                        <h3 id="officerCount">-</h3>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-center">
                    <div class="card-body">
                        <h5>Crimes</h5>
                        <h3 id="crimeCount">-</h3>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-center">
                    <div class="card-body">
                        <h5>Court Cases</h5>
                        <h3 id="caseCount">-</h3>
                    </div>
                </div>
            </div>
        </div>

        <!-- Admin Functions -->
        <div class="row">
            <div class="col-md-6 mb-3">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Manage Criminals</h5>
                        <p class="card-text">Add, edit, and manage criminal records.</p>
                        <a href="admin_dashboard.html" class="btn btn-primary">Open Admin Panel</a>
                    </div>
                </div>
            </div>
            <div class="col-md-6 mb-3">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Search Functions</h5>
                        <p class="card-text">Access all search functionalities.</p>
                        <div class="btn-group" role="group">
                            <a href="criminal_search (1).html" class="btn btn-outline-primary btn-sm">Criminals</a>
                            <a href="crime_search (1).html" class="btn btn-outline-primary btn-sm">Crimes</a>
                            <a href="court_search (1).html" class="btn btn-outline-primary btn-sm">Court Cases</a>
                            <a href="officer_search.html" class="btn btn-outline-primary btn-sm">Officers</a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6 mb-3">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">User Management</h5>
                        <p class="card-text">Manage user accounts and permissions.</p>
                        <a href="admin_dashboard.html" class="btn btn-success">Manage Users</a>
                    </div>
                </div>
            </div>
            <div class="col-md-6 mb-3">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">CSV Import</h5>
                        <p class="card-text">Import data from CSV files.</p>
                        <a href="admin_dashboard.html" class="btn btn-info">Import Data</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.4/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    
    <script>
        // Load stats
        fetch('get_public_stats.php')
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    document.getElementById('criminalCount').textContent = data.stats.criminals || 0;
                    document.getElementById('officerCount').textContent = data.stats.officers || 0;
                    document.getElementById('crimeCount').textContent = data.stats.crimes || 0;
                    document.getElementById('caseCount').textContent = data.stats.cases || 0;
                } else {
                    console.log('Stats error:', data.message);
                }
            })
            .catch(error => {
                console.log('Stats fetch error:', error);
            });
    </script>
</body>
</html>
