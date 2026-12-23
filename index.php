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

$courts = require __DIR__ . '/data/courts.php';

require_once __DIR__ . '/includes/header.php';
?>

<div class="container mt-4">

    <h2 class="mb-3">Welcome to CourtBook</h2>

    <p>Choose your preferred sports court.</p>

    <div class="row">

        <?php foreach ($courts as $court): ?>

            <div class="col-md-4 mb-3">

                <div class="card h-100 shadow-sm">

                    <div class="card-body">

                        <h5 class="card-title">
                            <?= htmlspecialchars($court['name']) ?>
                        </h5>

                        <p class="card-text">
                            <strong>Type:</strong>
                            <?= htmlspecialchars($court['type']) ?>
                        </p>

                        <p>
                            <strong>Normal Rate:</strong>
                            RM <?= number_format($court['normalRate'], 2) ?>/hour
                        </p>

                        <p>
                            <strong>Peak Rate:</strong>
                            RM <?= number_format($court['peakRate'], 2) ?>/hour
                        </p>

                        <a href="booking_form.php?court=<?= urlencode($court['id']) ?>"
                           class="btn btn-primary">
                            Book Now
                        </a>

                    </div>

                </div>

            </div>

        <?php endforeach; ?>

    </div>

</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
