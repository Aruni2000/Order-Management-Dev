<?php
// Set response header to JSON
header('Content-Type: application/json; charset=utf-8');
// API URL with noPagination to get all states
$url = "https://v1.api.curfox.com/api/public/merchant/state?noPagination=true";

// Your token (from login response)
$token = "eyJ0eXAiOiJKV1QiLCJhbGciOiJSUzI1NiJ9.eyJhdWQiOiIxIiwianRpIjoiODk2OGQxNGRlMmFlYmUxMjQ3ZDI5Njg3MThlYWUwMDM2YjM3OTEzNzc4ZGU3ZjlmM2YxNDlhNjNlZjI1MmI5MGExMWIyZjc0ZDI4OTFkMTciLCJpYXQiOjE3NTkyODk5NDguODEwNTc0LCJuYmYiOjE3NTkyODk5NDguODEwNTc3LCJleHAiOjQ5MTQ5NjM1NDguNzk0MTY2LCJzdWIiOiI5MjUzIiwic2NvcGVzIjpbXX0.f_QtGVwwBqPjm3Kq9OFkSRW352ALzlnrEP9X7B2KxV0wZwLLcIJekl908NPyJAGIMqbvV7Gm5wTBb2raDdeqN1TF0ozihddnDTocPEcoYpWhaedM23Qv13GdsqKfz3Nj7XLADFxRlQX5G8-Va_QV5AeupkXa11rOVihJqyT6K-FQIBSb-J_58cdCWh_9E9lG6yWRpuztj0IslsYTXcCyhLYYpaFN6vsRABjnFBJMuqivv1yJvASbtP16FR1teCAXp_0sCI0iJ6Th37ZKQbmESfBxMJFfi6CH5Q-PnEkgKY2fV3BiXtPobjYji_j3pTdafY4BtiOuaLXC-tUd7mCD-sYy6B9C2bPeIgS6fSBppaxj6jROAzwytuviHd1mHOwrvnq8c2fWmGp4dg8rdjUDlRUayeDGoI35G2vCGQOaHEt9gAbdt_AaK0NMxQbkcxpGFEFpUZoVgFr0k2l4EXPeAJi8LM7eBJWtTBKRNEWSNncof-N51OxEQUhKy9cHR01FS5YW-q6TF__2O5sQ254I3Oh0lsKIpqOlY_5U7lq5gBcwHp37Y5NKwS9SiJWAG_aA_jbexpJST_w1jyuODxDlXvq7boCBczKW5r9S2go895z0AsW3eoENCbQePjBksFXHFhq2TUZaj0fZoocONwdnGyNGtj9TKOYPGl8np7kxTUI"; // use full token


// Your tenant
$tenant = "royalexpress";

// Initialize cURL
$ch = curl_init($url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    "Accept: application/json",
    "Authorization: Bearer $token",
    "Content-Type: application/json",
    "X-tenant: $tenant"
]);

// Execute API request
$response = curl_exec($ch);

// Handle errors
if (curl_errno($ch)) {
    echo json_encode([
        "message" => "Request failed",
        "error" => curl_error($ch)
    ], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
    curl_close($ch);
    exit;
}
curl_close($ch);

// Decode JSON to verify structure
$data = json_decode($response, true);

// If response is valid JSON, reprint neatly
if (json_last_error() === JSON_ERROR_NONE) {
    echo json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
} else {
    echo json_encode([
        "message" => "Invalid JSON response from API",
        "raw_response" => $response
    ], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
}
?>
