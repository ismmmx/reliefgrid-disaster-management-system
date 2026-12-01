<?php
$emailError = $passwordError = $roleError = $hasError = "";
$email = $role = "";

if (isset($_POST["submit"])) {
    $email = trim($_POST["email"] ?? "");
    $password = trim($_POST["password"] ?? "");
    $role = $_POST["role"] ?? "";

    // 1. Email validation
    if (empty($email)) {
        $emailError = "Email field cannot be empty";
        $hasError = 1;
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $emailError = "Enter a valid email address";
        $hasError = 1;
    }

    // 2. Password validation
    if (empty($password)) {
        $passwordError = "Password field cannot be empty";
        $hasError = 1;
    } elseif (strlen($password) < 6) {
        $passwordError = "Password must contain at least 6 characters";
        $hasError = 1;
    }

    // 3. System Access Role validation
    if (empty($role)) {
        $roleError = "Please select a user category";
        $hasError = 1;
    } elseif (!in_array($role, ["admin", "shelter", "inventory", "emergency"], true)) {
        $roleError = "Invalid system access role selected";
        $hasError = 1;
    }

    if (empty($hasError)) {
        header("Location: ../view/submit.php");
        exit();
    }
}
?>