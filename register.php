<?php
// register.php - Registration form and registration logic.

declare(strict_types=1);

require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/db.php';

if (is_logged_in()) {
    redirect('welcome.php');
}

$fullName  = '';
$email     = '';
$errors    = [];
$formError = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullName = trim(post_string('full_name'));
    $email    = strtolower(trim(post_string('email')));
    $password = post_string('password');          // not trimmed
    $confirm  = post_string('confirm_password');  // not trimmed

    if ($confirm === '') {
        $confirmError = 'Please confirm your password.';
    } elseif ($confirm !== $password) {
        $confirmError = 'Passwords do not match.';
    } else {
        $confirmError = null;
    }

    $errors = array_filter([
        'full_name'        => validate_name($fullName),
        'email'            => validate_email($email),
        'password'         => validate_password($password),
        'confirm_password' => $confirmError,
    ]);

    try {
        if (!isset($errors['email'])) {
            $statement = db()->prepare('SELECT id FROM users WHERE email = ? LIMIT 1');
            $statement->execute([$email]);

            if ($statement->fetch() !== false) {
                $errors['email'] = 'This email address is already registered.';
            }
        }

        if ($errors === []) {
            $statement = db()->prepare(
                'INSERT INTO users (full_name, email, password_hash) VALUES (?, ?, ?)'
            );
            $statement->execute([$fullName, $email, password_hash($password, PASSWORD_DEFAULT)]);

            set_flash('success', 'Registration successful. You may now sign in.');
            redirect('login.php');
        }
    } catch (PDOException $exception) {
        if ((string) $exception->getCode() === '23000') {
            $errors['email'] = 'This email address is already registered.';
        } else {
            error_log('Registration failed: ' . $exception->getMessage());
            $formError = 'Something went wrong. Please try again.';
        }
    }
}

$pageTitle = 'Create your account';
require __DIR__ . '/includes/header.php';
?>
            <h1 class="card-title">Create your account</h1>
            <p class="card-subtitle">Complete the form below to register.</p>

<?php if ($errors !== []): ?>
            <?= alert('error', 'Please correct the errors below.') ?>
<?php endif; ?>
<?php if ($formError !== null): ?>
            <?= alert('error', $formError) ?>
<?php endif; ?>

            <form class="form" method="POST" action="register.php" novalidate>
                <div class="field">
                    <label for="full_name">Full name</label>
                    <input type="text" id="full_name" name="full_name" autocomplete="name"
                           value="<?= e($fullName) ?>"<?= field_aria($errors, 'full_name') ?>>
                    <?= field_error($errors, 'full_name') ?>
                </div>

                <div class="field">
                    <label for="email">Email address</label>
                    <input type="email" id="email" name="email" autocomplete="email"
                           value="<?= e($email) ?>"<?= field_aria($errors, 'email') ?>>
                    <?= field_error($errors, 'email') ?>
                </div>

                <div class="field">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" autocomplete="new-password"<?= field_aria($errors, 'password', 'password-hint') ?>>
                    <?= field_error($errors, 'password') ?>
                    <small class="field-hint" id="password-hint">Use 8 to 64 characters with uppercase and lowercase letters, a number, and a symbol.</small>
                </div>

                <div class="field">
                    <label for="confirm_password">Confirm password</label>
                    <input type="password" id="confirm_password" name="confirm_password" autocomplete="new-password"<?= field_aria($errors, 'confirm_password') ?>>
                    <?= field_error($errors, 'confirm_password') ?>
                </div>

                <button type="submit" class="button button-primary">Register</button>
            </form>

            <p class="switch">Already have an account? <a href="login.php">Sign in</a></p>
<?php require __DIR__ . '/includes/footer.php'; ?>
