<?php include __DIR__ . "/../../control/shelter/shelter_registration_control.php"; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ReliefGrid - Shelter Registration</title>
    <link rel="stylesheet" href="../../css/shelter/shelter_registration.css?v=4">
</head>
<body>
    <header class="top-bar" id="shelter-topbar">
        <div class="brand-wrap">
            <span class="brand-name">ReliefGrid</span>
            <span class="brand-tag">Shelter &amp; Volunteer Portal</span>
        </div>
        <nav class="top-nav">
            <a href="../home.php" class="nav-ghost">Home</a>
            <a href="../login.php" class="nav-solid">Login</a>
        </nav>
    </header>

    <main class="page-wrap">
        <div class="sheet-card">
            <div class="sheet-head">
                <h2>Shelter &amp; Volunteer Registration</h2>
                <p>Register flood shelters, manager details, capacity, and verification documents</p>
            </div>

            <form action="" method="post" enctype="multipart/form-data" class="sheet-form" onsubmit="return validation();" novalidate>
                <fieldset class="block-box">
                    <legend class="block-title">1. Manager &amp; Personal Details</legend>
                    <div class="two-col">
                        <div class="field-item">
                            <label for="manager_name">Manager Full Name *</label>
                            <input type="text" id="manager_name" name="manager_name" value="<?php echo htmlspecialchars($_POST['manager_name'] ?? ''); ?>">
                            <span id="nameerror" class="field-err"><?php echo htmlspecialchars($managerNameError ?? ''); ?></span>
                        </div>

                        <div class="field-item">
                            <label for="email">Email Address *</label>
                            <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>">
                            <span id="emailerror" class="field-err"><?php echo htmlspecialchars($emailError ?? ''); ?></span>
                        </div>

                        <div class="field-item">
                            <label for="phone">Phone Number *</label>
                            <input type="tel" id="phone" name="phone" value="<?php echo htmlspecialchars($_POST['phone'] ?? ''); ?>">
                            <span id="phoneerror" class="field-err"><?php echo htmlspecialchars($phoneError ?? ''); ?></span>
                        </div>

                        <div class="field-item">
                            <label for="nid">NID Number *</label>
                            <input type="text" id="nid" name="nid" value="<?php echo htmlspecialchars($_POST['nid'] ?? ''); ?>">
                            <span id="niderror" class="field-err"><?php echo htmlspecialchars($nidError ?? ''); ?></span>
                        </div>

                        <div class="field-item">
                            <label for="dob">Date of Birth *</label>
                            <input type="date" id="dob" name="dob" value="<?php echo htmlspecialchars($_POST['dob'] ?? ''); ?>">
                            <span id="doberror" class="field-err"><?php echo htmlspecialchars($dobError ?? ''); ?></span>
                        </div>

                        <div class="field-item">
                            <label>Gender *</label>
                            <div class="radio-row">
                                <label><input type="radio" name="gender" value="Male" <?php echo (($_POST['gender'] ?? 'Male') === 'Male') ? 'checked' : ''; ?>> Male</label>
                                <label><input type="radio" name="gender" value="Female" <?php echo (($_POST['gender'] ?? '') === 'Female') ? 'checked' : ''; ?>> Female</label>
                                <label><input type="radio" name="gender" value="Other" <?php echo (($_POST['gender'] ?? '') === 'Other') ? 'checked' : ''; ?>> Other</label>
                            </div>
                            <span id="gendererror" class="field-err"><?php echo htmlspecialchars($genderError ?? ''); ?></span>
                        </div>
                    </div>
                </fieldset>

                <fieldset class="block-box">
                    <legend class="block-title">2. Shelter &amp; Capacity Details</legend>
                    <div class="two-col">
                        <div class="field-item">
                            <label for="shelter_name">Shelter Name *</label>
                            <input type="text" id="shelter_name" name="shelter_name" value="<?php echo htmlspecialchars($_POST['shelter_name'] ?? ''); ?>">
                            <span id="shelternameerror" class="field-err"><?php echo htmlspecialchars($shelterNameError ?? ''); ?></span>
                        </div>

                        <div class="field-item">
                            <label for="zone">Zone *</label>
                            <select id="zone" name="zone">
                                <option value="">Select Zone</option>
                                <option value="Dhaka" <?php echo (($_POST['zone'] ?? '') === 'Dhaka') ? 'selected' : ''; ?>>Dhaka</option>
                                <option value="Sylhet" <?php echo (($_POST['zone'] ?? '') === 'Sylhet') ? 'selected' : ''; ?>>Sylhet</option>
                                <option value="Chattogram" <?php echo (($_POST['zone'] ?? '') === 'Chattogram') ? 'selected' : ''; ?>>Chattogram</option>
                                <option value="Khulna" <?php echo (($_POST['zone'] ?? '') === 'Khulna') ? 'selected' : ''; ?>>Khulna</option>
                            </select>
                            <span id="zoneerror" class="field-err"><?php echo htmlspecialchars($zoneError ?? ''); ?></span>
                        </div>

                        <div class="field-item">
                            <label for="capacity">Capacity (10 - 10000) *</label>
                            <input type="number" id="capacity" name="capacity" value="<?php echo htmlspecialchars($_POST['capacity'] ?? '100'); ?>">
                            <span id="capacityerror" class="field-err"><?php echo htmlspecialchars($capacityError ?? ''); ?></span>
                        </div>

                        <div class="field-item">
                            <label for="shelter_type">Shelter Type *</label>
                            <select id="shelter_type" name="shelter_type">
                                <option value="">Select Type</option>
                                <option value="School" <?php echo (($_POST['shelter_type'] ?? '') === 'School') ? 'selected' : ''; ?>>School</option>
                                <option value="Cyclone Center" <?php echo (($_POST['shelter_type'] ?? '') === 'Cyclone Center') ? 'selected' : ''; ?>>Cyclone Center</option>
                                <option value="Community Hall" <?php echo (($_POST['shelter_type'] ?? '') === 'Community Hall') ? 'selected' : ''; ?>>Community Hall</option>
                                <option value="Temporary Camp" <?php echo (($_POST['shelter_type'] ?? '') === 'Temporary Camp') ? 'selected' : ''; ?>>Temporary Camp</option>
                            </select>
                            <span id="typeerror" class="field-err"><?php echo htmlspecialchars($typeError ?? ''); ?></span>
                        </div>
                    </div>
                </fieldset>

                <fieldset class="block-box">
                    <legend class="block-title">3. Address &amp; Verification Document</legend>
                    <div class="two-col">
                        <div class="field-item">
                            <label for="shelter_address">Shelter Address *</label>
                            <input type="text" id="shelter_address" name="shelter_address" value="<?php echo htmlspecialchars($_POST['shelter_address'] ?? ''); ?>">
                            <span id="addresserror" class="field-err"><?php echo htmlspecialchars($addressError ?? ''); ?></span>
                        </div>

                        <div class="field-item">
                            <label for="shelter_doc">Upload Document / Photo *</label>
                            <input type="file" id="shelter_doc" name="shelter_doc" class="file-box">
                            <span id="fileerror" class="field-err"><?php echo htmlspecialchars($fileError ?? ''); ?></span>
                        </div>
                    </div>
                </fieldset>

                <div class="action-row">
                    <input type="submit" name="submit" value="Register" class="btn-save">
                    <input type="reset" value="Clear Form" class="btn-reset" onclick="window.location.href=window.location.pathname;">
                </div>
            </form>
        </div>
    </main>

    <footer class="bottom-bar">
        <p>&copy; 2026 ReliefGrid Disaster Management System | Shelter Module</p>
    </footer>

    <script src="../../js/shelter/shelter_registration.js"></script>
</body>
</html>