<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

header("Content-Type: application/json; charset=utf-8");

if (!isset($_SESSION["admin_email"]) || ($_SESSION["role"] ?? "") !== "admin") {
    echo json_encode([]);
    exit();
}

require_once __DIR__ . "/../../model/db.php";

$keyword = trim($_GET["searchkey"] ?? "");
$field = trim($_GET["field"] ?? "all");

$allowedFields = ["all", "fullname", "email", "phone", "region", "gender", "secret_key"];
if (!in_array($field, $allowedFields, true)) {
    $field = "all";
}

$mydb = new mydb();
$connobj = $mydb->openConn();

if ($keyword === "") {
    $rows = $mydb->getAllAdmins($connobj);
} else {
    $rows = $mydb->searchAdminsByKeyword($connobj, $keyword, $field);
}

$mydb->closeConn($connobj);

echo json_encode($rows);
