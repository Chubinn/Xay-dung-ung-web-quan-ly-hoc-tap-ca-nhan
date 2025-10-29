<?php
// logout.php - entry point for logging out users (used by menu link)
require_once __DIR__ . '/functions/auth.php';

// Redirect to the login page after logout (index.php in project root)
logout('index.php');
