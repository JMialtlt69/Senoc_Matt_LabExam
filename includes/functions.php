<?php
// includes/functions.php - Starts the session and defines shared helpers and form validators.

declare(strict_types=1);

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start([
        'cookie_httponly' => true,
        'cookie_samesite' => 'Lax',
    ]);
}

/* ---------- Output and navigation ---------- */

/** Escapes a value for safe HTML output. Null becomes an empty string. */
function e(mixed $value): string
{
    return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES, 'UTF-8');
}

/** Sends a redirect header and stops the script. */
function redirect(string $url): never
{
    header('Location: ' . $url);
    exit;
}

/** Reads a POST field as a string; missing or non-string values become ''. */
function post_string(string $key): string
{
    $value = $_POST[$key] ?? '';

    return is_string($value) ? $value : '';
}

/* ---------- Session helpers ---------- */

/** Stores a one-time message (type: success or error) for the next page. */
function set_flash(string $type, string $message): void
{
    $_SESSION['flash'] = [
        'type'    => $type === 'success' ? 'success' : 'error',
        'message' => $message,
    ];
}

/** Returns the one-time message, if any, and removes it from the session. */
function get_flash(): ?array
{
    $flash = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);

    return is_array($flash) ? $flash : null;
}

/** True when a user is signed in. */
function is_logged_in(): bool
{
    return isset($_SESSION['user_id']);
}

/* ---------- Markup helpers ---------- */

/** Builds an alert banner (success or error) with an icon and escaped text. */
function alert(string $type, string $message): string
{
    $type = $type === 'success' ? 'success' : 'error';
    $icon = $type === 'success'
        ? '<circle cx="12" cy="12" r="9"/><path d="m8.5 12.5 2.5 2.5 4.5-5"/>'
        : '<circle cx="12" cy="12" r="9"/><path d="M12 7.5v5.5"/><path d="M12 16.5h.01"/>';

    return '<div class="alert alert-' . $type . '" role="alert">'
        . '<svg class="alert-icon" viewBox="0 0 24 24" aria-hidden="true" focusable="false">' . $icon . '</svg>'
        . '<span>' . e($message) . '</span>'
        . '</div>';
}

/** Returns aria-invalid / aria-describedby attributes for an input. */
function field_aria(array $errors, string $name, string $hintId = ''): string
{
    $describedBy = [];
    $attributes  = '';

    if (isset($errors[$name])) {
        $attributes   .= ' aria-invalid="true"';
        $describedBy[] = $name . '-error';
    }

    if ($hintId !== '') {
        $describedBy[] = $hintId;
    }

    if ($describedBy !== []) {
        $attributes .= ' aria-describedby="' . e(implode(' ', $describedBy)) . '"';
    }

    return $attributes;
}

/** Returns the error message element shown under an input, or '' if valid. */
function field_error(array $errors, string $name): string
{
    if (!isset($errors[$name])) {
        return '';
    }

    return '<small class="field-error" id="' . e($name) . '-error">' . e($errors[$name]) . '</small>';
}

/* ---------- Validators (return null if valid, otherwise the message) ---------- */

function validate_name(string $name): ?string
{
    if ($name === '') {
        return 'Full name is required.';
    }

    $length = mb_strlen($name, 'UTF-8');
    if ($length < 2 || $length > 50) {
        return 'Full name must be 2 to 50 characters.';
    }

    if (preg_match("/^[\\p{L} .'-]+$/u", $name) !== 1) {
        return 'Full name may contain only letters, spaces, periods, apostrophes, and hyphens.';
    }

    return null;
}

function validate_email(string $email): ?string
{
    if ($email === '') {
        return 'Email address is required.';
    }

    if (mb_strlen($email, 'UTF-8') > 100) {
        return 'Email address must not exceed 100 characters.';
    }

    if (filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
        return 'Enter a valid email address (e.g., name@example.com).';
    }

    return null;
}

function validate_password(string $password): ?string
{
    if ($password === '') {
        return 'Password is required.';
    }

    $length = mb_strlen($password, 'UTF-8');
    if ($length < 8) {
        return 'Password must be at least 8 characters.';
    }

    if ($length > 64) {
        return 'Password must not exceed 64 characters.';
    }

    if (preg_match('/\p{Lu}/u', $password) !== 1) {
        return 'Password must contain at least one uppercase letter.';
    }

    if (preg_match('/\p{Ll}/u', $password) !== 1) {
        return 'Password must contain at least one lowercase letter.';
    }

    if (preg_match('/[0-9]/', $password) !== 1) {
        return 'Password must contain at least one number.';
    }

    if (preg_match('/[^\p{L}0-9]/u', $password) !== 1) {
        return 'Password must contain at least one symbol.';
    }

    return null;
}
