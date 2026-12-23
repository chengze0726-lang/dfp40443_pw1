
<?php
/*
 * Full Name: LIM CHENG ZE
 * Student Reg. Number: 18DIT25F1166
 * Class: SW4-G1
 * Course: DFP40443 - Full Stack Web Development
 * Assessment: Practical Work 1
 * Academic Session: Session II : 2026/2027
 */

require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/src/Booking/FeeCalculator.php';

use App\Booking\FeeCalculator;

$courts = require __DIR__ . '/data/courts.php';

$errors = [];
$fee = null;

$courtId = $_POST['courtId'] ?? $_GET['court'] ?? '';
$bookingDate = $_POST['bookingDate'] ?? '';
$startTime = $_POST['startTime'] ?? '';
$hours = $_POST['hours'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Validate court
    $selectedCourt = null;

    foreach ($courts as $court) {
    if ($court['id'] === $courtId) {
        $selectedCourt = $court;
        break;
        }
    }

if ($selectedCourt === null) {
    $errors[] = "Please select a valid court.";
}

    // Validate booking date
    $dateParts = explode('-', $bookingDate);

    $validDate = count($dateParts) === 3
        && checkdate(
            (int) ($dateParts[1] ?? 0),
            (int) ($dateParts[2] ?? 0),
            (int) ($dateParts[0] ?? 0)
        );

    if (!$validDate || $bookingDate < date('Y-m-d')) {
        $errors[] = "Please select a valid date that is not in the past.";
    }

    // Validate start time
    if (!preg_match('/^(?:[01]\d|2[0-3]):00$/', $startTime)) {
        $errors[] = "Start time must be in full hours.";
    } else {
        $startHour = (int) substr($startTime, 0, 2);

        if ($startHour < 8 || $startHour >= 22) {
            $errors[] = "Start time must be between 08:00 and 21:00.";
        }
    }

    // Validate number of hours
    $validHours = filter_var(
        $hours,
        FILTER_VALIDATE_INT,
        [
            'options' => [
                'min_range' => 1,
                'max_range' => 4
            ]
        ]
    );

    if ($validHours === false) {
        $errors[] = "Booking hours must be between 1 and 4.";
    } elseif (
        preg_match('/^(?:[01]\d|2[0-3]):00$/', $startTime)
        && (int) substr($startTime, 0, 2) + $validHours > 22
    ) {
        $errors[] = "Booking must end by 22:00.";
    }

    // Calculate booking fee
    if (empty($errors)) {
    try {
        $calculator = new FeeCalculator($courts);
        $fee = $calculator->calculateBookingFee($courtId, $startTime, $hours);

        // Save booking into session cart
        if (!isset($_SESSION['cart'])) {
            $_SESSION['cart'] = [];
        }

        $_SESSION['cart'][] = [
            'courtId' => $courtId,
            'courtName' => $selectedCourt['name'],
            'bookingDate' => $bookingDate,
            'startTime' => $startTime,
            'hours' => $hours,
            'fee' => $fee
        ];

        // Remember the user's preferred court for 30 days
        setcookie('preferred_court', $courtId, [
            'expires' => time() + (30 * 24 * 60 * 60),
            'path' => '/',
            'httponly' => true,
            'samesite' => 'Lax'
        ]);

    } catch (InvalidArgumentException $e) {
        error_log($e->getMessage());
        $errors[] = 'Unable to calculate booking fee. Please check your booking details.';
    }
}
}

require_once __DIR__ . '/includes/header.php';
?>

<div class="container mt-4">

    <h2>Book a Sports Court</h2>

    <p>Please enter your booking details below.</p>

    <?php if (!empty($errors)): ?>

        <div class="alert alert-danger">
            <strong>Please correct the following errors:</strong>

            <ul class="mb-0">
                <?php foreach ($errors as $error): ?>
                    <li><?= htmlspecialchars($error) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>

    <?php endif; ?>

    <form method="POST" action="booking_form.php">

        <div class="mb-3">
            <label class="form-label">Select Court</label>

            <select name="courtId" class="form-select" required>

                <option value="">Choose a court</option>

                <?php foreach ($courts as $court): ?>

                    <option
                        value="<?= htmlspecialchars($court['id']) ?>"
                        <?= $courtId === $court['id'] ? 'selected' : '' ?>>

                        <?= htmlspecialchars($court['name']) ?>

                    </option>

                <?php endforeach; ?>

            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Booking Date</label>

            <input
                type="date"
                name="bookingDate"
                class="form-control"
                value="<?= htmlspecialchars($bookingDate) ?>"
                min="<?= date('Y-m-d') ?>"
                required>
        </div>

        <div class="mb-3">
            <label class="form-label">Start Time</label>

            <select name="startTime" class="form-select" required>

                <option value="">Choose start time</option>

                <?php for ($hour = 8; $hour < 22; $hour++): ?>

                    <?php $time = sprintf('%02d:00', $hour); ?>

                    <option
                        value="<?= $time ?>"
                        <?= $startTime === $time ? 'selected' : '' ?>>

                        <?= $time ?>

                    </option>

                <?php endfor; ?>

            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Number of Hours</label>

            <select name="hours" class="form-select" required>

                <option value="">Choose hours</option>

                <?php for ($i = 1; $i <= 4; $i++): ?>

                    <option
                        value="<?= $i ?>"
                        <?= (string) $hours === (string) $i ? 'selected' : '' ?>>

                        <?= $i ?> Hour(s)

                    </option>

                <?php endfor; ?>

            </select>
        </div>

        <button type="submit" class="btn btn-primary">
            Calculate Fee
        </button>

    </form>

    <?php if ($fee !== null): ?>

        <div class="alert alert-success mt-4">

            <h5>Booking Fee Calculated Successfully!</h5>

            <p class="mb-0">
                Total Fee:
                <strong>RM <?= number_format($fee, 2) ?></strong>
            </p>

        </div>

    <?php endif; ?>

</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
