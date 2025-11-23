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

error_log("Received CAT adoption application: " . print_r($data, true));

if(
    !empty($data->pet_id) &&
    !empty($data->pet_name) &&
    !empty($data->full_name) &&
    !empty($data->email) &&
    !empty($data->phone) &&
    !empty($data->address) &&
    !empty($data->experience) &&
    !empty($data->home_type) &&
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
    $home_type = $data->home_type;
    $family_members = $data->family_members;
    $message = $data->message;
    
    $indoor_outdoor = !empty($data->indoor_outdoor) ? $data->indoor_outdoor : NULL;
    $scratching_post = !empty($data->scratching_post) ? $data->scratching_post : NULL;
    $other_pets = !empty($data->other_pets) ? $data->other_pets : NULL;

    $query = "INSERT INTO adoption_applications SET 
              user_id=?, pet_id=?, pet_name=?, full_name=?, email=?, phone=?, 
              address=?, experience=?, home_type=?, family_members=?, message=?, additional_info=?";

    $stmt = $db->prepare($query);
    
    $additional_info = json_encode([
        'indoor_outdoor' => $indoor_outdoor,
        'scratching_post' => $scratching_post,
        'other_pets' => $other_pets,
        'pet_type' => 'cat'
    ]);

    if($stmt->execute([$user_id, $pet_id, $pet_name, $full_name, $email, $phone, 
                      $address, $experience, $home_type, $family_members, $message, $additional_info])) {
        http_response_code(201);
        echo json_encode(array("message" => "Cat adoption application submitted successfully."));
    } else {
        http_response_code(503);
        echo json_encode(array("message" => "Unable to submit application. Database error."));
    }
} else {
    http_response_code(400);
    echo json_encode(array(
        "message" => "Unable to submit cat application. Data is incomplete.",
        "received_data" => $data
    ));
}
?>