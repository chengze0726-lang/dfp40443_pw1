<?php

require_once __DIR__ . '/src/Booking/FeeCalculator.php';

$courts = require __DIR__ . '/data/courts.php';

$calculator = new App\Booking\FeeCalculator($courts);

try {
    $fee = $calculator->calculateBookingFee('C001', '16:00', 3);

    echo "Booking Fee: RM " . number_format($fee, 2);

} catch (InvalidArgumentException $e) {

    echo "Error: " . htmlspecialchars($e->getMessage());

}