<?php
header("Content-Type: application/json");
include_once("../config/db.php");

$data = json_decode(file_get_contents("php://input"));

if(!empty($data->user_id) && !empty($data->product_id) && !empty($data->quantity)){
    $user_id = intval($data->user_id);
    $product_id = intval($data->product_id);
    $quantity = intval($data->quantity);

    $stmt = $conn->prepare("SELECT cart_id FROM Cart WHERE user_id = :user_id");
    $stmt->bindParam(":user_id", $user_id);
    $stmt->execute();

    if($stmt->rowCount() > 0){
        $cart = $stmt->fetch(PDO::FETCH_ASSOC);
        $cart_id = $cart["cart_id"];
    } else {
        $stmt = $conn->prepare("INSERT INTO Cart (user_id) VALUES (:user_id)");
        $stmt->bindParam(":user_id", $user_id);
        $stmt->execute();
        $cart_id = $conn->lastInsertId();
    }

    $stmt = $conn->prepare("SELECT * FROM CartItem WHERE cart_id = :cart_id AND product_id = :product_id");
    $stmt->bindParam(":cart_id", $cart_id);
    $stmt->bindParam(":product_id", $product_id);
    $stmt->execute();

    if($stmt->rowCount() > 0){
        $stmt = $conn->prepare("UPDATE CartItem SET quantity = quantity + :qty WHERE cart_id = :cart_id AND product_id = :product_id");
        $stmt->bindParam(":qty", $quantity);
        $stmt->bindParam(":cart_id", $cart_id);
        $stmt->bindParam(":product_id", $product_id);
        $stmt->execute();
    } else {
        $stmt = $conn->prepare("INSERT INTO CartItem (cart_id, product_id, quantity) VALUES (:cart_id, :product_id, :qty)");
        $stmt->bindParam(":cart_id", $cart_id);
        $stmt->bindParam(":product_id", $product_id);
        $stmt->bindParam(":qty", $quantity);
        $stmt->execute();
    }

    echo json_encode(["message" => "Item added to cart"]);
} else {
    echo json_encode(["message" => "Missing fields"]);
}
