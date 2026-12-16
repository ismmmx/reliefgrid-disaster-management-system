<?php

require_once __DIR__ . "/../../model/db.php";

$nameError = $emailError = $phoneError = $dobError = $passwordError =
    $confirmPasswordError = $regionError = $genderError = $secretKeyError =
    $fileError = $addressError = $hasError = "";

$fullname = $email = $phone = $dob = $region = $gender = $secret_key = $address = "";

if (isset($_POST["clear"])) {
    $nameError = $emailError = $phoneError = $dobError = $passwordError =
        $confirmPasswordError = $regionError = $genderError = $secretKeyError =
        $fileError = $addressError = $hasError = "";
    $fullname = $email = $phone = $dob = $region = $gender = $secret_key = $address = "";
} elseif (isset($_POST["submit"])) {
    $fullname = trim($_POST["fullname"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $phone = trim($_POST["phone"] ?? "");
    $dob = trim($_POST["dob"] ?? "");
    $password = $_POST["password"] ?? "";
    $confirm_password = $_POST["confirm_password"] ?? "";
    $region = trim($_POST["region"] ?? "");
    $gender = $_POST["gender"] ?? "";
    $secret_key = trim($_POST["secret_key"] ?? "");
    $address = trim($_POST["address"] ?? "");

    if (empty($fullname)) {
        $nameError = "Full name is required.";
        $hasError = 1;
    } elseif (strlen($fullname) < 3 || !preg_match("/^[a-zA-Z\s.]+$/", $fullname)) {
        $nameError = "Name must contain only letters and spaces.";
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
    } elseif (!ctype_digit($phone) || !preg_match("/^01[0-9]{9}$/", $phone)) {
        $phoneError = "Phone number must contain 11 digits starting with 01.";
        $hasError = 1;
    }

    if (empty($dob)) {
        $dobError = "Date of birth is required.";
        $hasError = 1;
    } else {
        $dobParts = explode("-", $dob);
        $birthYear = (int) date("Y", strtotime($dob));
        $currentYear = (int) date("Y");
        if (
            count($dobParts) !== 3 ||
            !checkdate((int) $dobParts[1], (int) $dobParts[2], (int) $dobParts[0]) ||
            ($currentYear - $birthYear) < 18
        ) {
            $dobError = "Admin must be at least 18 years old.";
            $hasError = 1;
        }
    }

    if (empty($password)) {
        $passwordError = "Password is required.";
        $hasError = 1;
    } elseif (strlen($password) < 6) {
        $passwordError = "Password must contain at least 6 characters.";
        $hasError = 1;
    }

    if (empty($confirm_password)) {
        $confirmPasswordError = "Please confirm your password.";
        $hasError = 1;
    } elseif (strcmp($password, $confirm_password) !== 0) {
        $confirmPasswordError = "Passwords do not match.";
        $hasError = 1;
    }

    if (empty($region)) {
        $regionError = "Region is required.";
        $hasError = 1;
    } elseif (strlen($region) < 3) {
        $regionError = "Region must contain at least 3 characters.";
        $hasError = 1;
    }

    if (empty($gender)) {
        $genderError = "Please select your gender.";
        $hasError = 1;
    } elseif (!in_array($gender, ["Male", "Female", "Other"], true)) {
        $genderError = "Invalid gender selection.";
        $hasError = 1;
    }

    if (empty($secret_key)) {
        $secretKeyError = "Authorization token is required.";
        $hasError = 1;
    } elseif (!str_starts_with($secret_key, "ADMIN")) {
        $secretKeyError = "Token must start with ADMIN.";
        $hasError = 1;
    }

    if (!isset($_FILES["id_proof"]) || $_FILES["id_proof"]["error"] == UPLOAD_ERR_NO_FILE) {
        $fileError = "Please upload an identity document.";
        $hasError = 1;
    } elseif ($_FILES["id_proof"]["error"] != UPLOAD_ERR_OK) {
        $fileError = "File upload failed.";
        $hasError = 1;
    } else {
        $fileType = mime_content_type($_FILES["id_proof"]["tmp_name"]);
        $ext = strtolower(pathinfo($_FILES["id_proof"]["name"], PATHINFO_EXTENSION));
        $allowedMimeTypes = ["application/pdf", "image/jpeg", "image/png", "image/avif"];
        $allowedExtensions = ["pdf", "jpg", "jpeg", "png", "avif"];

        if (!in_array($fileType, $allowedMimeTypes, true) && !in_array($ext, $allowedExtensions, true)) {
            $fileError = "Only PDF, JPG, PNG and AVIF files are allowed.";
            $hasError = 1;
        }
        if ($_FILES["id_proof"]["size"] > 2 * 1024 * 1024) {
            $fileError = "File size must not exceed 2 MB.";
            $hasError = 1;
        }
    }

    if (empty($address)) {
        $addressError = "Address is required.";
        $hasError = 1;
    } elseif (strlen($address) < 10) {
        $addressError = "Address must contain at least 10 characters.";
        $hasError = 1;
    }

    if (empty($hasError)) {
        $mydb = new mydb();
        $connobj = $mydb->openConn();

        if ($mydb->emailExists($connobj, $email)) {
            $emailError = "This email is already registered.";
            $hasError = 1;
            $mydb->closeConn($connobj);
        } else {
            $uploadDir = __DIR__ . "/../../uploads/admin/";
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0777, true);
                chmod($uploadDir, 0777);
            }
            $cleanName = preg_replace("/[^A-Za-z0-9._-]/", "_", basename($_FILES["id_proof"]["name"]));
            $safeFileName = time() . "_" . $cleanName;
            $targetPath = $uploadDir . $safeFileName;
            $dbFilePath = "uploads/admin/" . $safeFileName;

            if (is_uploaded_file($_FILES["id_proof"]["tmp_name"]) && move_uploaded_file($_FILES["id_proof"]["tmp_name"], $targetPath)) {
                $inserted = $mydb->insertAdmin(
                    $connobj,
                    $fullname,
                    $email,
                    $phone,
                    $dob,
                    $password,
                    $region,
                    $gender,
                    $secret_key,
                    $dbFilePath,
                    $address
                );
                $mydb->closeConn($connobj);

                if ($inserted) {
                    header("Location: ../submit.php");
                    exit();
                } else {
                    $addressError = "Failed to save administrator record in database.";
                }
            } else {
                $mydb->closeConn($connobj);
                $fileError = "Could not move uploaded file to destination folder.";
            }
        }
    }
}
