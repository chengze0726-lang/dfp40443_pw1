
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

$users = require __DIR__ . '/data/users.php';

$error = '';
$email = '';

if (!isset($_SESSION['login_attempts'])) {
    $_SESSION['login_attempts'] = [];
}

$now = time();

// Remove expired login attempts (older than 5 minutes)
$_SESSION['login_attempts'] = array_filter(
    $_SESSION['login_attempts'],
    function ($attemptTime) use ($now) {
        return $attemptTime > $now - 300;
    }
);

$remainingTime = 0;

if (count($_SESSION['login_attempts']) >= 3) {
    $lastAttempt = end($_SESSION['login_attempts']);
    $remainingTime = max(0, 300 - ($now - $lastAttempt));
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($remainingTime > 0) {

        $error = 'Too many failed attempts. Please try again in '
            . ceil($remainingTime / 60) . ' minute(s).';

    } else {

        $authenticated = false;
        $loggedInUser = null;

        foreach ($users as $user) {

            if (
                strtolower($user['email']) === strtolower($email)
                && password_verify($password, $user['password'])
            ) {
                $authenticated = true;
                $loggedInUser = $user;
                break;
            }
        }

        if ($authenticated) {

            session_regenerate_id(true);

            $_SESSION['user'] = [
                'email' => $loggedInUser['email'],
                'name' => $loggedInUser['name']
            ];

            $_SESSION['last_activity'] = time();
            unset($_SESSION['login_attempts']);

            header('Location: index.php');
            exit;

        } else {

            $_SESSION['login_attempts'][] = time();

            $error = 'Invalid email or password.';

            if (count($_SESSION['login_attempts']) >= 3) {
                $error = 'Too many failed attempts. Please try again in 5 minutes.';
            }
        }
    }
}

require_once __DIR__ . '/includes/header.php';
?>

<div class="container mt-5" style="max-width: 450px;">

    <h2 class="mb-4 text-center">Login</h2>

    <?php if ($error !== ''): ?>

        <div class="alert alert-danger">
            <?= htmlspecialchars($error) ?>
        </div>

    <?php endif; ?>

    <form method="POST" action="login.php">

        <div class="mb-3">
            <label class="form-label">Email Address</label>

            <input
                type="email"
                name="email"
                class="form-control"
                value="<?= htmlspecialchars($email) ?>"
                required>
        </div>

        <div class="mb-3">
            <label class="form-label">Password</label>

            <input
                type="password"
                name="password"
                class="form-control"
                required>
        </div>

        <button type="submit" class="btn btn-primary w-100">
            Login
        </button>

    </form>

</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
