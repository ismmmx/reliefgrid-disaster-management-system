<?php
require_once __DIR__ . "/../../model/db.php";

$nameError = $emailError = $passwordError = $confirmPassError = $phoneError = $nidError = $empidError = $warehouseError = $regionError = $dobError = $genderError = $religionError = $bloodError = $hasError = "";
$fullname = $email = $phone = $nid = $empid = $warehouse = $region = $dob = $gender = $religion = $blood = "";
$successMsg = "";

if (isset($_POST["submit"])) {
    $fullname = trim($_POST["fullname"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";
    $confirm_password = $_POST["confirm_password"] ?? "";
    $phone = trim($_POST["phone"] ?? "");
    $nid = trim($_POST["nid"] ?? "");
    $empid = trim($_POST["empid"] ?? "");
    $warehouse = trim($_POST["warehouse"] ?? "");
    $region = trim($_POST["region"] ?? "");
    $dob = $_POST["dob"] ?? "";
    $gender = $_POST["gender"] ?? "";
    $religion = $_POST["religion"] ?? "";
    $blood = $_POST["blood"] ?? "";

    if (empty($fullname)) {
        $nameError = "Full name is required.";
        $hasError = 1;
    } elseif (!preg_match("/^[a-zA-Z ]+$/", $fullname)) {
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

    if (empty($password)) {
        $passwordError = "Password is required.";
        $hasError = 1;
    } elseif (strlen($password) < 6) {
        $passwordError = "Password must contain at least 6 characters.";
        $hasError = 1;
    }

    if (empty($confirm_password)) {
        $confirmPassError = "Confirm password is required.";
        $hasError = 1;
    } elseif ($password !== $confirm_password) {
        $confirmPassError = "Passwords do not match.";
        $hasError = 1;
    }

    if (empty($phone)) {
        $phoneError = "Phone number is required.";
        $hasError = 1;
    } elseif (!preg_match("/^[0-9]{11}$/", $phone)) {
        $phoneError = "Phone number must contain exactly 11 digits.";
        $hasError = 1;
    }

    if (empty($nid)) {
        $nidError = "NID number is required.";
        $hasError = 1;
    } elseif (!preg_match("/^[0-9]{10}$/", $nid)) {
        $nidError = "NID number must contain exactly 10 digits.";
        $hasError = 1;
    }

    if (empty($empid)) {
        $empidError = "Employee ID is required.";
        $hasError = 1;
    }

    if (empty($warehouse)) {
        $warehouseError = "Warehouse name is required.";
        $hasError = 1;
    }

    if (empty($region)) {
        $regionError = "Assigned district is required.";
        $hasError = 1;
    } elseif (!preg_match("/^[a-zA-Z ]+$/", $region)) {
        $regionError = "District name must contain only letters and spaces.";
        $hasError = 1;
    }

    if (empty($dob)) {
        $dobError = "Date of birth is required.";
        $hasError = 1;
    }

    if (empty($gender)) {
        $genderError = "Please select your gender.";
        $hasError = 1;
    } elseif (!in_array($gender, ["male", "female", "other"], true)) {
        $genderError = "Invalid gender selection.";
        $hasError = 1;
    }

    if (empty($religion)) {
        $religionError = "Please select your religion.";
        $hasError = 1;
    } elseif (!in_array($religion, ["islam", "hinduism", "christianity", "buddhism", "other"], true)) {
        $religionError = "Invalid religion selection.";
        $hasError = 1;
    }

    if (empty($blood)) {
        $bloodError = "Please select your blood group.";
        $hasError = 1;
    } elseif (!in_array($blood, ["A+", "A-", "B+", "B-", "O+", "O-", "AB+", "AB-"], true)) {
        $bloodError = "Invalid blood group selection.";
        $hasError = 1;
    }

    if (empty($hasError)) {
        $mydb = new mydb();
        $connobj = $mydb->openConn();

        if ($mydb->inventoryEmailExists($connobj, $email)) {
            $emailError = "This email is already registered.";
            $mydb->closeConn($connobj);
        } else {
            $inserted = $mydb->insertInventoryHandler(
                $connobj,
                $fullname,
                $email,
                $password,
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
            $mydb->closeConn($connobj);

            if ($inserted) {
                header("Location: ../login.php");
                exit();
            } else {
                $emailError = "Registration failed. Please try again.";
            }
        }
    }
}
?>