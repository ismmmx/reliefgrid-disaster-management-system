<?php
header("Content-Type: application/json; charset=utf-8");

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION["role"]) || $_SESSION["role"] !== "inventory") {
    echo json_encode(["status" => "error", "message" => "Unauthorized", "data" => []]);
    exit();
}

require_once __DIR__ . "/../../model/db.php";

$keyword = trim($_GET["keyword"] ?? "");
$field = trim($_GET["field"] ?? "all");

$mydb = new mydb();
$connobj = $mydb->openConn();

if ($keyword === "") {
    $rows = $mydb->getAllInventoryRecords($connobj);
} else {
    $rows = $mydb->searchInventoryByKeyword($connobj, $keyword, $field);
}

$mydb->closeConn($connobj);

echo json_encode([
    "status" => "success",
    "data" => $rows
]);
?>