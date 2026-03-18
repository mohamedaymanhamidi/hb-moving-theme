<?php

    $data = json_decode(file_get_contents("php://input"), true);

    $name = $data["name"];
    $email = $data["email"];
    $phone = $data["phone"];
    $date = $data["date"];

    $api_key = "wwwww";

    $url = "https://user-api.simplybook.me/admin/bookings";

    $post = [
    "client_name" => $name,
    "client_email" => $email,
    "client_phone" => $phone,
    "start_datetime" => $date." 09:00:00",
    "service_id" => 1,
    "provider_id" => 1  
    ];

    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
    "X-Company-Login: rsp7595783452",
    "X-Token: $api_key",
    "Content-Type: application/json"
    ]);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($post));

    $response = curl_exec($ch);
    curl_close($ch);

    echo json_encode(["status"=>"success"]);

?>