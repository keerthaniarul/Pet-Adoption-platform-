<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

include_once '../config/database.php';

$database = new Database();
$db = $database->getConnection();

$data = json_decode(file_get_contents("php://input"));

error_log("Received BIRD adoption application: " . print_r($data, true));

if(
    !empty($data->pet_id) &&
    !empty($data->pet_name) &&
    !empty($data->full_name) &&
    !empty($data->email) &&
    !empty($data->phone) &&
    !empty($data->address) &&
    !empty($data->experience) &&
    !empty($data->cage_size) &&
    !empty($data->family_members) &&
    !empty($data->message)
) {
    $user_id = !empty($data->user_id) ? $data->user_id : NULL;
    $pet_id = $data->pet_id;
    $pet_name = $data->pet_name;
    $full_name = $data->full_name;
    $email = $data->email;
    $phone = $data->phone;
    $address = $data->address;
    $experience = $data->experience;
    $home_type = $data->cage_size; // Using cage_size as home_type for birds
    $family_members = $data->family_members;
    $message = $data->message;
    
    $cage_location = !empty($data->cage_location) ? $data->cage_location : NULL;
    $time_outside = !empty($data->time_outside) ? $data->time_outside : NULL;
    $other_birds = !empty($data->other_birds) ? $data->other_birds : NULL;

    $query = "INSERT INTO adoption_applications SET 
              user_id=?, pet_id=?, pet_name=?, full_name=?, email=?, phone=?, 
              address=?, experience=?, home_type=?, family_members=?, message=?, additional_info=?";

    $stmt = $db->prepare($query);
    
    $additional_info = json_encode([
        'cage_location' => $cage_location,
        'time_outside' => $time_outside,
        'other_birds' => $other_birds,
        'pet_type' => 'bird'
    ]);

    if($stmt->execute([$user_id, $pet_id, $pet_name, $full_name, $email, $phone, 
                      $address, $experience, $home_type, $family_members, $message, $additional_info])) {
        http_response_code(201);
        echo json_encode(array("message" => "Bird adoption application submitted successfully."));
    } else {
        http_response_code(503);
        echo json_encode(array("message" => "Unable to submit application. Database error."));
    }
} else {
    http_response_code(400);
    echo json_encode(array(
        "message" => "Unable to submit bird application. Data is incomplete.",
        "received_data" => $data
    ));
}
?>