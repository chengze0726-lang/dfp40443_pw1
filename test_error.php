<?php

require_once __DIR__ . '/src/Booking/FeeCalculator.php';

$courts = require __DIR__ . '/data/courts.php';

$calculator = new App\Booking\FeeCalculator($courts);

try {

    // Test invalid court ID
    $fee = $calculator->calculateBookingFee('C999', '16:00', 3);

    echo "Booking Fee: RM " . number_format($fee, 2);

} catch (InvalidArgumentException $e) {

    // Record error details
    error_log(
        date('Y-m-d H:i:s') . " - " . $e->getMessage() . PHP_EOL,
        3,
        __DIR__ . '/logs/app.log'
    );

    // Display friendly message
    echo "Sorry, we cannot process your booking. Please check your booking details.";

}
