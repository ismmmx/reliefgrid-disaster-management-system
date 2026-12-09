<?php include __DIR__ . "/../../control/emergency/emergency_registration_control.php"; ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ReliefGrid - Emergency Request Victim Registration</title>
    <link rel="stylesheet" href="../../css/emergency/emergency_registration.css">
</head>

<body>

    <header id="emergency-navbar">
        <nav class="navbar">
            <div class="logo-container">
                <span class="logo-title">ReliefGrid</span>
                <span class="logo-sub">Emergency Request Victim Module</span>
            </div>
            <div class="nav-links">
                <a href="../../index.php" class="btn-nav-outline">Home</a>
                <a href="../login.php" class="btn-nav">Login</a>
            </div>
        </nav>
    </header>

    <main class="container">
        <div class="registration-card">
            <div class="card-title-bar">
                <h2>Emergency Request / Victim Registration</h2>
                <p>Submit urgent disaster relief or rescue details to ReliefGrid</p>
            </div>

            <form action="" method="post" class="emergency-form" novalidate>

                <div class="form-section">
                    <h3 class="section-heading">1. Personal & Contact Information</h3>
                    <div class="form-grid">
                        <div class="form-group">
                            <label for="fullname">Full Name:</label>
                            <input type="text" id="fullname" name="fullname" value="<?php echo htmlspecialchars($fullname); ?>" placeholder="e.g. Progma Hossain">
                            <span id="nameError" class="error-msg"><?php echo $fullnameError; ?></span>
                        </div>

                        <div class="form-group">
                            <label for="phone">Contact Phone Number:</label>
                            <input type="text" id="phone" name="phone" value="<?php echo htmlspecialchars($phone); ?>" placeholder="e.g. 01700000000">
                            <span id="phoneError" class="error-msg"><?php echo $phoneError; ?></span>
                        </div>

                        <div class="form-group full-width">
                            <label for="email">Email Address:</label>
                            <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($email); ?>" placeholder="e.g. example@domain.com">
                            <span id="emailError" class="error-msg"><?php echo $emailError; ?></span>
                        </div>
                    </div>
                </div>

                <div class="form-section">
                    <h3 class="section-heading">2. Disaster & Emergency Details</h3>
                    <div class="form-grid">
                        <div class="form-group">
                            <label for="location">Affected Location / Area:</label>
                            <input type="text" id="location" name="location" value="<?php echo htmlspecialchars($location); ?>" placeholder="e.g. Feni Sadar, Camp 2">
                            <span id="locationError" class="error-msg"><?php echo $locationError; ?></span>
                        </div>

                        <div class="form-group">
                            <label for="familysize">Family Size (1 - 30):</label>
                            <input type="number" id="familysize" name="familysize" min="1" max="30" value="<?php echo htmlspecialchars($familysize); ?>" placeholder="e.g. 4">
                            <span id="familyError" class="error-msg"><?php echo $familyError; ?></span>
                        </div>

                        <div class="form-group">
                            <label for="urgency">Urgency / Severity Level:</label>
                            <select id="urgency" name="urgency">
                                <option value="">-- Select Urgency --</option>
                                <option value="low" <?php echo ($urgency === "low") ? "selected" : ""; ?>>Low</option>
                                <option value="medium" <?php echo ($urgency === "medium") ? "selected" : ""; ?>>Medium</option>
                                <option value="high" <?php echo ($urgency === "high") ? "selected" : ""; ?>>High</option>
                                <option value="critical" <?php echo ($urgency === "critical") ? "selected" : ""; ?>>Critical</option>
                            </select>
                            <span id="urgencyError" class="error-msg"><?php echo $urgencyError; ?></span>
                        </div>

                        <div class="form-group">
                            <label>Current Shelter / Safety Status:</label>
                            <div class="radio-group">
                                <label><input type="radio" name="shelter_status" value="at_home" <?php echo ($shelter_status === "at_home") ? "checked" : ""; ?>> At Home</label>
                                <label><input type="radio" name="shelter_status" value="in_shelter" <?php echo ($shelter_status === "in_shelter") ? "checked" : ""; ?>> In Shelter</label>
                                <label><input type="radio" name="shelter_status" value="displaced" <?php echo ($shelter_status === "displaced") ? "checked" : ""; ?>> Displaced</label>
                                <label><input type="radio" name="shelter_status" value="need_rescue" <?php echo ($shelter_status === "need_rescue") ? "checked" : ""; ?>> Need Rescue</label>
                            </div>
                            <span id="statusError" class="error-msg"><?php echo $statusError; ?></span>
                        </div>

                        <div class="form-group full-width">
                            <label>Immediate Emergency Aid Required:</label>
                            <div class="checkbox-group">
                                <label><input type="checkbox" name="emergency_aid[]" value="food" <?php echo in_array("food", $emergency_aid, true) ? "checked" : ""; ?>> Food & Water</label>
                                <label><input type="checkbox" name="emergency_aid[]" value="medical" <?php echo in_array("medical", $emergency_aid, true) ? "checked" : ""; ?>> Medical Aid</label>
                                <label><input type="checkbox" name="emergency_aid[]" value="shelter" <?php echo in_array("shelter", $emergency_aid, true) ? "checked" : ""; ?>> Shelter / Clothing</label>
                                <label><input type="checkbox" name="emergency_aid[]" value="rescue" <?php echo in_array("rescue", $emergency_aid, true) ? "checked" : ""; ?>> Rescue Support</label>
                            </div>
                            <span id="aidError" class="error-msg"><?php echo $aidError; ?></span>
                        </div>

                        <div class="form-group full-width">
                            <label for="notes">Additional Notes:</label>
                            <textarea id="notes" name="notes" placeholder="Any extra details..."><?php echo htmlspecialchars($notes); ?></textarea>
                        </div>
                    </div>
                </div>

                <div class="form-section">
                    <h3 class="section-heading">3. Account Security</h3>
                    <div class="form-grid">
                        <div class="form-group">
                            <label for="password">Password:</label>
                            <input type="password" id="password" name="password" placeholder="Min 6 chars & 1 number">
                            <span id="passwordError" class="error-msg"><?php echo $passwordError; ?></span>
                        </div>

                        <div class="form-group">
                            <label for="confirm_password">Confirm Password:</label>
                            <input type="password" id="confirm_password" name="confirm_password" placeholder="Re-enter password">
                            <span id="confirmPasswordError" class="error-msg"><?php echo $confirmPasswordError; ?></span>
                        </div>
                    </div>
                </div>

                <div class="form-actions">
                    <button type="reset" class="btn btn-secondary">Clear Form</button>
                    <button type="submit" name="submit" class="btn btn-primary">Submit Emergency Request</button>
                </div>

            </form>
        </div>
    </main>

    <footer class="footer">
        <p>&copy; 2026 ReliefGrid Disaster Management System | Emergency Victim Module</p>
    </footer>

</body>

</html>