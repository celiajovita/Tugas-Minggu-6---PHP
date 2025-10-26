<?php
// Data login benar
$valid_username = 'celiajc';
$valid_password = 'celi565';

// Ambil input dari form
$username = $_POST['username'] ?? '';
$password = $_POST['password'] ?? '';

// Cek login
if ($username === $valid_username && $password === $valid_password) {
    // Redirect ke login.html dengan pesan sukses
    header("Location: login.html?pesan=benar");
    exit;
} else {
    // Redirect ke login.html dengan pesan error
    header("Location: login.html?pesan=salah");
    exit;
}
?>