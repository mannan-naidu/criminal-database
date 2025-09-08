<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: user_login.html');
    exit;
}

$role = $_SESSION['role'] ?? 'user';
$username = $_SESSION['username'] ?? 'User';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Protector's Eye</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="css/styles.css">
</head>
<body>
    <nav class="navbar">
        <div class="container">
            <a href="#" class="navbar-brand">Protector's Eye - <?php echo ucfirst($role); ?> Dashboard</a>
            <ul class="navbar-nav">
                <li><span class="nav-text">Welcome, <?php echo htmlspecialchars($username); ?></span></li>
                <li><a href="logout.php" class="btn btn-outline-light btn-sm">Logout</a></li>
            </ul>
        </div>
    </nav>

    <div class="container">
        <h1 class="title">Dashboard</h1>
        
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

        <!-- Search Options -->
        <div class="row">
            <div class="col-md-6 mb-3">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Search Criminals</h5>
                        <p class="card-text">Search for criminal records by name, age, or gender.</p>
                        <a href="criminal_search (1).html" class="btn btn-primary">Search Criminals</a>
                    </div>
                </div>
            </div>
            <div class="col-md-6 mb-3">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Search Crimes</h5>
                        <p class="card-text">Search for crime types and related information.</p>
                        <a href="crime_search (1).html" class="btn btn-primary">Search Crimes</a>
                    </div>
                </div>
            </div>
            <div class="col-md-6 mb-3">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Search Court Cases</h5>
                        <p class="card-text">Search for court cases by case number or status.</p>
                        <a href="court_search (1).html" class="btn btn-primary">Search Court Cases</a>
                    </div>
                </div>
            </div>
            <div class="col-md-6 mb-3">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Search Officers</h5>
                        <p class="card-text">Search for police officers by various criteria.</p>
                        <a href="officer_search.html" class="btn btn-primary">Search Officers</a>
                    </div>
                </div>
            </div>
        </div>

        <?php if ($role === 'admin'): ?>
        <!-- Admin Only Section -->
        <div class="row mt-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Admin Panel</h5>
                        <p class="card-text">Access full administrative functions.</p>
                        <a href="admin_dashboard.html" class="btn btn-success">Admin Dashboard</a>
                    </div>
                </div>
            </div>
        </div>
        <?php endif; ?>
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
