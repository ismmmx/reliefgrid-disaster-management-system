<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

header("Content-Type: application/json; charset=utf-8");

if (!isset($_SESSION["emergency_email"]) || ($_SESSION["role"] ?? "") !== "emergency") {
    echo json_encode([]);
    exit();
}

require_once __DIR__ . "/../../model/db.php";

$keyword = trim($_GET["searchkey"] ?? "");
$field = trim($_GET["field"] ?? "all");

$allowedFields = ["all", "fullname", "email", "phone", "location", "urgency", "shelter_status", "emergency_aid"];
if (!in_array($field, $allowedFields, true)) {
    $field = "all";
}

$mydb = new mydb();
$connobj = $mydb->openConn();

if ($keyword === "") {
    $rows = $mydb->getAllEmergencyRequests($connobj);
} else {
    $rows = $mydb->searchEmergencyByKeyword($connobj, $keyword, $field);
}

$mydb->closeConn($connobj);

echo json_encode($rows);
?>
