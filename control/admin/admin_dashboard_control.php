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
