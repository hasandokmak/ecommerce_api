<?php
header("Content-Type: application/json");
include_once("../config/db.php");

if(isset($_GET["order_id"])){
    $order_id = intval($_GET["order_id"]);

    $stmt = $conn->prepare("SELECT o.order_id, o.order_date, o.status, u.user_id, u.name, u.email
                            FROM `Order` o
                            JOIN User u ON o.user_id = u.user_id
                            WHERE o.order_id = :order_id");
    $stmt->bindParam(":order_id", $order_id);
    $stmt->execute();

    if($stmt->rowCount() == 0){
        echo json_encode(["message" => "Order not found"]);
        exit;
    }

    $order = $stmt->fetch(PDO::FETCH_ASSOC);

    $sql = "SELECT oi.order_item_id, oi.quantity, oi.price, 
                   p.product_id, p.name, p.description
            FROM OrderItem oi
            JOIN Product p ON oi.product_id = p.product_id
            WHERE oi.order_id = :order_id";
    $stmt = $conn->prepare($sql);
    $stmt->bindParam(":order_id", $order_id);
    $stmt->execute();
    $items = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $order["items"] = $items;

    echo json_encode($order);

} else {
    echo json_encode(["message" => "Missing order_id"]);
}
