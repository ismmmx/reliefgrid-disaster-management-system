<?php
$emailError = $passwordError = $roleError = $hasError = "";
$email = $role = "";

if (isset($_POST["clear"])) {
    $emailError = $passwordError = $roleError = $hasError = "";
    $email = $role = "";
} elseif (isset($_POST["submit"])) {
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";
    $role = trim($_POST["role"] ?? "");

    if (empty($email)) {
        $emailError = "Email is required.";
        $hasError = 1;
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $emailError = "Invalid email format.";
        $hasError = 1;
    }

    if (empty($password)) {
        $passwordError = "Password is required.";
        $hasError = 1;
    } elseif (strlen($password) < 6) {
        $passwordError = "Password must contain at least 6 characters.";
        $hasError = 1;
    }

    if (empty($role)) {
        $roleError = "Please select a user category.";
        $hasError = 1;
    } elseif (!in_array($role, ["admin", "shelter", "inventory", "emergency"], true)) {
        $roleError = "Invalid role selection.";
        $hasError = 1;
    }

    if (empty($hasError)) {
        header("Location: submit.php");
        exit();
    }
}
