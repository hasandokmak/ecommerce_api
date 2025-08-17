<?php
header("Content-Type: application/json");
include_once("../config/db.php");

$stmt = $conn->prepare("SELECT category_id, name FROM Category");
$stmt->execute();

if($stmt->rowCount() > 0){
    $categories = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo json_encode($categories);
} else {
    echo json_encode(["message" => "No categories found"]);
}
