<?php
function tracking_session_start()
{
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_cache_limiter('');
        session_start();
    }
}

function tracking_send_private_headers()
{
    header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
    header('Pragma: no-cache');
    header('Expires: 0');
}

function tracking_destroy_session()
{
    if (session_status() !== PHP_SESSION_ACTIVE) {
        return;
    }

    $_SESSION = array();
    session_unset();

    if (ini_get('session.use_cookies')) {
        $cookieParams = session_get_cookie_params();
        $cookieOptions = array(
            'expires' => time() - 42000,
            'path' => $cookieParams['path'],
            'secure' => $cookieParams['secure'],
            'httponly' => $cookieParams['httponly'],
            'samesite' => isset($cookieParams['samesite']) ? $cookieParams['samesite'] : 'Lax'
        );

        if ($cookieParams['domain'] !== '') {
            $cookieOptions['domain'] = $cookieParams['domain'];
        }

        setcookie(session_name(), '', $cookieOptions);
    }

    session_destroy();
}

function tracking_require_role($role, $loginUrl)
{
    tracking_session_start();
    tracking_send_private_headers();

    if (
        !isset($_SESSION['user_id'])
        || !isset($_SESSION['username'])
        || !isset($_SESSION['role'])
        || $_SESSION['role'] !== $role
    ) {
        header('Location: ' . $loginUrl, true, 302);
        exit();
    }

    $now = time();
    if (isset($_SESSION['last_activity'])) {
        $lastActivity = filter_var($_SESSION['last_activity'], FILTER_VALIDATE_INT);
        if ($lastActivity === false || $now - $lastActivity > 1800) {
            tracking_destroy_session();
            header('Location: ' . $loginUrl, true, 302);
            exit();
        }
    }

    $_SESSION['last_activity'] = $now;
}
