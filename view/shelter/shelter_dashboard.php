<?php include __DIR__ . "/../../control/shelter/shelter_dashboard_control.php"; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ReliefGrid - Shelter Dashboard</title>
    <link rel="stylesheet" href="../../css/shelter/shelter_registration.css?v=5">
</head>
<body>
    <header class="top-bar">
        <div class="brand-wrap">
            <span class="brand-name">ReliefGrid</span>
            <span class="brand-tag">Shelter &amp; Volunteer Dashboard</span>
        </div>
        <nav class="top-nav">
            <a href="../home.php" class="nav-ghost">Home</a>
            <a href="shelter_registration.php" class="nav-ghost">Add Shelter</a>
            <a href="../../control/logout_control.php" class="nav-solid">Logout</a>
        </nav>
    </header>

    <main class="page-wrap" style="max-width: 1120px;">
        <?php if (!empty($message)): ?>
            <div class="block-box" style="border-left-color: #15803d; margin-bottom: 1rem;">
                <strong><?php echo htmlspecialchars($message); ?></strong>
            </div>
        <?php endif; ?>

        <?php if (!empty($error)): ?>
            <div class="block-box" style="border-left-color: #b91c1c; margin-bottom: 1rem;">
                <span class="field-err"><?php echo htmlspecialchars($error); ?></span>
            </div>
        <?php endif; ?>

        <div class="sheet-card" style="margin-bottom: 1.5rem;">
            <div class="sheet-head">
                <h2>Welcome, <?php echo htmlspecialchars($profile["manager_name"] ?? $currentEmail); ?></h2>
                <p>Shelter: <?php echo htmlspecialchars($profile["shelter_name"] ?? ""); ?> | Last Visit: <?php echo htmlspecialchars($lastVisit); ?></p>
            </div>

            <form action="" method="post" enctype="multipart/form-data" class="sheet-form">
                <fieldset class="block-box">
                    <legend class="block-title">Update Shelter Profile</legend>
                    <div class="two-col">
                        <div class="field-item">
                            <label for="shelter_name">Shelter Name</label>
                            <input type="text" id="shelter_name" name="shelter_name" value="<?php echo htmlspecialchars($profile["shelter_name"] ?? ""); ?>">
                        </div>
                        <div class="field-item">
                            <label for="manager_name">Manager Name</label>
                            <input type="text" id="manager_name" name="manager_name" value="<?php echo htmlspecialchars($profile["manager_name"] ?? ""); ?>">
                        </div>
                        <div class="field-item">
                            <label for="email">Email</label>
                            <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($profile["email"] ?? ""); ?>">
                        </div>
                        <div class="field-item">
                            <label for="phone">Phone</label>
                            <input type="tel" id="phone" name="phone" value="<?php echo htmlspecialchars($profile["phone"] ?? ""); ?>">
                        </div>
                        <div class="field-item">
                            <label for="nid">NID</label>
                            <input type="text" id="nid" name="nid" value="<?php echo htmlspecialchars($profile["nid"] ?? ""); ?>">
                        </div>
                        <div class="field-item">
                            <label for="dob">Date of Birth</label>
                            <input type="date" id="dob" name="dob" value="<?php echo htmlspecialchars($profile["dob"] ?? ""); ?>">
                        </div>
                        <div class="field-item">
                            <label for="gender">Gender</label>
                            <select id="gender" name="gender">
                                <?php $g = $profile["gender"] ?? "Male"; ?>
                                <option value="Male" <?php echo $g === "Male" ? "selected" : ""; ?>>Male</option>
                                <option value="Female" <?php echo $g === "Female" ? "selected" : ""; ?>>Female</option>
                                <option value="Other" <?php echo $g === "Other" ? "selected" : ""; ?>>Other</option>
                            </select>
                        </div>
                        <div class="field-item">
                            <label for="zone">Zone</label>
                            <select id="zone" name="zone">
                                <?php $z = $profile["zone"] ?? "Dhaka"; ?>
                                <option value="Dhaka" <?php echo $z === "Dhaka" ? "selected" : ""; ?>>Dhaka</option>
                                <option value="Sylhet" <?php echo $z === "Sylhet" ? "selected" : ""; ?>>Sylhet</option>
                                <option value="Chattogram" <?php echo $z === "Chattogram" ? "selected" : ""; ?>>Chattogram</option>
                                <option value="Khulna" <?php echo $z === "Khulna" ? "selected" : ""; ?>>Khulna</option>
                            </select>
                        </div>
                        <div class="field-item">
                            <label for="capacity">Capacity</label>
                            <input type="number" id="capacity" name="capacity" value="<?php echo htmlspecialchars($profile["capacity"] ?? "100"); ?>">
                        </div>
                        <div class="field-item">
                            <label for="shelter_type">Shelter Type</label>
                            <select id="shelter_type" name="shelter_type">
                                <?php $t = $profile["shelter_type"] ?? "School"; ?>
                                <option value="School" <?php echo $t === "School" ? "selected" : ""; ?>>School</option>
                                <option value="Cyclone Center" <?php echo $t === "Cyclone Center" ? "selected" : ""; ?>>Cyclone Center</option>
                                <option value="Community Hall" <?php echo $t === "Community Hall" ? "selected" : ""; ?>>Community Hall</option>
                                <option value="Temporary Camp" <?php echo $t === "Temporary Camp" ? "selected" : ""; ?>>Temporary Camp</option>
                            </select>
                        </div>
                        <div class="field-item">
                            <label for="shelter_address">Address</label>
                            <input type="text" id="shelter_address" name="shelter_address" value="<?php echo htmlspecialchars($profile["shelter_address"] ?? ""); ?>">
                        </div>
                        <div class="field-item">
                            <label for="shelter_doc">Replace Document (optional)</label>
                            <input type="file" id="shelter_doc" name="shelter_doc" class="file-box">
                        </div>
                    </div>
                </fieldset>

                <div class="action-row">
                    <button type="submit" name="update_profile" class="btn-save">Update Profile</button>
                    <button type="submit" name="delete_account" class="btn-reset" onclick="return confirm('Delete this shelter account?');">Delete Account</button>
                </div>
            </form>
        </div>

        <div class="sheet-card">
            <div class="sheet-head">
                <h2>Shelter Directory &amp; Live Search</h2>
                <p>Search registered shelters by name, manager, email, or zone</p>
            </div>

            <div class="sheet-form">
                <div class="two-col" style="margin-bottom: 1rem;">
                    <div class="field-item">
                        <label for="shelterSearchInput">Search Keyword</label>
                        <input type="text" id="shelterSearchInput" placeholder="Type shelter name, manager, email, or zone...">
                    </div>
                    <div class="field-item">
                        <label for="shelterSearchField">Search In</label>
                        <select id="shelterSearchField">
                            <option value="all">All Fields</option>
                            <option value="zone">Zone Only</option>
                        </select>
                    </div>
                </div>

                <div style="overflow-x: auto;">
                    <table style="width: 100%; border-collapse: collapse; background: #fff;">
                        <thead>
                            <tr style="background: #1f2937; color: #fbbf24; text-align: left;">
                                <th style="padding: 0.65rem;">Shelter</th>
                                <th style="padding: 0.65rem;">Manager</th>
                                <th style="padding: 0.65rem;">Email</th>
                                <th style="padding: 0.65rem;">Phone</th>
                                <th style="padding: 0.65rem;">Zone</th>
                                <th style="padding: 0.65rem;">Capacity</th>
                                <th style="padding: 0.65rem;">Type</th>
                            </tr>
                        </thead>
                        <tbody id="shelterSearchResults">
                            <?php if (!empty($allRecords)): ?>
                                <?php foreach ($allRecords as $row): ?>
                                    <tr style="border-bottom: 1px solid #e2e8f0;">
                                        <td style="padding: 0.6rem;"><?php echo htmlspecialchars($row["shelter_name"]); ?></td>
                                        <td style="padding: 0.6rem;"><?php echo htmlspecialchars($row["manager_name"]); ?></td>
                                        <td style="padding: 0.6rem;"><?php echo htmlspecialchars($row["email"]); ?></td>
                                        <td style="padding: 0.6rem;"><?php echo htmlspecialchars($row["phone"]); ?></td>
                                        <td style="padding: 0.6rem;"><?php echo htmlspecialchars($row["zone"]); ?></td>
                                        <td style="padding: 0.6rem;"><?php echo htmlspecialchars($row["capacity"]); ?></td>
                                        <td style="padding: 0.6rem;"><?php echo htmlspecialchars($row["shelter_type"]); ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr><td colspan="7" style="padding: 0.75rem; text-align: center;">No records found.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </main>

    <footer class="bottom-bar">
        <p>&copy; 2026 ReliefGrid Disaster Management System | Shelter Module</p>
    </footer>

    <script src="../../js/shelter/shelter_search.js"></script>
</body>
</html>