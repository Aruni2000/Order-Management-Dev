<?php
// API endpoint
$url = "https://v1.api.curfox.com/api/public/merchant/business";

// Your API token & tenant (replace with actual values)
$token = "eyJ0eXAiOiJKV1QiLCJhbGciOiJSUzI1NiJ9.eyJhdWQiOiIxIiwianRpIjoiZWJiODY1NTA0NTJhODgxZTM2MzZjYTNiZTQ0YmNkMTc5YWMwYjcwODBkYTBkNzE0ZmJmOWQ4NmY0YTI4NzQ1NGYyZWQ2NmE5MTlmZThlZmMiLCJpYXQiOjE3NTkyOTI1MjAuMzYxOTMsIm5iZiI6MTc1OTI5MjUyMC4zNjE5MzIsImV4cCI6NDkxNDk2NjEyMC4zNDI5NDcsInN1YiI6IjkyNTMiLCJzY29wZXMiOltdfQ.U47uw953s2D3DO_8zfZETOwKf6yA_g_ojTOsV2A4dUi_mac1MuAUOGeHWQkPD4T_Wvuimf0yuiJtDvGoUaUphsdmidcox-FeD52wD0F8IAjQnBPp_2Hvg5eeotY5a4ljmwekdGHNvmnCvcAOC9UX6_sP1Bu0vbfGUr_ZPeGBU5UYmMFVlluY_CX5GT9EHqg0hidBDPENWDdPV2qt_irPzBB2FQuIZfH_fu12hygnBsktJZkghsqknzChZTWL-3kgloL_pHnENIKdBbUTKQLmS8IE1LfWeYcUp7hIfe4QuCsTBVGQwT9Pv5mWySU7aftG7G0j4dXE-Ec21ZmjiSOaoV1ezX-0pj1kUTYIUtwd-Fssgn4FW4fSdVKDiFual1Ec2lV4VTCU31O9NyY5dG2y3eAYM74V77KxLWjJkjBj9eFwVe4qc0mndLrP2obDW6VW9hWL2_duNLOXLHiWtZPHeNcBbLZ54UOAyg-vj0vQ7YFpwf7jDDYudL0BUiq_7xazx6s1Vz62eAkFv9BrhtzttvykaSg0hl1qQRGG3uAGPDsg69Rn5UPN4XjtUDa2oF1GTCnjm7ePAk_XHskzjngmHQND_VmsoHK6na-nIzt6vxzhE5sImcmeLJTaRT470LfsDLL1-XZztHdfaUeLQ0GaXK3ZUYzIgZVMN2CCkPXigpA";
$tenant = "royalexpress";



// Optional query parameters (pagination / noPagination)
$params = [
    "noPagination" => true
];

// Build final URL with query string
$finalUrl = $url . '?' . http_build_query($params);

// Initialize cURL
$ch = curl_init($finalUrl);

// Headers
$headers = [
    "Accept: application/json",
    "Authorization: Bearer " . $token,
    "Content-Type: application/json",
    "X-tenant: " . $tenant
];

curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

// Execute request
$response = curl_exec($ch);

// Error handling
if (curl_errno($ch)) {
    echo "cURL Error: " . curl_error($ch);
    exit;
}

curl_close($ch);

// Decode JSON response
$data = json_decode($response, true);

// Check if unauthenticated
if (isset($data['message']) && $data['message'] === 'Unauthenticated.') {
    echo "Error: Invalid Bearer Token or Tenant.";
    exit;
}

// Print the businesses
if (!empty($data['data'])) {
    echo "<h3>Merchant Businesses</h3>";
    echo "<ul>";
    foreach ($data['data'] as $business) {
        echo "<li>";
        echo "ID: " . $business['id'] . "<br>";
        echo "Ref No: " . $business['ref_no'] . "<br>";
        echo "Merchant ID: " . $business['merchant_id'] . "<br>";
        echo "Business Bank Detail ID: " . $business['business_bank_detail_id'] . "<br>";
        echo "Business Name: " . $business['business_name'] . "<br>";
        echo "Is Default: " . ($business['is_default'] ? "Yes" : "No") . "<br>";
        echo "Created At: " . $business['created_at'] . "<br>";
        echo "Updated At: " . $business['updated_at'];
        echo "</li><br>";
    }
    echo "</ul>";
} else {
    echo "No businesses found.";
}
?>
