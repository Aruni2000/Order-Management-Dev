<?php
// API endpoint URL
$url = "https://v1.api.curfox.com/api/public/merchant/user/get-current"; // Replace with your actual API URL

// Your token (from login response)
$token = "eyJ0eXAiOiJKV1QiLCJhbGciOiJSUzI1NiJ9.eyJhdWQiOiIxIiwianRpIjoiZWJiODY1NTA0NTJhODgxZTM2MzZjYTNiZTQ0YmNkMTc5YWMwYjcwODBkYTBkNzE0ZmJmOWQ4NmY0YTI4NzQ1NGYyZWQ2NmE5MTlmZThlZmMiLCJpYXQiOjE3NTkyOTI1MjAuMzYxOTMsIm5iZiI6MTc1OTI5MjUyMC4zNjE5MzIsImV4cCI6NDkxNDk2NjEyMC4zNDI5NDcsInN1YiI6IjkyNTMiLCJzY29wZXMiOltdfQ.U47uw953s2D3DO_8zfZETOwKf6yA_g_ojTOsV2A4dUi_mac1MuAUOGeHWQkPD4T_Wvuimf0yuiJtDvGoUaUphsdmidcox-FeD52wD0F8IAjQnBPp_2Hvg5eeotY5a4ljmwekdGHNvmnCvcAOC9UX6_sP1Bu0vbfGUr_ZPeGBU5UYmMFVlluY_CX5GT9EHqg0hidBDPENWDdPV2qt_irPzBB2FQuIZfH_fu12hygnBsktJZkghsqknzChZTWL-3kgloL_pHnENIKdBbUTKQLmS8IE1LfWeYcUp7hIfe4QuCsTBVGQwT9Pv5mWySU7aftG7G0j4dXE-Ec21ZmjiSOaoV1ezX-0pj1kUTYIUtwd-Fssgn4FW4fSdVKDiFual1Ec2lV4VTCU31O9NyY5dG2y3eAYM74V77KxLWjJkjBj9eFwVe4qc0mndLrP2obDW6VW9hWL2_duNLOXLHiWtZPHeNcBbLZ54UOAyg-vj0vQ7YFpwf7jDDYudL0BUiq_7xazx6s1Vz62eAkFv9BrhtzttvykaSg0hl1qQRGG3uAGPDsg69Rn5UPN4XjtUDa2oF1GTCnjm7ePAk_XHskzjngmHQND_VmsoHK6na-nIzt6vxzhE5sImcmeLJTaRT470LfsDLL1-XZztHdfaUeLQ0GaXK3ZUYzIgZVMN2CCkPXigpA"; // replace with your actual token

// Your tenant
$tenant = "royalexpress";

// Initialize cURL session
$ch = curl_init($url);

// Set cURL options
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    "Accept: application/json",
    "Authorization: Bearer $token",
    "Content-Type: application/json",
    "X-tenant: $tenant"
]);

// Execute the request
$response = curl_exec($ch);

// Check for cURL errors
if (curl_errno($ch)) {
    echo "cURL Error: " . curl_error($ch);
    curl_close($ch);
    exit;
}

// Close the cURL session
curl_close($ch);

// Decode the JSON response
$data = json_decode($response, true);

// Display response in readable format
echo "<pre>";
print_r($data);
echo "</pre>";

// Example: access specific fields
if (isset($data['data'])) {
    $user = $data['data'];
    echo "<h3>User Info</h3>";
    echo "Name: " . $user['first_name'] . " " . $user['last_name'] . "<br>";
    echo "Email: " . $user['email'] . "<br>";
    echo "Phone: " . $user['phone'] . "<br>";
    echo "Role: " . $user['role']['name'] . "<br>";
    echo "Merchant: " . $user['merchant']['name'] . "<br>";
}
?>
