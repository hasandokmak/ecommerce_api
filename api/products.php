<?php
header("Content-Type: application/json");
include_once("../config/db.php");

$sql = "SELECT p.product_id, p.name, p.description, p.price, c.name AS category
        FROM Product p
        LEFT JOIN Category c ON p.category_id = c.category_id";
$stmt = $conn->prepare($sql);
$stmt->execute();

if($stmt->rowCount() > 0){
    $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo json_encode($products);
} else {
    echo json_encode(["message" => "No products found"]);
}
