<?php
header("Content-Type: application/json");
include_once("../config/db.php");

if(isset($_GET["user_id"])){
    $user_id = intval($_GET["user_id"]);

    $sql = "SELECT order_id, order_date, status 
            FROM `Order`
            WHERE user_id = :user_id
            ORDER BY order_date DESC";

    $stmt = $conn->prepare($sql);
    $stmt->bindParam(":user_id", $user_id);
    $stmt->execute();

    if($stmt->rowCount() > 0){
        $orders = $stmt->fetchAll(PDO::FETCH_ASSOC);
        echo json_encode($orders);
    } else {
        echo json_encode(["message" => "No orders found for this user"]);
    }
} else {
    echo json_encode(["message" => "Missing user_id"]);
}
