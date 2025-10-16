<?php
// Your API base URL
$url = "https://v1.api.curfox.com/api/public/merchant/login"; 

// Tenant name (replace with actual tenant)
$tenant = "royalexpress";  

// Login credentials
$payload = [
    "email" => "prabudmadubashana3@gmail.com",
    "password" => "Pm@123"
];

// Initialize cURL
$ch = curl_init($url);

// Set cURL options
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    "Accept: application/json",
    "Content-Type: application/json",
    "X-tenant: $tenant"
]);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));

// Execute and decode
$response = curl_exec($ch);
if (curl_errno($ch)) {
    die("cURL Error: " . curl_error($ch));
}
curl_close($ch);

$result = json_decode($response, true);

// Check login response
if (isset($result['token'])) {
    $token = $result['token'];
    echo "✅ Login successful! Token: " . $token;
    // You can save token in session for later use
    session_start();
    $_SESSION['auth_token'] = $token;
} else {
    echo "❌ Login failed: " . $response;
}
