<?php
header("Content-Type: application/json");
include_once("../config/db.php");

$data = json_decode(file_get_contents("php://input"));

if(!empty($data->cart_item_id)){
    $cart_item_id = intval($data->cart_item_id);

    $stmt = $conn->prepare("DELETE FROM CartItem WHERE cart_item_id = :id");
    $stmt->bindParam(":id", $cart_item_id);

    if($stmt->execute()){
        if($stmt->rowCount() > 0){
            echo json_encode(["message" => "Item removed from cart"]);
        } else {
            echo json_encode(["message" => "No item found with that id"]);
        }
    } else {
        echo json_encode(["message" => "Failed to remove item"]);
    }
} else {
    echo json_encode(["message" => "Missing cart_item_id"]);
}
