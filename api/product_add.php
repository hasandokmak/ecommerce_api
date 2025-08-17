<?php
header("Content-Type: application/json");
include_once("../config/db.php");

$data = json_decode(file_get_contents("php://input"));

if(!empty($data->name) && !empty($data->price) && !empty($data->category_id)){
    $stmt = $conn->prepare("INSERT INTO Product (name, description, price, category_id) 
                            VALUES (:name, :description, :price, :category_id)");
    $stmt->bindParam(":name", $data->name);
    $stmt->bindParam(":description", $data->description);
    $stmt->bindParam(":price", $data->price);
    $stmt->bindParam(":category_id", $data->category_id);

    if($stmt->execute()){
        echo json_encode([
            "message" => "Product added successfully",
            "product_id" => $conn->lastInsertId()
        ]);
    } else {
        echo json_encode(["message" => "Failed to add product"]);
    }
} else {
    echo json_encode(["message" => "Missing required fields"]);
}
