<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION["role"]) || $_SESSION["role"] !== "shelter" || !isset($_SESSION["shelter_email"])) {
    header("Location: ../login.php");
    exit();
}

require_once __DIR__ . "/../../model/db.php";

$currentEmail = $_SESSION["shelter_email"];
$lastVisit = $_COOKIE["shelter_last_visit"] ?? "First visit";
setcookie("shelter_last_visit", date("Y-m-d H:i:s"), time() + (86400 * 30), "/");

$mydb = new mydb();
$connobj = $mydb->openConn();

$message = "";
if (isset($_SESSION["flash_message"])) {
    $message = $_SESSION["flash_message"];
    unset($_SESSION["flash_message"]);
}
$error = "";

if (isset($_POST["update_profile"])) {
    $shelter_name = trim($_POST["shelter_name"] ?? "");
    $manager_name = trim($_POST["manager_name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $phone = trim($_POST["phone"] ?? "");
    $nid = trim($_POST["nid"] ?? "");
    $dob = trim($_POST["dob"] ?? "");
    $gender = trim($_POST["gender"] ?? "");
    $zone = trim($_POST["zone"] ?? "");
    $capacity = (int)($_POST["capacity"] ?? 0);
    $shelter_type = trim($_POST["shelter_type"] ?? "");
    $shelter_address = trim($_POST["shelter_address"] ?? "");

    if (
        empty($shelter_name) || empty($manager_name) || empty($email) || empty($phone) ||
        empty($nid) || empty($dob) || empty($gender) || empty($zone) ||
        $capacity < 10 || empty($shelter_type) || empty($shelter_address)
    ) {
        $error = "All fields are required to update (capacity must be at least 10).";
    } else {
        $existing = $mydb->getShelterByEmail($connobj, $currentEmail);
        $shelter_doc = $existing["shelter_doc"] ?? "";

        if (isset($_FILES["shelter_doc"]) && $_FILES["shelter_doc"]["error"] === UPLOAD_ERR_OK) {
            $ext = strtolower(pathinfo($_FILES["shelter_doc"]["name"], PATHINFO_EXTENSION));
            if (in_array($ext, ["jpg", "jpeg", "png", "pdf", "avif"], true) && $_FILES["shelter_doc"]["size"] <= 2 * 1024 * 1024) {
                $uploadDir = __DIR__ . "/../../uploads/shelter/";
                if (!is_dir($uploadDir)) {
                    mkdir($uploadDir, 0777, true);
                }
                $cleanName = preg_replace("/[^A-Za-z0-9._-]/", "", basename($_FILES["shelter_doc"]["name"]));
                $safeName = time() . "_" . $cleanName;
                if (move_uploaded_file($_FILES["shelter_doc"]["tmp_name"], $uploadDir . $safeName)) {
                    $shelter_doc = "uploads/shelter/" . $safeName;
                }
            }
        }

        $updated = $mydb->updateShelterByEmail(
            $connobj,
            $currentEmail,
            $shelter_name,
            $manager_name,
            $email,
            $phone,
            $zone,
            $capacity,
            $shelter_type,
            $shelter_address,
            $shelter_doc
        );

        if ($updated) {
            $_SESSION["shelter_email"] = $email;
            $_SESSION["shelter_name"] = $shelter_name;
            $_SESSION["manager_name"] = $manager_name;
            $currentEmail = $email;
            $_SESSION["flash_message"] = "Profile updated successfully.";
            header("Location: shelter_dashboard.php");
            exit();
        } else {
            $error = "Failed to update shelter profile.";
        }
    }
}

if (isset($_POST["delete_account"])) {
    $deleted = $mydb->deleteShelterByEmail($connobj, $currentEmail);
    $mydb->closeConn($connobj);

    if ($deleted) {
        session_unset();
        session_destroy();
        header("Location: ../login.php");
        exit();
    } else {
        $error = "Failed to delete account.";
    }
}

$profile = $mydb->getShelterByEmail($connobj, $currentEmail);
$allRecords = $mydb->getAllShelters($connobj);
$mydb->closeConn($connobj);
?>