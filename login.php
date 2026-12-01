<?php
// login.php - Sign-in form and login logic.

declare(strict_types=1);

require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/db.php';

if (is_logged_in()) {
    redirect('welcome.php');
}

$email     = '';
$errors    = [];
$formError = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = strtolower(trim(post_string('email')));
    $password = post_string('password'); // not trimmed

    $errors = array_filter([
        'email'    => validate_email($email),
        'password' => $password === '' ? 'Password is required.' : null,
    ]);

    if ($errors === []) {
        try {
            $statement = db()->prepare('SELECT id, full_name, password_hash FROM users WHERE email = ? LIMIT 1');
            $statement->execute([$email]);
            $user = $statement->fetch();

            if ($user !== false && password_verify($password, $user['password_hash'])) {
                session_regenerate_id(true);
                $_SESSION['user_id']   = (int) $user['id'];
                $_SESSION['user_name'] = $user['full_name'];

                set_flash('success', 'You have signed in successfully.');
                redirect('welcome.php');
            }

            // Same message for an unknown email and a wrong password.
            $formError = 'Incorrect email address or password.';
        } catch (PDOException $exception) {
            error_log('Login failed: ' . $exception->getMessage());
            $formError = 'Something went wrong. Please try again.';
        }
    }
}

$pageTitle = 'Sign in';
require __DIR__ . '/includes/header.php';
?>
            <h1 class="card-title">Sign in to your account</h1>
            <p class="card-subtitle">Enter your email address and password to continue.</p>

<?php if ($errors !== []): ?>
            <?= alert('error', 'Please correct the errors below.') ?>
<?php endif; ?>
<?php if ($formError !== null): ?>
            <?= alert('error', $formError) ?>
<?php endif; ?>

            <form class="form" method="POST" action="login.php" novalidate>
                <div class="field">
                    <label for="email">Email address</label>
                    <input type="email" id="email" name="email" autocomplete="email"
                           placeholder="name@example.com"
                           value="<?= e($email) ?>"<?= field_aria($errors, 'email') ?>>
                    <?= field_error($errors, 'email') ?>
                </div>

                <div class="field">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" autocomplete="current-password"<?= field_aria($errors, 'password') ?>>
                    <?= field_error($errors, 'password') ?>
                </div>

                <button type="submit" class="button button-primary">Sign in</button>
            </form>

            <p class="switch">No account yet? <a href="register.php">Register</a></p>
<?php require __DIR__ . '/includes/footer.php'; ?>
