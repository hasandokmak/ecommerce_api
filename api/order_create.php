<?php
header("Content-Type: application/json");
include_once("../config/db.php");

$data = json_decode(file_get_contents("php://input"));

if(!empty($data->user_id)){
    $user_id = intval($data->user_id);

    $stmt = $conn->prepare("SELECT cart_id FROM Cart WHERE user_id = :user_id");
    $stmt->bindParam(":user_id", $user_id);
    $stmt->execute();

    if($stmt->rowCount() == 0){
        echo json_encode(["message" => "No cart found for this user"]);
        exit;
    }

    $cart = $stmt->fetch(PDO::FETCH_ASSOC);
    $cart_id = $cart["cart_id"];

    $sql = "SELECT ci.cart_item_id, ci.quantity, p.product_id, p.price
            FROM CartItem ci
            JOIN Product p ON ci.product_id = p.product_id
            WHERE ci.cart_id = :cart_id";
    $stmt = $conn->prepare($sql);
    $stmt->bindParam(":cart_id", $cart_id);
    $stmt->execute();
    $items = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if(empty($items)){
        echo json_encode(["message" => "Cart is empty"]);
        exit;
    }

    $stmt = $conn->prepare("INSERT INTO `Order` (user_id, status) VALUES (:user_id, 'Pending')");
    $stmt->bindParam(":user_id", $user_id);
    $stmt->execute();
    $order_id = $conn->lastInsertId();

    foreach($items as $item){
        $stmt = $conn->prepare("INSERT INTO OrderItem (order_id, product_id, quantity, price) 
                                VALUES (:order_id, :product_id, :quantity, :price)");
        $stmt->bindParam(":order_id", $order_id);
        $stmt->bindParam(":product_id", $item["product_id"]);
        $stmt->bindParam(":quantity", $item["quantity"]);
        $stmt->bindParam(":price", $item["price"]);
        $stmt->execute();
    }

    $stmt = $conn->prepare("DELETE FROM CartItem WHERE cart_id = :cart_id");
    $stmt->bindParam(":cart_id", $cart_id);
    $stmt->execute();

    echo json_encode(["message" => "Order created", "order_id" => $order_id]);
} else {
    echo json_encode(["message" => "Missing user_id"]);
}
