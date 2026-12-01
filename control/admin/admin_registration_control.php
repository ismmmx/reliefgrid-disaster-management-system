<?php
$nameError = $emailError = $phoneError = $dobError = $passwordError = $confirmPasswordError = "";
$regionError = $genderError = $secretKeyError = $fileError = $addressError = $hasError = "";

$fullname = $email = $phone = $dob = $region = $gender = $address = "";

if (isset($_POST["submit"])) {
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

    // 1. Full Name validation (empty + preg_match)
    if (empty($fullname)) {
        $nameError = "Name cannot be empty";
        $hasError = 1;
    } elseif (!preg_match("/^[a-zA-Z ]+$/", $fullname)) {
        $nameError = "Name must contain only letters and spaces";
        $hasError = 1;
    }

    // 2. Email validation (empty + filter_var)
    if (empty($email)) {
        $emailError = "Email is required";
        $hasError = 1;
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $emailError = "Enter a valid email address";
        $hasError = 1;
    }

    // 3. Phone validation (empty + preg_match for 11 digits)
    if (empty($phone)) {
        $phoneError = "Phone number is required";
        $hasError = 1;
    } elseif (!preg_match("/^01[0-9]{9}$/", $phone)) {
        $phoneError = "Enter valid 11-digit phone number starting with 01";
        $hasError = 1;
    }

    // 4. Date of Birth validation (empty + strtotime + date)
    if (empty($dob)) {
        $dobError = "Date of birth is required";
        $hasError = 1;
    } else {
        $birthYear = (int)date("Y", strtotime($dob));
        $currentYear = (int)date("Y");
        if (($currentYear - $birthYear) < 18) {
            $dobError = "Admin must be at least 18 years old";
            $hasError = 1;
        }
    }

    // 5. Password validation (empty + strlen)
    if (empty($password)) {
        $passwordError = "Password required (min 6 chars)";
        $hasError = 1;
    } elseif (strlen($password) < 6) {
        $passwordError = "Password must be at least 6 characters";
        $hasError = 1;
    }

    // 6. Confirm Password validation
    if (empty($confirm_password) || $confirm_password !== $password) {
        $confirmPasswordError = "Passwords do not match";
        $hasError = 1;
    }

    // 7. Region validation (empty + strlen)
    if (empty($region)) {
        $regionError = "Region is required";
        $hasError = 1;
    } elseif (strlen($region) < 3) {
        $regionError = "Region must be at least 3 characters";
        $hasError = 1;
    }

    // 8. Gender validation (empty + in_array)
    if (empty($gender) || !in_array($gender, ["Male", "Female", "Other"], true)) {
        $genderError = "Please select a valid gender";
        $hasError = 1;
    }

    // 9. Authorization Token validation (empty + str_starts_with)
    if (empty($secret_key)) {
        $secretKeyError = "Authorization token is required";
        $hasError = 1;
    } elseif (!str_starts_with($secret_key, "ADMIN")) {
        $secretKeyError = "Token must start with ADMIN";
        $hasError = 1;
    }

    // 10. Identity Proof File Upload validation (isset + mime_content_type)
    if (!isset($_FILES["id_proof"]) || $_FILES["id_proof"]["error"] == UPLOAD_ERR_NO_FILE) {
        $fileError = "Please upload an identity document";
        $hasError = 1;
    } elseif ($_FILES["id_proof"]["error"] != UPLOAD_ERR_OK) {
        $fileError = "File upload error occurred";
        $hasError = 1;
    } else {
        $allowedTypes = ["application/pdf", "image/jpeg", "image/png"];
        $detectedType = mime_content_type($_FILES["id_proof"]["tmp_name"]);
        if (!in_array($detectedType, $allowedTypes, true)) {
            $fileError = "Only PDF, JPG, or PNG files are allowed";
            $hasError = 1;
        }
    }

    // 11. Address validation (empty + strlen)
    if (empty($address)) {
        $addressError = "Address is required";
        $hasError = 1;
    } elseif (strlen($address) < 10) {
        $addressError = "Address required (min 10 chars)";
        $hasError = 1;
    }

    // Redirect on zero errors
    if (empty($hasError)) {
        $targetPath = "../../uploads/admin/" . basename($_FILES["id_proof"]["name"]);
        move_uploaded_file($_FILES["id_proof"]["tmp_name"], $targetPath);
        header("Location: ../submit.php");
        exit();
    }
}
?>