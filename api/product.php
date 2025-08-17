<?php
header("Content-Type: application/json");
include_once("../config/db.php");

if(isset($_GET["id"])){
    $product_id = intval($_GET["id"]);

    $sql = "SELECT p.product_id, p.name, p.description, p.price, c.name AS category
            FROM Product p
            LEFT JOIN Category c ON p.category_id = c.category_id
            WHERE p.product_id = :id";

    $stmt = $conn->prepare($sql);
    $stmt->bindParam(":id", $product_id);
    $stmt->execute();

    if($stmt->rowCount() > 0){
        $product = $stmt->fetch(PDO::FETCH_ASSOC);
        echo json_encode($product);
    } else {
        echo json_encode(["message" => "Product not found"]);
    }
} else {
    echo json_encode(["message" => "Missing product id"]);
}
