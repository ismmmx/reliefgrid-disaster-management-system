<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ReliefGrid - Flood Relief & Disaster Management System</title>
    <link rel="stylesheet" href="../css/index.css">
</head>

<body>
    <header class="navbar" id="main-navbar">
        <div class="logo-container">
            <h1 class="logo-title">ReliefGrid</h1>
            <span class="logo-sub">Disaster Management</span>
        </div>
        <nav class="nav-links">
            <a href="home.php" class="active">Home</a>
            <a href="login.php">Login</a>
            <a href="#about">About Project</a>
            <a href="#register-section" class="btn-nav">Registration</a>
        </nav>
    </header>
    <section class="hero-section">
        <div class="hero-content">
            <h2>Flood Relief & Disaster Management System</h2>
            <p>A centralized platform driving rapid response, shelter tracking, resource inventory, and emergency aid during flood crises.</p>
            <div class="hero-buttons">
                <a href="login.php" class="btn btn-primary">Login to Portal</a>
                <a href="#register-section" class="btn btn-secondary">Select Department Role</a>
            </div>
        </div>
    </section>
    <main class="container">
        <section id="about" class="card">
            <div class="card-header">
                <h3>About ReliefGrid Platform</h3>
            </div>
            <div class="card-body">
                <p>Welcome to <strong>ReliefGrid</strong>. Our system simplifies coordination workflows between field teams, emergency victims, shelter managers, and inventory handlers.</p>
                <p>Active System Modules: <strong id="moduleList"></strong></p>
            </div>
        </section>
        <section id="register-section" class="card">
            <div class="card-header">
                <h3>System Department Portals</h3>
                <p>Select your authorized department to proceed with user registration:</p>
            </div>
            <div class="card-body">
                <div class="role-grid">
                    <div class="role-card">
                        <div>
                            <h4>1. System Admin</h4>
                            <p>Central management, policy enforcement, and platform oversight.</p>
                        </div>
                        <a href="admin/admin_registration.php" class="btn btn-role">Admin Registration</a>
                    </div>
                    <div class="role-card">
                        <div>
                            <h4>2. Shelter Manager</h4>
                            <p>Shelter tracking, capacity monitoring, and volunteer assignment.</p>
                        </div>
                        <a href="shelter/shelter_registration.php" class="btn btn-role">Shelter Registration</a>
                    </div>
                    <div class="role-card">
                        <div>
                            <h4>3. Inventory Handler</h4>
                            <p>Stock management, donation tracking, and supply distribution.</p>
                        </div>
                        <a href="inventory/inventory_registration.php" class="btn btn-role">Inventory Registration</a>
                    </div>
                    <div class="role-card">
                        <div>
                            <h4>4. Emergency Victim</h4>
                            <p>Direct aid requests, emergency alerts, and rescue assistance.</p>
                        </div>
                        <a href="emergency/emergency_registration.php" class="btn btn-role">Emergency Request</a>
                    </div>
                </div>
            </div>
        </section>
        <section id="role-helper" class="card">
            <div class="card-header">
                <h3>Check Department Role Responsibilities</h3>
            </div>
            <div class="card-body">
                <label for="roleSelect" class="helper-label">Select a user category to view permissions:</label>
                <div class="helper-controls">
                    <select id="roleSelect" class="helper-select" onchange="showRoleDetails()">
                        <option value="">-- Choose a Category --</option>
                        <option value="admin">System Admin</option>
                        <option value="shelter">Shelter Manager</option>
                        <option value="inventory">Inventory Handler</option>
                        <option value="emergency">Emergency Victim</option>
                    </select>
                    <button type="button" class="btn btn-check" onclick="showRoleDetails()">Show Details</button>
                </div>
                <p id="roleInfoMessage" class="info-message"></p>
            </div>
        </section>
        <div class="hotline-banner">
            <span class="hotline-icon">🚨</span>
            <div class="hotline-text">
                <strong>National Disaster Helpline: 1090 / 999</strong>
                <span>Stay Informed & Stay Safe During Emergency Operations</span>
            </div>
        </div>
    </main>
    <footer class="footer">
        <p>© 2026 ReliefGrid Team | Group 4 (CSC 3215 Web Tech Project)</p>
        <p>Department of CSE, AIUB</p>
    </footer>
    <script src="../js/index.js"></script>
</body>

</html>