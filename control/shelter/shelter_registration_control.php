<?php
require_once __DIR__ . "/../../model/db.php";

$shelterNameError = $managerNameError = $emailError = $phoneError = $zoneError = $fileError = $hasError = "";
$dbError = "";

if (isset($_POST["submit"])) {
    $shelterName    = trim($_POST["shelter_name"] ?? "");
    $managerName    = trim($_POST["manager_name"] ?? "");
    $email          = trim($_POST["email"] ?? "");
    $phone          = trim($_POST["phone"] ?? "");
    $nid            = trim($_POST["nid"] ?? "");
    $dob            = trim($_POST["dob"] ?? "");
    $gender         = trim($_POST["gender"] ?? "Male");
    $password       = $_POST["password"] ?? "";
    $zone           = $_POST["zone"] ?? "";
    $capacity       = (int)($_POST["capacity"] ?? 100);
    $shelterType    = trim($_POST["shelter_type"] ?? "School");
    $shelterAddress = trim($_POST["shelter_address"] ?? "");

    if (empty($shelterName)) {
        $shelterNameError = "Shelter name is required.";
        $hasError = 1;
    } elseif (strlen($shelterName) < 3 || !preg_match("/^[a-zA-Z0-9 ]+$/", $shelterName)) {
        $shelterNameError = "Shelter name must be at least 3 characters and contain letters, numbers, and spaces only.";
        $hasError = 1;
    }

    if (empty($managerName)) {
        $managerNameError = "Manager name is required.";
        $hasError = 1;
    } elseif (!preg_match("/^[a-zA-Z ]+$/", $managerName)) {
        $managerNameError = "Manager name must contain only letters and spaces.";
        $hasError = 1;
    }

    if (empty($email)) {
        $emailError = "Email is required.";
        $hasError = 1;
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $emailError = "Invalid email format.";
        $hasError = 1;
    }

    if (empty($phone)) {
        $phoneError = "Phone number is required.";
        $hasError = 1;
    } elseif (!ctype_digit($phone) || strlen($phone) !== 11) {
        $phoneError = "Phone number must contain exactly 11 digits.";
        $hasError = 1;
    }

    if (empty($zone)) {
        $zoneError = "Please select a zone.";
        $hasError = 1;
    } elseif (!in_array($zone, ["Dhaka", "Sylhet", "Chattogram", "Khulna"], true)) {
        $zoneError = "Invalid zone selection.";
        $hasError = 1;
    }

    if (!isset($_FILES["shelter_doc"]) || $_FILES["shelter_doc"]["error"] == UPLOAD_ERR_NO_FILE) {
        $fileError = "Please upload a document or photo.";
        $hasError = 1;
    } elseif ($_FILES["shelter_doc"]["error"] != UPLOAD_ERR_OK) {
        $fileError = "File upload failed.";
        $hasError = 1;
    } else {
        $fileType = mime_content_type($_FILES["shelter_doc"]["tmp_name"]);
        if ($fileType != "image/jpeg" && $fileType != "image/png" && $fileType != "application/pdf") {
            $fileError = "Only JPG, PNG, and PDF files are allowed.";
            $hasError = 1;
        }
        if ($_FILES["shelter_doc"]["size"] > 2 * 1024 * 1024) {
            $fileError = "File size must not exceed 2 MB.";
            $hasError = 1;
        }
    }

    if (empty($hasError)) {
        $uploadDir = __DIR__ . "/../../uploads/shelter/";
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }
        $fileName = time() . "_" . basename($_FILES["shelter_doc"]["name"]);
        $targetFile = $uploadDir . $fileName;
        move_uploaded_file($_FILES["shelter_doc"]["tmp_name"], $targetFile);

        // Save to database
        $mydb = new mydb();
        $connobj = $mydb->openConn();
        $ok = $mydb->insertShelter(
            $connobj,
            $shelterName,
            $managerName,
            $email,
            $phone,
            $nid,
            $dob,
            $gender,
            $password,
            $zone,
            $capacity,
            $shelterType,
            $shelterAddress,
            $fileName
        );
        $mydb->closeConn($connobj);

        if ($ok) {
            header("Location: ../submit.php");
            exit();
        } else {
            $dbError = "Failed to save shelter record. Maybe this email is already registered.";
        }
    }
}
?>