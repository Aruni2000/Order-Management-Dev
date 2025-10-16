<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Accept');

// Handle preflight OPTIONS request
if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {
    http_response_code(200);
    exit();
}

function getDistricts($province_id = null) {
    // TransExpress API endpoint
    $api_url = "https://portal.transexpress.lk/api/districts";
    
    // Add province_id parameter if provided
    if ($province_id !== null) {
        $api_url .= "?province_id=" . urlencode($province_id);
    }
    
    // Initialize cURL
    $ch = curl_init();
    
    // Set cURL options
    curl_setopt($ch, CURLOPT_URL, $api_url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Accept: application/json',
        'Content-Type: application/json',
        'User-Agent: Mozilla/5.0 (compatible; PHP cURL)'
    ]);
    curl_setopt($ch, CURLOPT_TIMEOUT, 30);
    curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, true);
    
    // Execute the request
    $response = curl_exec($ch);
    $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $curl_error = curl_error($ch);
    
    curl_close($ch);
    
    // Check for cURL errors
    if ($curl_error) {
        return [
            'success' => false,
            'error' => 'Connection error: ' . $curl_error,
            'data' => null
        ];
    }
    
    // Check HTTP status code
    if ($http_code !== 200) {
        return [
            'success' => false,
            'error' => 'HTTP error: ' . $http_code,
            'data' => null
        ];
    }
    
    // Decode JSON response
    $data = json_decode($response, true);
    
    // Check if JSON decoding was successful
    if (json_last_error() !== JSON_ERROR_NONE) {
        return [
            'success' => false,
            'error' => 'Invalid JSON response: ' . json_last_error_msg(),
            'data' => null
        ];
    }
    
    return [
        'success' => true,
        'error' => null,
        'data' => $data
    ];
}

// Main execution
try {
    // Get province_id from GET or POST parameters
    $province_id = null;
    
    if (isset($_GET['province_id'])) {
        $province_id = $_GET['province_id'];
    } elseif (isset($_POST['province_id'])) {
        $province_id = $_POST['province_id'];
    }
    
    // Validate province_id if provided
    if ($province_id !== null && (!is_numeric($province_id) || $province_id < 1)) {
        http_response_code(400);
        echo json_encode([
            'success' => false,
            'error' => 'Invalid province_id. Must be a positive integer.',
            'data' => null
        ]);
        exit();
    }
    
    // Fetch districts
    $result = getDistricts($province_id);
    
    // Set appropriate HTTP status code
    if (!$result['success']) {
        http_response_code(500);
    }
    
    // Return JSON response
    echo json_encode($result, JSON_PRETTY_PRINT);
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'error' => 'Server error: ' . $e->getMessage(),
        'data' => null
    ]);
}
?>