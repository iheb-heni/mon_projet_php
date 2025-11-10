<?php
return [
    // Database configuration
    'db_host' => 'localhost',
    'db_name' => 'your_database',
    'db_user' => 'your_username',
    'db_pass' => 'your_password',

    // Application configuration
    'app_name' => 'Mon Projet PHP',
    'app_url' => 'http://localhost:8000',
    'app_env' => 'development',

    // Security
    'session_lifetime' => 3600,
    'csrf_token_lifetime' => 1800,
    'password_min_length' => 8,
    'password_requires_special' => false,
    'password_requires_number' => false,
    'max_login_attempts' => 5,
    'login_timeout' => 900,

    // File upload
    'upload_max_size' => 5242880, // 5MB
    'allowed_file_types' => ['jpg', 'jpeg', 'png', 'pdf', 'doc', 'docx'],
    'upload_path' => 'storage/uploads',

    // Logging
    'log_path' => 'storage/logs',
    'log_level' => 'ERROR',
    'log_max_files' => 30,

    // Cache
    'cache_enabled' => true,
    'cache_path' => 'storage/cache',
    'cache_lifetime' => 3600,

    // Mail
    'mail_host' => 'smtp.example.com',
    'mail_port' => 587,
    'mail_username' => 'your_email@example.com',
    'mail_password' => 'your_password',
    'mail_encryption' => 'tls',
    'mail_from_address' => 'noreply@example.com',
    'mail_from_name' => 'Mon Projet PHP',
];
?>