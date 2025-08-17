<?php
header("Content-Type: application/json");
include_once("../config/db.php");

$data = json_decode(file_get_contents("php://input"));

if(!empty($data->product_id)){
    $product_id = intval($data->product_id);

    $stmt = $conn->prepare("DELETE FROM Product WHERE product_id = :id");
    $stmt->bindParam(":id", $product_id);

    if($stmt->execute()){
        if($stmt->rowCount() > 0){
            echo json_encode(["message" => "Product deleted successfully"]);
        } else {
            echo json_encode(["message" => "No product found with that id"]);
        }
    } else {
        echo json_encode(["message" => "Failed to delete product"]);
    }
} else {
    echo json_encode(["message" => "Missing product_id"]);
}
