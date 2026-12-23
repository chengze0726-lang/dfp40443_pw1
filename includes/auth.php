
<?php
/*
 * Full Name: LIM CHENG ZE
 * Student Reg. Number: 18DIT25F1166
 * Class: SW4-G1
 * Course: DFP40443 - Full Stack Web Development
 * Assessment: Practical Work 1
 * Academic Session: Session II : 2026/2027
 */

require_once __DIR__ . '/config.php';

// Check whether the user is logged in
if (!isset($_SESSION['user'])) {
    header('Location: login.php');
    exit;
}

// Check 10-minute inactivity timeout
if (
    isset($_SESSION['last_activity'])
    && time() - $_SESSION['last_activity'] > 600
) {
    // Clear session data
    $_SESSION = [];

    // Delete session cookie
    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();

        setcookie(session_name(), '', [
            'expires' => time() - 42000,
            'path' => $params['path'],
            'secure' => $params['secure'],
            'httponly' => $params['httponly'],
            'samesite' => 'Lax'
        ]);
    }

    session_destroy();

    header('Location: login.php?status=timeout');
    exit;
}

// Update last activity time
$_SESSION['last_activity'] = time();
