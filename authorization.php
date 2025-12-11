<?php

// Setting up the authorization for admin access to the site
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Creating a function to see if there is a user logged in
function are_logged_in(): bool {
    return isset($_SESSION['user']);
}

// Function to check who is the current user logged in
function current_user() {
    return $_SESSION['user'] ?? null;
}

// Function to check if an account has admin privelege
function check_admin(): bool {
    return isset($_SESSION['user']) && $_SESSION['user']['role'] === 'admin';
}

// Function for requiring a login in order to see certain aspects of the site
function login_require() {
    if (!are_logged_in()) {
        header('Location: login.php');
        exit;
    }
}

// Function for requiring an admin account in order to see the database
function admin_require() {
    if (!check_admin()) {
        header('Location: index.php');
        exit;
    }
}