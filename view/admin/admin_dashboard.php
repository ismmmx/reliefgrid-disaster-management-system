<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION["admin_email"]) || ($_SESSION["role"] ?? "") !== "admin") {
    header("Location: ../login.php");
    exit();
}

require_once __DIR__ . "/../../model/db.php";

$lastVisitCookie = $_COOKIE["admin_last_visit"] ?? "First visit";
setcookie("admin_last_visit", date("Y-m-d H:i:s"), time() + 86400, "/");

$mydb = new mydb();
$connobj = $mydb->openConn();

$currentEmail = $_SESSION["admin_email"];
$admin = $mydb->getAdminByEmail($connobj, $currentEmail);

if (!$admin) {
    $mydb->closeConn($connobj);
    header("Location: ../login.php");
    exit();
}

$updateSuccess = "";
$updateError = "";

$fullname = $admin["fullname"];
$email = $admin["email"];
$phone = $admin["phone"];
$dob = $admin["dob"];
$region = $admin["region"];
$gender = $admin["gender"];
$secret_key = $admin["secret_key"];
$id_proof = $admin["id_proof"];
$address = $admin["address"];

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["delete_account"])) {
    $deleted = $mydb->deleteAdminByEmail($connobj, $currentEmail);
    $mydb->closeConn($connobj);

    if ($deleted) {
        $_SESSION = [];
        if (ini_get("session.use_cookies")) {
            $params = session_get_cookie_params();
            setcookie(
                session_name(),
                "",
                time() - 42000,
                $params["path"],
                $params["domain"],
                $params["secure"],
                $params["httponly"]
            );
        }
        session_destroy();
        header("Location: ../login.php");
        exit();
    } else {
        $mydb = new mydb();
        $connobj = $mydb->openConn();
        $updateError = "Failed to delete administrator account.";
    }
}

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["update_profile"])) {
    $fullname = trim($_POST["fullname"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $phone = trim($_POST["phone"] ?? "");
    $dob = trim($_POST["dob"] ?? "");
    $region = trim($_POST["region"] ?? "");
    $gender = $_POST["gender"] ?? "";
    $secret_key = trim($_POST["secret_key"] ?? "");
    $address = trim($_POST["address"] ?? "");

    if (empty($fullname) || strlen($fullname) < 3) {
        $updateError = "Full name must be at least 3 characters.";
    } elseif (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $updateError = "Valid email address is required.";
    } elseif (!ctype_digit($phone) || !preg_match("/^01[0-9]{9}$/", $phone)) {
        $updateError = "Phone number must contain 11 digits starting with 01.";
    } elseif (empty($dob)) {
        $updateError = "Date of birth is required.";
    } elseif (empty($region) || strlen($region) < 3) {
        $updateError = "Region must be at least 3 characters.";
    } elseif (!in_array($gender, ["Male", "Female", "Other"], true)) {
        $updateError = "Invalid gender selection.";
    } elseif (empty($secret_key) || !str_starts_with($secret_key, "ADMIN")) {
        $updateError = "Token must start with ADMIN.";
    } elseif (empty($address) || strlen($address) < 10) {
        $updateError = "Address must be at least 10 characters.";
    } else {
        $newProof = $id_proof;
        if (isset($_FILES["id_proof"]) && $_FILES["id_proof"]["error"] !== UPLOAD_ERR_NO_FILE) {
            if ($_FILES["id_proof"]["error"] === UPLOAD_ERR_OK) {
                $fileType = mime_content_type($_FILES["id_proof"]["tmp_name"]);
                $ext = strtolower(pathinfo($_FILES["id_proof"]["name"], PATHINFO_EXTENSION));
                $allowedMimeTypes = ["application/pdf", "image/jpeg", "image/png", "image/avif"];
                $allowedExtensions = ["pdf", "jpg", "jpeg", "png", "avif"];

                if (in_array($fileType, $allowedMimeTypes, true) || in_array($ext, $allowedExtensions, true)) {
                    if ($_FILES["id_proof"]["size"] <= 2 * 1024 * 1024) {
                        $uploadDir = __DIR__ . "/../../uploads/admin/";
                        if (!is_dir($uploadDir)) {
                            mkdir($uploadDir, 0777, true);
                            chmod($uploadDir, 0777);
                        }
                        $cleanName = preg_replace("/[^A-Za-z0-9._-]/", "_", basename($_FILES["id_proof"]["name"]));
                        $safeFileName = time() . "_" . $cleanName;
                        $targetPath = $uploadDir . $safeFileName;
                        if (is_uploaded_file($_FILES["id_proof"]["tmp_name"]) && move_uploaded_file($_FILES["id_proof"]["tmp_name"], $targetPath)) {
                            $newProof = "uploads/admin/" . $safeFileName;
                        } else {
                            $updateError = "Could not move uploaded file.";
                        }
                    } else {
                        $updateError = "File size must not exceed 2 MB.";
                    }
                } else {
                    $updateError = "Only PDF, JPG, PNG and AVIF files are allowed.";
                }
            } else {
                $updateError = "File upload failed.";
            }
        }

        if ($updateError === "") {
            $updated = $mydb->updateAdminByEmail(
                $connobj,
                $currentEmail,
                $fullname,
                $email,
                $phone,
                $dob,
                $region,
                $gender,
                $secret_key,
                $newProof,
                $address
            );

            if ($updated) {
                $_SESSION["admin_name"] = $fullname;
                $_SESSION["admin_email"] = $email;
                $_SESSION["admin_region"] = $region;
                $id_proof = $newProof;
                $updateSuccess = "Administrator profile updated successfully.";
            } else {
                $updateError = "Failed to update profile in database.";
            }
        }
    }
}

$mydb->closeConn($connobj);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ReliefGrid - System Admin Dashboard</title>
    <link rel="stylesheet" href="../../css/admin/admin_registration.css">
</head>

<body>
    <header class="navbar" id="admin-navbar">
        <div class="logo-container">
            <h1 class="logo-title">ReliefGrid</h1>
            <span class="logo-sub">System Admin Dashboard</span>
        </div>
        <nav class="nav-links">
            <a href="../home.php" class="btn-nav-outline">Home</a>
            <a href="admin_registration.php" class="btn-nav-outline">Register Admin</a>
            <a href="../../control/logout_control.php" class="btn-nav">Logout</a>
        </nav>
    </header>
    <main class="container">
        <div class="registration-card">
            <div class="card-title-bar">
                <h2>Welcome, <?php echo htmlspecialchars($fullname); ?></h2>
                <p>Assigned Region: <?php echo htmlspecialchars($region); ?> | Email: <?php echo htmlspecialchars($email); ?> | Last Cookie Visit: <?php echo htmlspecialchars($lastVisitCookie); ?></p>
            </div>
            <div class="admin-form">
                <?php if ($updateSuccess !== ""): ?>
                    <p style="color: #15803d; font-weight: 600; margin-bottom: 15px;"><?php echo htmlspecialchars($updateSuccess); ?></p>
                <?php endif; ?>
                <?php if ($updateError !== ""): ?>
                    <p style="color: #dc2626; font-weight: 600; margin-bottom: 15px;"><?php echo htmlspecialchars($updateError); ?></p>
                <?php endif; ?>

                <form action="" method="post" enctype="multipart/form-data" novalidate>
                    <fieldset class="form-fieldset">
                        <legend>Admin Profile & Account Management (Read / Update / Delete)</legend>
                        <div class="form-grid">
                            <div class="form-group">
                                <label for="fullname">Full Name *</label>
                                <input type="text" id="fullname" name="fullname" value="<?php echo htmlspecialchars($fullname); ?>">
                            </div>
                            <div class="form-group">
                                <label for="email">Official Email Address *</label>
                                <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($email); ?>">
                            </div>
                            <div class="form-group">
                                <label for="phone">Contact Phone Number *</label>
                                <input type="tel" id="phone" name="phone" value="<?php echo htmlspecialchars($phone); ?>">
                            </div>
                            <div class="form-group">
                                <label for="dob">Date of Birth *</label>
                                <input type="date" id="dob" name="dob" value="<?php echo htmlspecialchars($dob); ?>">
                            </div>
                            <div class="form-group">
                                <label for="region">Assigned Region / District *</label>
                                <input type="text" id="region" name="region" value="<?php echo htmlspecialchars($region); ?>">
                            </div>
                            <div class="form-group">
                                <label>Gender *</label>
                                <div class="radio-group">
                                    <label><input type="radio" name="gender" value="Male" <?php echo ($gender === "Male") ? "checked" : ""; ?>> Male</label>
                                    <label><input type="radio" name="gender" value="Female" <?php echo ($gender === "Female") ? "checked" : ""; ?>> Female</label>
                                    <label><input type="radio" name="gender" value="Other" <?php echo ($gender === "Other") ? "checked" : ""; ?>> Other</label>
                                </div>
                            </div>
                            <div class="form-group">
                                <label for="secret_key">Authorization Token *</label>
                                <input type="text" id="secret_key" name="secret_key" value="<?php echo htmlspecialchars($secret_key); ?>">
                            </div>
                            <div class="form-group">
                                <label for="id_proof">Identity Proof (PDF/JPG/PNG/AVIF)</label>
                                <input type="file" id="id_proof" name="id_proof" class="file-input">
                                <?php if (!empty($id_proof)): ?>
                                    <small>Current file: <a href="../../<?php echo htmlspecialchars($id_proof); ?>" target="_blank">View Uploaded Document</a></small>
                                <?php endif; ?>
                            </div>
                        </div>
                        <div class="form-group full-width">
                            <label for="address">Administrative Office Address *</label>
                            <textarea id="address" name="address" rows="3" style="resize:none"><?php echo htmlspecialchars($address); ?></textarea>
                        </div>
                    </fieldset>

                    <div class="form-actions">
                        <button type="submit" name="update_profile" class="btn btn-primary">Update Profile</button>
                        <button type="button" id="openDeleteConfirmBtn" class="btn btn-danger-delete" onclick="toggleDeleteBox(true)">Delete Account</button>
                    </div>

                    <div id="deleteConfirmBox" style="display: none;">
                        <h3 style="margin-top: 0; color: #b91c1c;">Confirm Account Deletion</h3>
                        <p style="margin-bottom: 10px;">Do you really want to delete this administrator account permanently?</p>
                        <p style="margin: 4px 0;"><strong>Full Name:</strong> <?php echo htmlspecialchars($fullname); ?></p>
                        <p style="margin: 4px 0;"><strong>Email:</strong> <?php echo htmlspecialchars($email); ?></p>
                        <p style="margin: 4px 0;"><strong>Phone:</strong> <?php echo htmlspecialchars($phone); ?></p>
                        <p style="margin: 4px 0;"><strong>Region:</strong> <?php echo htmlspecialchars($region); ?></p>
                        <p style="margin: 4px 0 14px 0;"><strong>Authorization Token:</strong> <?php echo htmlspecialchars($secret_key); ?></p>
                        <div style="display: flex; gap: 10px; flex-wrap: wrap;">
                            <button type="submit" name="delete_account" class="btn btn-danger-delete">Yes, Delete Account</button>
                            <button type="button" class="btn btn-secondary" onclick="toggleDeleteBox(false)">No, Keep Account</button>
                        </div>
                    </div>
                </form>

                <fieldset class="form-fieldset" style="margin-top: 25px;">
                    <legend>Live Search & Directory (AJAX + JSON)</legend>
                    <div class="form-grid" style="margin-bottom: 15px;">
                        <div class="form-group">
                            <label for="adminSearchField">Search By Component</label>
                            <select id="adminSearchField" onchange="loadAdminData()">
                                <option value="all">All Fields</option>
                                <option value="fullname">Full Name</option>
                                <option value="email">Email</option>
                                <option value="phone">Phone</option>
                                <option value="region">Region</option>
                                <option value="gender">Gender</option>
                                <option value="secret_key">Authorization Token</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="adminSearchKey">Search Keyword (No Page Reload)</label>
                            <input type="text" id="adminSearchKey" onkeyup="loadAdminData()" placeholder="Type name, email, phone, region, or token...">
                        </div>
                    </div>
                    <p id="adminSearchStatus" style="margin-bottom: 10px; font-weight: 600;"></p>
                    <div style="overflow-x: auto;">
                        <table border="1" cellpadding="8" cellspacing="0" style="width: 100%; border-collapse: collapse; background: #ffffff;">
                            <thead>
                                <tr style="background-color: #f1f5f9;">
                                    <th>ID</th>
                                    <th>Full Name</th>
                                    <th>Email</th>
                                    <th>Phone</th>
                                    <th>Region</th>
                                    <th>Gender / Token</th>
                                    <th>Document</th>
                                </tr>
                            </thead>
                            <tbody id="adminSearchResultsBody"></tbody>
                        </table>
                    </div>
                </fieldset>

                <fieldset class="form-fieldset">
                    <legend>Other Project Portals</legend>
                    <div class="portal-links">
                        <a href="../shelter/shelter_registration.php">Shelter Manager Portal</a>
                        <a href="../inventory/inventory_registration.php">Inventory Handler Portal</a>
                        <a href="../emergency/emergency_registration.php">Emergency Victim Portal</a>
                    </div>
                </fieldset>
            </div>
        </div>
    </main>
    <footer class="footer">
        <p>&copy; 2026 ReliefGrid Administrator Module</p>
    </footer>
    <script src="../../js/admin/admin_search.js"></script>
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