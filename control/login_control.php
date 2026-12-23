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


            } elseif ($role === "shelter") {
            $mydb = new mydb();
            $connobj = $mydb->openConn();
            $shelterData = $mydb->checkShelterLogin($connobj, $email, $password);
            $mydb->closeConn($connobj);

            if ($shelterData !== false) {
                $_SESSION["shelter_id"] = $shelterData["id"];
                $_SESSION["shelter_name"] = $shelterData["shelter_name"];
                $_SESSION["manager_name"] = $shelterData["manager_name"];
                $_SESSION["shelter_email"] = $shelterData["email"];
                $_SESSION["role"] = "shelter";
                header("Location: shelter/shelter_dashboard.php");
                exit();
            } else {
                $passwordError = "Invalid shelter email or password.";
            }
        } else {
            header("Location: submit.php");
            exit();
        }
    }
}
?>