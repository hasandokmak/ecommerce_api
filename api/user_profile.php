<?php
header("Content-Type: application/json");
include_once("../config/db.php");

if(isset($_GET["user_id"])){
    $user_id = intval($_GET["user_id"]);

    $stmt = $conn->prepare("SELECT name, email FROM User WHERE user_id = :user_id");
    $stmt->bindParam(":user_id", $user_id);
    $stmt->execute();

    if($stmt->rowCount() > 0){
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        echo json_encode($user);
    } else {
        echo json_encode(["message" => "User not found"]);
    }
} else {
    echo json_encode(["message" => "Missing user_id"]);
}
