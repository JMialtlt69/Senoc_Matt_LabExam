<?php
// welcome.php - Protected page shown after a successful sign-in.

declare(strict_types=1);

require_once __DIR__ . '/includes/functions.php';

if (!is_logged_in()) {
    set_flash('error', 'Please sign in to continue.');
    redirect('login.php');
}

$pageTitle = 'Welcome';
require __DIR__ . '/includes/header.php';
?>
            <h1 class="card-title">Welcome, <?= e($_SESSION['user_name'] ?? '') ?></h1>
            <p class="card-subtitle">You are signed in.</p>

            <a class="button button-secondary" href="logout.php">Sign out</a>
<?php require __DIR__ . '/includes/footer.php'; ?>
