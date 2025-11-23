<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");

include_once '../config/database.php';

$database = new Database();
$db = $database->getConnection();

$type = isset($_GET['type']) ? $_GET['type'] : '';

if(!empty($type)) {
    $query = "SELECT * FROM pets WHERE type = ? AND available = 1";
    $stmt = $db->prepare($query);
    $stmt->execute([$type]);
} else {
    $query = "SELECT * FROM pets WHERE available = 1";
    $stmt = $db->prepare($query);
    $stmt->execute();
}

$num = $stmt->rowCount();

if($num > 0) {
    $pets_arr = array();
    $pets_arr["pets"] = array();

    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $pet_item = array(
            "id" => $row['id'],
            "type" => $row['type'],
            "name" => $row['name'],
            "age" => $row['age'],
            "description" => $row['description'],
            "image_path" => $row['image_path']
        );
        array_push($pets_arr["pets"], $pet_item);
    }

    http_response_code(200);
    echo json_encode($pets_arr);
} else {
    http_response_code(404);
    echo json_encode(array("message" => "No pets found."));
}
?>