<?php

header("Content-Type: application/json");

// Receive JSON from JavaScript
$data = json_decode(file_get_contents("php://input"), true);

$base64Image = $data['image'];

// Remove Data URL prefix
$base64Image = explode(",", $base64Image)[1];

// Decode Base64 into binary data
$imageData = base64_decode($base64Image);

// Save image
file_put_contents("uploaded_image.png", $imageData);

echo json_encode([
    "success" => true,
    "message" => "Image uploaded and decoded successfully"
]);

?>
