<?php require_once __DIR__ . "/../../control/emergency/emergency_dashboard_control.php"; ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ReliefGrid - Emergency Request Victim Dashboard</title>
    <link rel="stylesheet" href="../../css/emergency/emergency_registration.css?v=2">
</head>

<body>
    <header id="emergency-navbar">
        <nav class="navbar">
            <div class="logo-container">
                <span class="logo-title">ReliefGrid</span>
                <span class="logo-sub">Emergency Request Victim Dashboard</span>
            </div>
            <div class="nav-links">
                <a href="../home.php" class="btn-nav-outline">Home</a>
                <a href="emergency_registration.php" class="btn-nav-outline">New Request</a>
                <a href="../../control/logout_control.php" class="btn-nav">Logout</a>
            </div>
        </nav>
    </header>

    <main class="container dashboard-container">
        <div class="registration-card">
            <div class="card-title-bar">
                <h2>Welcome, <?php echo htmlspecialchars($fullname); ?></h2>
                <p>
                    Location: <?php echo htmlspecialchars($location); ?> |
                    Urgency: <?php echo htmlspecialchars(ucfirst($urgency)); ?> |
                    Email: <?php echo htmlspecialchars($email); ?> |
                    Last Cookie Visit: <?php echo htmlspecialchars($lastVisitCookie); ?>
                </p>
            </div>

            <div class="emergency-form">
                <?php if ($updateSuccess !== ""): ?>
                    <p class="alert-success"><?php echo htmlspecialchars($updateSuccess); ?></p>
                <?php endif; ?>
                <?php if ($updateError !== ""): ?>
                    <p class="alert-error"><?php echo htmlspecialchars($updateError); ?></p>
                <?php endif; ?>

                <form action="" method="post" novalidate>
                    <fieldset class="form-fieldset">
                        <legend>My Emergency Request (Read / Update / Delete)</legend>
                        <div class="form-grid">
                            <div class="form-group">
                                <label for="fullname">Full Name *</label>
                                <input type="text" id="fullname" name="fullname" value="<?php echo htmlspecialchars($fullname); ?>">
                            </div>

                            <div class="form-group">
                                <label for="phone">Contact Phone Number *</label>
                                <input type="text" id="phone" name="phone" value="<?php echo htmlspecialchars($phone); ?>">
                            </div>

                            <div class="form-group full-width">
                                <label for="email">Email Address *</label>
                                <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($email); ?>">
                            </div>

                            <div class="form-group">
                                <label for="location">Affected Location / Area *</label>
                                <input type="text" id="location" name="location" value="<?php echo htmlspecialchars($location); ?>">
                            </div>

                            <div class="form-group">
                                <label for="familysize">Family Size (1 - 30) *</label>
                                <input type="number" id="familysize" name="familysize" min="1" max="30" value="<?php echo htmlspecialchars($familysize); ?>">
                            </div>

                            <div class="form-group">
                                <label for="urgency">Urgency / Severity Level *</label>
                                <select id="urgency" name="urgency">
                                    <option value="low" <?php echo ($urgency === "low") ? "selected" : ""; ?>>Low</option>
                                    <option value="medium" <?php echo ($urgency === "medium") ? "selected" : ""; ?>>Medium</option>
                                    <option value="high" <?php echo ($urgency === "high") ? "selected" : ""; ?>>High</option>
                                    <option value="critical" <?php echo ($urgency === "critical") ? "selected" : ""; ?>>Critical</option>
                                </select>
                            </div>

                            <div class="form-group">
                                <label>Current Shelter / Safety Status *</label>
                                <div class="radio-group">
                                    <label><input type="radio" name="shelter_status" value="at_home" <?php echo ($shelter_status === "at_home") ? "checked" : ""; ?>> At Home</label>
                                    <label><input type="radio" name="shelter_status" value="in_shelter" <?php echo ($shelter_status === "in_shelter") ? "checked" : ""; ?>> In Shelter</label>
                                    <label><input type="radio" name="shelter_status" value="displaced" <?php echo ($shelter_status === "displaced") ? "checked" : ""; ?>> Displaced</label>
                                    <label><input type="radio" name="shelter_status" value="need_rescue" <?php echo ($shelter_status === "need_rescue") ? "checked" : ""; ?>> Need Rescue</label>
                                </div>
                            </div>

                            <div class="form-group full-width">
                                <label>Immediate Emergency Aid Required *</label>
                                <div class="checkbox-group">
                                    <label><input type="checkbox" name="emergency_aid[]" value="food" <?php echo in_array("food", $emergency_aid, true) ? "checked" : ""; ?>> Food & Water</label>
                                    <label><input type="checkbox" name="emergency_aid[]" value="medical" <?php echo in_array("medical", $emergency_aid, true) ? "checked" : ""; ?>> Medical Aid</label>
                                    <label><input type="checkbox" name="emergency_aid[]" value="shelter" <?php echo in_array("shelter", $emergency_aid, true) ? "checked" : ""; ?>> Shelter / Clothing</label>
                                    <label><input type="checkbox" name="emergency_aid[]" value="rescue" <?php echo in_array("rescue", $emergency_aid, true) ? "checked" : ""; ?>> Rescue Support</label>
                                </div>
                            </div>

                            <div class="form-group full-width">
                                <label for="notes">Additional Notes</label>
                                <textarea id="notes" name="notes"><?php echo htmlspecialchars($notes); ?></textarea>
                            </div>
                        </div>
                    </fieldset>

                    <div class="form-actions">
                        <button type="submit" name="update_request" class="btn btn-primary">Update Request</button>
                        <button type="button" id="openDeleteConfirmBtn" class="btn btn-danger" onclick="toggleDeleteBox(true)">Delete Request</button>
                    </div>

                    <div id="deleteConfirmBox" style="display: none;">
                        <h3>Confirm Request Deletion</h3>
                        <p>Do you really want to permanently delete this emergency request and account?</p>
                        <p><strong>Full Name:</strong> <?php echo htmlspecialchars($fullname); ?></p>
                        <p><strong>Email:</strong> <?php echo htmlspecialchars($email); ?></p>
                        <p><strong>Location:</strong> <?php echo htmlspecialchars($location); ?></p>
                        <p><strong>Urgency:</strong> <?php echo htmlspecialchars(ucfirst($urgency)); ?></p>
                        <div class="delete-actions">
                            <button type="submit" name="delete_account" class="btn btn-danger">Yes, Delete Request</button>
                            <button type="button" class="btn btn-secondary" onclick="toggleDeleteBox(false)">No, Keep Request</button>
                        </div>
                    </div>
                </form>

                <fieldset class="form-fieldset" style="margin-top: 25px;">
                    <legend>Live Search Emergency Requests (AJAX + JSON)</legend>
                    <div class="form-grid" style="margin-bottom: 15px;">
                        <div class="form-group">
                            <label for="emergencySearchField">Search By Component</label>
                            <select id="emergencySearchField" onchange="loadEmergencyData()">
                                <option value="all">All Fields</option>
                                <option value="fullname">Full Name</option>
                                <option value="email">Email</option>
                                <option value="phone">Phone</option>
                                <option value="location">Location</option>
                                <option value="urgency">Urgency</option>
                                <option value="shelter_status">Shelter Status</option>
                                <option value="emergency_aid">Aid Needed</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="emergencySearchKey">Search Keyword (No Page Reload)</label>
                            <input type="text" id="emergencySearchKey" onkeyup="loadEmergencyData()" placeholder="Type name, location, urgency, status, or aid...">
                        </div>
                    </div>
                    <p id="emergencySearchStatus" class="search-status"></p>
                    <div class="table-wrapper">
                        <table class="directory-table">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Full Name</th>
                                    <th>Phone</th>
                                    <th>Email</th>
                                    <th>Location</th>
                                    <th>Family</th>
                                    <th>Urgency</th>
                                    <th>Status</th>
                                    <th>Aid Needed</th>
                                </tr>
                            </thead>
                            <tbody id="emergencySearchResultsBody"></tbody>
                        </table>
                    </div>
                </fieldset>

                <fieldset class="form-fieldset">
                    <legend>Other Project Portals</legend>
                    <div class="portal-links">
                        <a href="../admin/admin_registration.php">System Admin Portal</a>
                        <a href="../shelter/shelter_registration.php">Shelter Manager Portal</a>
                        <a href="../inventory/inventory_registration.php">Inventory Handler Portal</a>
                    </div>
                </fieldset>
            </div>
        </div>
    </main>

    <footer class="footer">
        <p>&copy; 2026 ReliefGrid Disaster Management System | Emergency Victim Module</p>
    </footer>

    <script src="../../js/emergency/emergency_search.js"></script>
    <script>
        function toggleDeleteBox(show) {
            var box = document.getElementById("deleteConfirmBox");
            if (!box) {
                return;
            }
            box.style.display = show ? "block" : "none";
        }
    </script>
</body>

</html>
