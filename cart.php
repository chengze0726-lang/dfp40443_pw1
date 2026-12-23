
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

// Remove booking from cart
if (isset($_GET['remove'])) {
    $index = filter_var($_GET['remove'], FILTER_VALIDATE_INT);

    if ($index !== false && isset($_SESSION['cart'][$index])) {
        unset($_SESSION['cart'][$index]);
        $_SESSION['cart'] = array_values($_SESSION['cart']);
    }

    header('Location: cart.php');
    exit;
}

require_once __DIR__ . '/includes/header.php';

$cart = $_SESSION['cart'] ?? [];
$total = 0;

foreach ($cart as $booking) {
    $total += $booking['fee'];
}
?>

<div class="container mt-4">

    <h2>My Booking Cart</h2>

    <?php if (empty($cart)): ?>

        <div class="alert alert-info">
            Your cart is currently empty.
        </div>

    <?php else: ?>

        <div class="table-responsive">

            <table class="table table-bordered table-striped">

                <thead class="table-dark">
                    <tr>
                        <th>Court</th>
                        <th>Date</th>
                        <th>Start Time</th>
                        <th>Hours</th>
                        <th>Fee (RM)</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>

                    <?php foreach ($cart as $index => $booking): ?>

                        <tr>
                            <td><?= htmlspecialchars($booking['courtName']) ?></td>

                            <td><?= htmlspecialchars($booking['bookingDate']) ?></td>

                            <td><?= htmlspecialchars($booking['startTime']) ?></td>

                            <td><?= htmlspecialchars((string) $booking['hours']) ?></td>

                            <td><?= number_format($booking['fee'], 2) ?></td>

                            <td>
                                <a
                                    href="cart.php?remove=<?= $index ?>"
                                    class="btn btn-danger btn-sm"
                                    onclick="return confirm('Remove this booking?')">
                                    Remove
                                </a>
                            </td>
                        </tr>

                    <?php endforeach; ?>

                </tbody>

                <tfoot>
                    <tr>
                        <th colspan="4" class="text-end">Total:</th>
                        <th colspan="2">
                            RM <?= number_format($total, 2) ?>
                        </th>
                    </tr>
                </tfoot>

            </table>

        </div>

    <?php endif; ?>

    <a href="index.php" class="btn btn-secondary">
        Back to Home
    </a>

    <a href="booking_form.php" class="btn btn-primary">
        Add Another Booking
    </a>

</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
