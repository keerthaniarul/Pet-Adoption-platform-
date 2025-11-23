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

error_log("Received FISH adoption application: " . print_r($data, true));

if(
    !empty($data->pet_id) &&
    !empty($data->pet_name) &&
    !empty($data->full_name) &&
    !empty($data->email) &&
    !empty($data->phone) &&
    !empty($data->address) &&
    !empty($data->experience) &&
    !empty($data->tank_size) &&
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
    $home_type = $data->tank_size; // Using tank_size as home_type for fish
    $family_members = !empty($data->family_members) ? $data->family_members : 'Not specified';
    $message = $data->message;
    
    $tank_mates = !empty($data->tank_mates) ? $data->tank_mates : NULL;
    $water_type = !empty($data->water_type) ? $data->water_type : NULL;
    $filtration_system = !empty($data->filtration_system) ? $data->filtration_system : NULL;

    $query = "INSERT INTO adoption_applications SET 
              user_id=?, pet_id=?, pet_name=?, full_name=?, email=?, phone=?, 
              address=?, experience=?, home_type=?, family_members=?, message=?, additional_info=?";

    $stmt = $db->prepare($query);
    
    $additional_info = json_encode([
        'tank_mates' => $tank_mates,
        'water_type' => $water_type,
        'filtration_system' => $filtration_system,
        'pet_type' => 'fish'
    ]);

    if($stmt->execute([$user_id, $pet_id, $pet_name, $full_name, $email, $phone, 
                      $address, $experience, $home_type, $family_members, $message, $additional_info])) {
        http_response_code(201);
        echo json_encode(array("message" => "Fish adoption application submitted successfully."));
    } else {
        http_response_code(503);
        echo json_encode(array("message" => "Unable to submit application. Database error: " . $stmt->errorInfo()[2]));
    }
} else {
    http_response_code(400);
    echo json_encode(array(
        "message" => "Unable to submit fish application. Data is incomplete.",
        "received_data" => $data,
        "missing_fields" => [
            'pet_id' => !empty($data->pet_id),
            'pet_name' => !empty($data->pet_name),
            'full_name' => !empty($data->full_name),
            'email' => !empty($data->email),
            'phone' => !empty($data->phone),
            'address' => !empty($data->address),
            'experience' => !empty($data->experience),
            'tank_size' => !empty($data->tank_size),
            'message' => !empty($data->message)
        ]
    ));
}
?>