<?php
header("Content-Type: application/json");
include_once("../config/db.php");

if(isset($_GET["user_id"])){
    $user_id = intval($_GET["user_id"]);

    $stmt = $conn->prepare("SELECT cart_id FROM Cart WHERE user_id = :user_id");
    $stmt->bindParam(":user_id", $user_id);
    $stmt->execute();

    if($stmt->rowCount() > 0){
        $cart = $stmt->fetch(PDO::FETCH_ASSOC);
        $cart_id = $cart["cart_id"];

        $sql = "SELECT ci.cart_item_id, ci.quantity, 
                       p.product_id, p.name, p.description, p.price 
                FROM CartItem ci
                JOIN Product p ON ci.product_id = p.product_id
                WHERE ci.cart_id = :cart_id";

        $stmt = $conn->prepare($sql);
        $stmt->bindParam(":cart_id", $cart_id);
        $stmt->execute();

        if($stmt->rowCount() > 0){
            $items = $stmt->fetchAll(PDO::FETCH_ASSOC);
            echo json_encode($items);
        } else {
            echo json_encode(["message" => "Cart is empty"]);
        }
    } else {
        echo json_encode(["message" => "No cart found for this user"]);
    }
} else {
    echo json_encode(["message" => "Missing user_id"]);
}
