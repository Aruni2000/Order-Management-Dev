<?php
// Include database connection
include($_SERVER['DOCUMENT_ROOT'] . '/Sortiq/dist/connection/db_connection.php');

// Set content type and CORS
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: https://v1.api.curfox.com/api/public/merchant/order/tracking-info'); // change if different
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

// Get the courier callback parameters
$waybill_id = isset($_POST["waybill_id"]) ? $_POST["waybill_id"] : '';
$current_status = isset($_POST["current_status"]) ? strtoupper(trim($_POST["current_status"])) : '';
$last_update_time = isset($_POST["last_scan_date"]) ? $_POST["last_scan_date"] : date('Y-m-d H:i:s');

// Log incoming webhook
error_log("Royal Webhook received - Waybill: $waybill_id | Status: $current_status | Time: $last_update_time");

// Validate required fields
if (empty($waybill_id) || empty($current_status)) {
    http_response_code(400);
    echo json_encode(['error' => 'Missing required fields: waybill_id or current_status']);
    exit;
}

// =======================
// STATUS MAPPING SECTION
// =======================

$status_map = [
 
    //WAITING
    // 'CONFIRMED' => 'waiting',

    //CANCEL
    'CANCELLED' => 'cancel',

     //PROCESSING
    'DEFAULT WAREHOUSE CHANGE' => 'processing',
    'RECEIVED AT DESTINATION WAREHOUSE' => 'processing',

    //RETURN COMPLETE
    'RETURNED TO MERCHANT' => 'return complete',
    'ASSIGN TO RETURN RIDER' => 'return complete',
    'RECEIVED FAILED BY WALKING CUSTOMER' => 'return complete',

    //PICKUP
    'PICKUP RIDER ASSIGNED' => 'pickup',
    'PICKED UP' => 'pickup',
    'DELIVERED BY PICKUP RIDER' => 'pickup',
    'DISPATCH TO ORIGIN WAREHOUSE' => 'pickup',

    //PENDING TO DELIVER
    'CHANGE DESTINATION' => 'pending to deliver',
    'RESCHEDULED' => 'pending to deliver',
    'FAILED TO DELIVER' => 'pending to deliver',
    'RETURN RESCHEDULE' => 'return pending',

    //RETURN
    'RETURN TO ORIGIN WAREHOUSE (INVALID DESTINATION)' => 'return',
    'RETURN TO WAREHOUSE (FAILED TO RETURN)' => 'return',
    'RECEIVED TO ORIGIN WAREHOUSE (FAILED TO DELIVER)' => 'return',
    'RETURN TO CLIENT' => 'return',
    'RECEIVED FAILED ORDER' => 'return',
    'RECEIVED RETURN FROM MAIN WAREHOUSE' => 'return',
    'ASSIGNED TO RETURN RIDER' => 'return',
    'INVALID DESTINATION' => 'return',
    'RECEIVED FROM WAREHOUSE (FAILED TO RETURN)' => 'return',

    //COURIER DISPATCH
    'ASSIGNED TO DESTINATION RIDER' => 'courier dispatch',

    //DELIVERED
    'DELIVERED' => 'delivered',
    'PARTIALLY DELIVERED' => 'delivered',

    //TRANSFER
    'DISPATCHED FROM ORIGIN WAREHOUSE' => 'transfer',
    'RECEIVED TO ORIGIN WAREHOUSE' => 'transfer',

    //RETURN TRANSFER
    'RETURN TO ORIGIN WAREHOUSE' => 'return transfer',
    'RETURN TO DESTINATION WAREHOUSE' => 'return transfer',
    'DISPATCHED RETURN FROM ORIGIN WAREHOUSE' => 'return transfer',

];

// Default fallback if not found
$status_update = isset($status_map[$current_status]) ? $status_map[$current_status] : strtolower($current_status);

// =======================
// DATABASE UPDATE SECTION
// =======================

$sql = "UPDATE order_header 
        SET status = ?, updated_at = ? 
        WHERE tracking_number = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("sss", $status_update, $last_update_time, $waybill_id);

if ($stmt->execute()) {
    if ($stmt->affected_rows > 0) {
        echo json_encode([
            'success' => true,
            'message' => 'Order status updated successfully',
            'waybill_id' => $waybill_id,
            'original_status' => $current_status,
            'mapped_status' => $status_update,
            'updated_at' => $last_update_time
        ]);
    } else {
        echo json_encode([
            'success' => false,
            'message' => 'No order found with provided waybill_id',
            'waybill_id' => $waybill_id
        ]);
    }
} else {
    http_response_code(500);
    echo json_encode(['error' => 'Database update failed: ' . $conn->error]);
}

// Close resources
$stmt->close();
$conn->close();
?>
