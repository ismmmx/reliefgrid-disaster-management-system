<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION["emergency_email"]) || ($_SESSION["role"] ?? "") !== "emergency") {
    header("Location: ../login.php");
    exit();
}

require_once __DIR__ . "/../../model/db.php";

$lastVisitCookie = $_COOKIE["emergency_last_visit"] ?? "First visit";
setcookie("emergency_last_visit", date("Y-m-d H:i:s"), time() + 86400, "/");

$mydb = new mydb();
$connobj = $mydb->openConn();

$currentEmail = $_SESSION["emergency_email"];
$request = $mydb->getEmergencyByEmail($connobj, $currentEmail);

if (!$request) {
    $mydb->closeConn($connobj);
    header("Location: ../login.php");
    exit();
}

$updateSuccess = "";
$updateError = "";

$requestId = $request["id"];
$fullname = $request["fullname"];
$phone = $request["phone"];
$email = $request["email"];
$location = $request["location"];
$familysize = (string) $request["familysize"];
$urgency = $request["urgency"];
$shelter_status = $request["shelter_status"];
$emergency_aid = ($request["emergency_aid"] !== "")
    ? array_map("trim", explode(",", $request["emergency_aid"]))
    : [];
$notes = $request["notes"] ?? "";

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["delete_account"])) {
    $deleted = $mydb->deleteEmergencyRequest($connobj, $currentEmail);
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
        $updateError = "Failed to delete emergency request.";
    }
}

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["update_request"])) {
    $fullname = trim($_POST["fullname"] ?? "");
    $phone = trim($_POST["phone"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $location = trim($_POST["location"] ?? "");
    $familysize = trim($_POST["familysize"] ?? "");
    $urgency = trim($_POST["urgency"] ?? "");
    $shelter_status = trim($_POST["shelter_status"] ?? "");
    $emergency_aid = $_POST["emergency_aid"] ?? [];
    $notes = trim($_POST["notes"] ?? "");

    $allowedAid = ["food", "medical", "shelter", "rescue"];
    $allowedStatus = ["at_home", "in_shelter", "displaced", "need_rescue"];
    $allowedUrgency = ["low", "medium", "high", "critical"];

    $aidValid = is_array($emergency_aid) && count($emergency_aid) > 0;
    if ($aidValid) {
        foreach ($emergency_aid as $aidItem) {
            if (!in_array($aidItem, $allowedAid, true)) {
                $aidValid = false;
                break;
            }
        }
    }

    if (empty($fullname) || strlen($fullname) < 3 || !preg_match("/^[A-Za-z\s.]+$/", $fullname)) {
        $updateError = "Full name must be at least 3 characters and contain only letters.";
    } elseif (!ctype_digit($phone) || strlen($phone) !== 11 || !preg_match("/^01[0-9]{9}$/", $phone)) {
        $updateError = "Phone number must be 11 digits starting with 01.";
    } elseif (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $updateError = "A valid email address is required.";
    } elseif (empty($location) || strlen($location) < 5 || !preg_match("/^[A-Za-z0-9\s,.-]+$/", $location)) {
        $updateError = "Location must be at least 5 characters.";
    } elseif (!ctype_digit($familysize) || (int) $familysize < 1 || (int) $familysize > 30) {
        $updateError = "Family size must be a number between 1 and 30.";
    } elseif (!in_array($urgency, $allowedUrgency, true)) {
        $updateError = "Invalid urgency level selected.";
    } elseif (!in_array($shelter_status, $allowedStatus, true)) {
        $updateError = "Invalid shelter/safety status selected.";
    } elseif (!$aidValid) {
        $updateError = "Select at least one valid emergency aid type.";
    } elseif ($email !== $currentEmail && $mydb->emergencyEmailExists($connobj, $email)) {
        $updateError = "That email address is already used by another request.";
    } else {
        $aidList = implode(",", $emergency_aid);
        $updated = $mydb->updateEmergencyRequest(
            $connobj,
            $currentEmail,
            $fullname,
            $phone,
            $email,
            $location,
            $familysize,
            $urgency,
            $shelter_status,
            $aidList,
            $notes
        );

        if ($updated) {
            $_SESSION["emergency_name"] = $fullname;
            $_SESSION["emergency_email"] = $email;
            $_SESSION["emergency_location"] = $location;
            $_SESSION["emergency_urgency"] = $urgency;
            $currentEmail = $email;
            $updateSuccess = "Emergency request updated successfully.";
        } else {
            $updateError = "Failed to update emergency request in database.";
        }
    }
}

$mydb->closeConn($connobj);
?>