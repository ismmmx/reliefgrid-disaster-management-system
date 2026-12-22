<?php
require_once __DIR__ . "/../../model/db.php";

$fullnameError = $phoneError = $emailError = $passwordError = $confirmPasswordError = "";
$locationError = $familyError = $aidError = $statusError = $urgencyError = $hasError = "";

$fullname = $phone = $email = $location = $familysize = $urgency = $notes = "";
$emergency_aid = [];
$shelter_status = "";

if (isset($_POST["submit"])) {
    $fullname = trim($_POST["fullname"] ?? "");
    $phone = trim($_POST["phone"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";
    $confirm_password = $_POST["confirm_password"] ?? "";
    $location = trim($_POST["location"] ?? "");
    $familysize = trim($_POST["familysize"] ?? "");
    $urgency = trim($_POST["urgency"] ?? "");
    $notes = trim($_POST["notes"] ?? "");
    $emergency_aid = $_POST["emergency_aid"] ?? [];
    $shelter_status = trim($_POST["shelter_status"] ?? "");

    if (empty($fullname)) {
        $fullnameError = "Name cannot be empty";
        $hasError = 1;
    } elseif (strlen($fullname) < 3 || !preg_match("/^[A-Za-z\s.]+$/", $fullname)) {
        $fullnameError = "Name must be at least 3 chars and contain only letters";
        $hasError = 1;
    }

    if (empty($phone)) {
        $phoneError = "Phone number cannot be empty";
        $hasError = 1;
    } elseif (!ctype_digit($phone) || strlen($phone) !== 11 || !preg_match("/^01[0-9]{9}$/", $phone)) {
        $phoneError = "Enter a valid 11-digit phone number (01XXXXXXXXX)";
        $hasError = 1;
    }

    if (empty($email)) {
        $emailError = "Email cannot be empty";
        $hasError = 1;
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $emailError = "Enter a valid email address";
        $hasError = 1;
    }

    if (empty($password)) {
        $passwordError = "Password cannot be empty";
        $hasError = 1;
    } elseif (strlen($password) < 6 || !preg_match("/[0-9]/", $password)) {
        $passwordError = "Password is too weak (min 6 chars with at least 1 number)";
        $hasError = 1;
    }

    if (empty($confirm_password)) {
        $confirmPasswordError = "Please confirm your password";
        $hasError = 1;
    } elseif ($password !== $confirm_password) {
        $confirmPasswordError = "Passwords do not match";
        $hasError = 1;
    }

    if (empty($location)) {
        $locationError = "Current location/area cannot be empty";
        $hasError = 1;
    } elseif (strlen($location) < 5 || !preg_match("/^[A-Za-z0-9\s,.-]+$/", $location)) {
        $locationError = "Enter a specific location (min 5 chars)";
        $hasError = 1;
    }

    if (empty($familysize)) {
        $familyError = "Family size is required";
        $hasError = 1;
    } elseif (!ctype_digit($familysize) || (int)$familysize < 1 || (int)$familysize > 30) {
        $familyError = "Enter a valid family size between 1 and 30";
        $hasError = 1;
    }

    $allowedAid = ["food", "medical", "shelter", "rescue"];
    if (empty($emergency_aid) || !is_array($emergency_aid)) {
        $aidError = "Select at least one emergency assistance type";
        $hasError = 1;
    } else {
        foreach ($emergency_aid as $aidItem) {
            if (!in_array($aidItem, $allowedAid, true)) {
                $aidError = "Invalid assistance option selected";
                $hasError = 1;
                break;
            }
        }
    }

    $allowedStatus = ["at_home", "in_shelter", "displaced", "need_rescue"];
    if (empty($shelter_status)) {
        $statusError = "Please select your current shelter/safety status";
        $hasError = 1;
    } elseif (!in_array($shelter_status, $allowedStatus, true)) {
        $statusError = "Invalid shelter status selected";
        $hasError = 1;
    }

    $allowedUrgency = ["low", "medium", "high", "critical"];
    if (empty($urgency)) {
        $urgencyError = "Please select an emergency urgency level";
        $hasError = 1;
    } elseif (!in_array($urgency, $allowedUrgency, true)) {
        $urgencyError = "Invalid urgency level selected";
        $hasError = 1;
    }

    if (empty($hasError)) {
        $mydb = new mydb();
        $connobj = $mydb->openConn();

        if ($mydb->emergencyEmailExists($connobj, $email)) {
            $emailError = "This email is already registered.";
            $hasError = 1;
            $mydb->closeConn($connobj);
        } else {
            $emergencyAidList = implode(",", $emergency_aid);
            $inserted = $mydb->insertEmergencyRequest(
                $connobj,
                $fullname,
                $phone,
                $email,
                $password,
                $location,
                $familysize,
                $urgency,
                $shelter_status,
                $emergencyAidList,
                $notes
            );
            $mydb->closeConn($connobj);

            if ($inserted) {
                header("Location: ../../view/login.php");
                exit();
            } else {
                $emailError = "Failed to save emergency request. Please try again.";
            }
        }
    }
}
