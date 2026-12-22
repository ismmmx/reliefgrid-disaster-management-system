<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . "/../model/db.php";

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
        if ($role === "admin") {
            $mydb = new mydb();
            $connobj = $mydb->openConn();
            $adminData = $mydb->checkAdminLogin($connobj, $email, $password);
            $mydb->closeConn($connobj);

            if ($adminData !== false) {
                $_SESSION["admin_id"] = $adminData["id"];
                $_SESSION["admin_name"] = $adminData["fullname"];
                $_SESSION["admin_email"] = $adminData["email"];
                $_SESSION["admin_region"] = $adminData["region"];
                $_SESSION["role"] = "admin";
                header("Location: admin/admin_dashboard.php");
                exit();
            } else {
                $passwordError = "Invalid admin email or password.";
            }
        } elseif ($role === "inventory") {
            $mydb = new mydb();
            $connobj = $mydb->openConn();
            $inventoryData = $mydb->checkInventoryLogin($connobj, $email, $password);
            $mydb->closeConn($connobj);

            if ($inventoryData !== false) {
                $_SESSION["inventory_id"] = $inventoryData["id"];
                $_SESSION["inventory_name"] = $inventoryData["fullname"];
                $_SESSION["inventory_email"] = $inventoryData["email"];
                $_SESSION["inventory_warehouse"] = $inventoryData["warehouse"];
                $_SESSION["inventory_region"] = $inventoryData["region"];
                $_SESSION["role"] = "inventory";
                header("Location: inventory/inventory_dashboard.php");
                exit();
            } else {
                $passwordError = "Invalid inventory handler email or password.";
            }
        } 
        elseif ($role === "emergency") {
            $mydb = new mydb();
            $connobj = $mydb->openConn();
            $emergencyData = $mydb->checkEmergencyLogin($connobj, $email, $password);
            $mydb->closeConn($connobj);
            
            if ($emergencyData !== false) {
                $_SESSION["emergency_id"] = $emergencyData["id"];
                $_SESSION["emergency_name"] = $emergencyData["fullname"];
                $_SESSION["emergency_email"] = $emergencyData["email"];
                $_SESSION["emergency_location"] = $emergencyData["location"];
                $_SESSION["emergency_urgency"] = $emergencyData["urgency"];
                $_SESSION["role"] = "emergency";
                header("Location: emergency/emergency_dashboard.php");
                exit();
            } else {
                $passwordError = "Invalid emergency victim email or password.";
            }
        } 
        else {
            header("Location: submit.php");
            exit();
        }
    }
}
?>