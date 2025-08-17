
<?php
header("Content-Type: application/json");
include_once("../config/db.php");

$data = json_decode(file_get_contents("php://input"));

if(!empty($data->name) && !empty($data->email) && !empty($data->password)){
    $stmt = $conn->prepare("INSERT INTO User (name, email, password) VALUES (:name, :email, :password)");
    $stmt->bindParam(":name", $data->name);
    $stmt->bindParam(":email", $data->email);
    $hash = password_hash($data->password, PASSWORD_DEFAULT);
    $stmt->bindParam(":password", $hash);

    if($stmt->execute()){
        echo json_encode(["message" => "User registered", "user_id" => $conn->lastInsertId()]);
    } else {
        echo json_encode(["message" => "Failed to register"]);
    }
} else {
    echo json_encode(["message" => "Missing fields"]);
}
