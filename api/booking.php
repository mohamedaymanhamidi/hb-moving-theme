<?php
// STEP 1: Authenticate
$url = "https://user-api-v2.simplybook.me/admin/auth";
$data = [

]; 

$ch = curl_init($url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, ["Content-Type: application/json"]);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
$response = curl_exec($ch);
curl_close($ch);

$result = json_decode($response, true);
$token = $result['token'] ?? null;
if(!$token){ echo "Authentication failed"; exit; }

// STEP 2: Get form data
$data = json_decode(file_get_contents("php://input"), true);

$name  = $data["name"] ?? "";
$email = $data["email"] ?? "";
$phone = $data["phone"] ?? "";
$date  = $data["date"] ?? "";
$hour  = $data["hour"] ?? "";

$movingFrom = $data["movingFrom"] ?? "";
$movingTo   = $data["movingTo"] ?? "";
$moveType   = $data["moveType"] ?? "";
$moveSize   = $data["moveSize"] ?? "";
$details    = $data["details"] ?? "";

$datetime = $date." ".$hour.":00:00";

// STEP 3: Create the client first
$client_url = "https://user-api-v2.simplybook.me/admin/clients";
$additional_fields = [
    [
        "field" => "7a740da4cdb01ff579cce12929970280",
        "value" => $movingFrom
    ],
    [
        "field" => "ff558d8b19660d1dcf7d477b3c61e959",
        "value" => $movingTo
    ],
    [
        "field" => "736f5a22699e5a52131c675683060fe3",
        "value" => $moveType
    ],
    [
        "field" => "11a8b9e86d7a810ac848dd488c5eba17",
        "value" => $moveSize
    ],
    [
        "field" => "6f32e8d9d628ecc531c8785a133f84b9",
        "value" => $details
    ]
];
$client_post = [
    "name"  => $name,
    "email" => $email,
    "phone" => $phone,
];

$ch = curl_init($client_url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    "X-Company-Login: ",
    "X-Token: $token",
    "Content-Type: application/json"
]);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($client_post));

$client_response = curl_exec($ch);
curl_close($ch);

$client_result = json_decode($client_response, true);
$client_id = $client_result['id'] ?? null;

if(!$client_id){
    echo "Client creation failed"; 
    print_r($client_response); 
    exit;
}

// STEP 4: Create the booking using the client ID
$booking_url = "https://user-api-v2.simplybook.me/admin/bookings";

$booking_post = [ "service_id" => 1, 
                "provider_id" => 1, 
                "start_datetime" => $datetime, 
                // "7a740da4cdb01ff579cce12929970280" => $movingFrom,
                // "ff558d8b19660d1dcf7d477b3c61e959" => $movingTo,
                // "736f5a22699e5a52131c675683060fe3" => $moveType,
                // "11a8b9e86d7a810ac848dd488c5eba17" => $moveSize,
                // "6f32e8d9d628ecc531c8785a133f84b9" => $details, 
                "client_id" => $client_id,
                "additional_fields" => $additional_fields
                ];

$ch = curl_init($booking_url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    "X-Company-Login: rsp7595783452",
    "X-Token: $token",
    "Content-Type: application/json"
]);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($booking_post));

$booking_response = curl_exec($ch);
$http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

echo "<pre>";
echo "HTTP CODE: $http_code\n\n";
echo "Client Response:\n";
print_r($client_response);
echo "\nBooking Response:\n";
print_r($booking_response);
echo "</pre>";
?>