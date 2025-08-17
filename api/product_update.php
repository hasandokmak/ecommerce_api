<?php
header("Content-Type: application/json");
include_once("../config/db.php");

$data = json_decode(file_get_contents("php://input"));

if(!empty($data->product_id) && !empty($data->name) && !empty($data->price) && !empty($data->category_id)){
    $stmt = $conn->prepare("UPDATE Product 
                            SET name = :name, description = :description, price = :price, category_id = :category_id
                            WHERE product_id = :product_id");

    $stmt->bindParam(":name", $data->name);
    $stmt->bindParam(":description", $data->description);
    $stmt->bindParam(":price", $data->price);
    $stmt->bindParam(":category_id", $data->category_id);
    $stmt->bindParam(":product_id", $data->product_id);

    if($stmt->execute()){
        if($stmt->rowCount() > 0){
            echo json_encode(["message" => "Product updated successfully"]);
        } else {
            echo json_encode(["message" => "No changes made or product not found"]);
        }
    } else {
        echo json_encode(["message" => "Failed to update product"]);
    }
} else {
    echo json_encode(["message" => "Missing required fields"]);
}
