<?php
header('Content-Type: application/json');

// Set timezone to Philippine time
date_default_timezone_set('Asia/Manila');

$tracking_number = $_GET['tracking_number'] ?? '';

if (empty($tracking_number) || !preg_match('/^HB\d+$/', $tracking_number)) {
    http_response_code(400);
    echo json_encode([
        'error' => 'Invalid tracking number format',
        'message' => 'Tracking number should start with HB followed by numbers'
    ]);
    exit;
}

// Extract timestamp from tracking number to determine order placement time
// Format: HB{YYYYMMDDHHMMSS}{sequence_number}
if (preg_match('/^HB(\d{14})$/', $tracking_number, $matches)) {
    // Full timestamp format
    $order_timestamp = strtotime(
        substr($matches[1], 0, 4) . '-' .  // Year
        substr($matches[1], 4, 2) . '-' .  // Month
        substr($matches[1], 6, 2) . ' ' .   // Day
        substr($matches[1], 8, 2) . ':' .   // Hour
        substr($matches[1], 10, 2) . ':' .  // Minute
        substr($matches[1], 12, 2)           // Second
    );
} elseif (preg_match('/^HB(\d{14})\d+$/', $tracking_number, $matches)) {
    // Full timestamp format with additional digits
    $order_timestamp = strtotime(
        substr($matches[1], 0, 4) . '-' .  // Year
        substr($matches[1], 4, 2) . '-' .  // Month
        substr($matches[1], 6, 2) . ' ' .   // Day
        substr($matches[1], 8, 2) . ':' .   // Hour
        substr($matches[1], 10, 2) . ':' .  // Minute
        substr($matches[1], 12, 2)           // Second
    );
} elseif (preg_match('/^HB(\d{8})\d+$/', $tracking_number, $matches)) {
    // Date-only format
    $order_date = $matches[1]; // YYYYMMDD
    $order_timestamp = strtotime($order_date);
} else {
    // If format doesn't match, use current time
    $order_timestamp = time();
}

// If we can't parse the date, use current time
if ($order_timestamp === false) {
    $order_timestamp = time();
}

// Calculate elapsed time since order placement
$elapsed_seconds = time() - $order_timestamp;

// Determine status based on elapsed time with realistic 30-minute food delivery intervals
// Phase 1: Processing (0-2 minutes) - Order received at Healthy Bites Central Kitchen
// Phase 2: Preparing (2-10 minutes) - Food preparation
// Phase 3: Packaging (10-15 minutes) - Quality check and packaging
// Phase 4: In Transit (15-30 minutes) - Out for delivery
// Phase 5: Delivered (30+ minutes) - Delivered to customer
if ($elapsed_seconds < 120) { // 2 minutes
    $selected_status = 'processing';
} elseif ($elapsed_seconds < 600) { // 10 minutes
    $selected_status = 'preparing';
} elseif ($elapsed_seconds < 900) { // 15 minutes
    $selected_status = 'packaging';
} elseif ($elapsed_seconds < 1800) { // 30 minutes
    $selected_status = 'transit';
} else {
    $selected_status = 'delivered';
}

$statuses = [
    'processing' => [
        'status' => 'processing',
        'eta' => '30 minutes',
        'tracking_details' => [
            [
                'date' => date('Y-m-d H:i:s'),
                'status' => 'Order received',
                'location' => 'Healthy Bites Central Kitchen'
            ]
        ]
    ],
    'preparing' => [
        'status' => 'preparing',
        'eta' => '30 minutes',
        'tracking_details' => [
            [
                'date' => date('Y-m-d H:i:s', time() - 120),
                'status' => 'Order confirmed',
                'location' => 'Healthy Bites Central Kitchen'
            ],
            [
                'date' => date('Y-m-d H:i:s'),
                'status' => 'Food preparation started',
                'location' => 'Healthy Bites Kitchen'
            ]
        ]
    ],
    'packaging' => [
        'status' => 'packaging',
        'eta' => '30 minutes',
        'tracking_details' => [
            [
                'date' => date('Y-m-d H:i:s', time() - 600),
                'status' => 'Food preparation completed',
                'location' => 'Healthy Bites Kitchen'
            ],
            [
                'date' => date('Y-m-d H:i:s', time() - 300),
                'status' => 'Quality check and packaging',
                'location' => 'Healthy Bites Packaging Center'
            ],
            [
                'date' => date('Y-m-d H:i:s', time() - 120),
                'status' => 'Package sealed and labeled',
                'location' => 'Ready for delivery'
            ]
        ]
    ],
    'transit' => [
        'status' => 'transit',
        'eta' => '30 minutes',
        'tracking_details' => [
            [
                'date' => date('Y-m-d H:i:s', time() - 900),
                'status' => 'Order packaged and ready',
                'location' => 'Healthy Bites Central Kitchen'
            ],
            [
                'date' => date('Y-m-d H:i:s', time() - 600),
                'status' => 'Package picked up by delivery rider',
                'location' => 'Healthy Bites Distribution Center'
            ],
            [
                'date' => date('Y-m-d H:i:s', time() - 300),
                'status' => 'Out for delivery',
                'location' => 'On the way to you'
            ],
            [
                'date' => date('Y-m-d H:i:s', time() - 120),
                'status' => 'Approaching delivery location',
                'location' => 'Near your address'
            ],
            [
                'date' => date('Y-m-d H:i:s'),
                'status' => 'Arrived at delivery location',
                'location' => 'At your doorstep'
            ]
        ]
    ],
    'delivered' => [
        'status' => 'delivered',
        'eta' => '30 minutes',
        'tracking_details' => [
            [
                'date' => date('Y-m-d H:i:s', time() - 1800),
                'status' => 'Order confirmed',
                'location' => 'Healthy Bites Central Kitchen'
            ],
            [
                'date' => date('Y-m-d H:i:s', time() - 900),
                'status' => 'Food preparation started',
                'location' => 'Healthy Bites Kitchen'
            ],
            [
                'date' => date('Y-m-d H:i:s', time() - 300),
                'status' => 'Food preparation completed',
                'location' => 'Healthy Bites Kitchen'
            ],
            [
                'date' => date('Y-m-d H:i:s', time() - 120),
                'status' => 'Out for delivery',
                'location' => 'On the way to you'
            ],
            [
                'date' => date('Y-m-d H:i:s'),
                'status' => 'Delivered',
                'location' => 'Your doorstep'
            ]
        ]
    ],
    'exception' => [
        'status' => 'exception',
        'eta' => '30 minutes',
        'tracking_details' => [
            [
                'date' => date('Y-m-d H:i:s', time() - 120),
                'status' => 'Order confirmed',
                'location' => 'Healthy Bites Central Kitchen'
            ],
            [
                'date' => date('Y-m-d H:i:s'),
                'status' => 'Delivery delayed',
                'location' => 'Preparing your food'
            ]
        ]
    ]
];

echo json_encode($statuses[$selected_status]);
?>