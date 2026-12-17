<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION["role"]) || $_SESSION["role"] !== "inventory" || !isset($_SESSION["inventory_email"])) {
    header("Location: ../login.php");
    exit();
}

require_once __DIR__ . "/../../model/db.php";

$currentEmail = $_SESSION["inventory_email"];
$lastVisit = $_COOKIE["inventory_last_visit"] ?? "First visit";
setcookie("inventory_last_visit", date("Y-m-d H:i:s"), time() + (86400 * 30), "/");

$mydb = new mydb();
$connobj = $mydb->openConn();

$message = "";
if (isset($_SESSION["flash_message"])) {
    $message = $_SESSION["flash_message"];
    unset($_SESSION["flash_message"]);
}
$error = "";

if (isset($_POST["update_profile"])) {
    $fullname = trim($_POST["fullname"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $phone = trim($_POST["phone"] ?? "");
    $nid = trim($_POST["nid"] ?? "");
    $empid = trim($_POST["empid"] ?? "");
    $warehouse = trim($_POST["warehouse"] ?? "");
    $region = trim($_POST["region"] ?? "");
    $dob = $_POST["dob"] ?? "";
    $gender = $_POST["gender"] ?? "";
    $religion = $_POST["religion"] ?? "";
    $blood = $_POST["blood"] ?? "";

    if (empty($fullname) || empty($email) || empty($phone) || empty($nid) || empty($empid) || empty($warehouse) || empty($region) || empty($dob) || empty($gender) || empty($religion) || empty($blood)) {
        $error = "All fields are required to update.";
    } else {
        $updated = $mydb->updateInventoryRecord(
            $connobj,
            $currentEmail,
            $fullname,
            $email,
            $phone,
            $nid,
            $empid,
            $warehouse,
            $region,
            $dob,
            $gender,
            $religion,
            $blood
        );

        if ($updated) {
            $_SESSION["inventory_email"] = $email;
            $_SESSION["inventory_name"] = $fullname;
            $_SESSION["inventory_warehouse"] = $warehouse;
            $_SESSION["inventory_region"] = $region;
            $currentEmail = $email;
            $_SESSION["flash_message"] = "Profile updated successfully.";
            header("Location: inventory_dashboard.php");
            exit();
        } else {
            $error = "Failed to update profile.";
        }
    }
}

if (isset($_POST["delete_account"])) {
    $deleted = $mydb->deleteInventoryRecord($connobj, $currentEmail);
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

$profile = $mydb->getInventoryByEmail($connobj, $currentEmail);
$allRecords = $mydb->getAllInventoryRecords($connobj);
$mydb->closeConn($connobj);
?>