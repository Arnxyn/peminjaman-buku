<?php
// config/functions.php

// Function to check if user is logged in
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

// Function to check if user is an admin
function isAdmin() {
    return isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin';
}

// Function to redirect
function redirect($url) {
    header("Location: $url");
    exit;
}

// Function to safely output HTML
function h($text) {
    return htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
}
?>
