<?php
session_start();
echo '
    <div class="navbar">
        <div class="nav-left">
            <a href="index.php" class="logo">Dev<span class="logo-accent">Pulse</span></a>
            <nav class="nav-links">
                <a href="index.php" class="nav-link">Home</a>
                <a href="index.php#categories" class="nav-link">Categories</a>
            </nav>
        </div>
        <div class="nav-right">';

if (!isset($_SESSION['loggedin']) || ($_SESSION['loggedin'] != true)) {
    echo '
            <button class="btn btn-ghost" onclick="openModal(\'login-modal\')">Log in</button>
            <button class="btn btn-accent" onclick="openModal(\'signup-modal\')">Sign up</button>';
} else {
    echo '
            <div class="user-pill">
                <div class="user-dot">' . strtoupper(substr($_SESSION['username'], 0, 1)) . '</div>
                <span>' . htmlspecialchars($_SESSION['username']) . '</span>
            </div>
            <a href="partials/_logout_handle.php" class="btn btn-ghost btn-danger">Log out</a>';
}

echo '
        </div>
    </div>';

// Toasts
if (isset($_SESSION['toast'])) {
    $toast = $_SESSION['toast'];
    echo '<div class="toast toast-' . $toast['type'] . '" id="toast"><span>' . htmlspecialchars($toast['msg']) . '</span><button onclick="this.parentElement.remove()">×</button></div>';
    unset($_SESSION['toast']);
}
