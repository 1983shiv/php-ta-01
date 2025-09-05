<?php

function registerUser($username, $email) {
    if (empty($username) || empty($email)) {
        throw new Exception("Username and Email are required.");
    }

    // Save user to "database"
    file_put_contents('users.txt', "$username,$email\n", FILE_APPEND);

    // Send confirmation email
    $subject = "Welcome to Our Platform!";
    $message = "Hi $username, thanks for registering.";
    $headers = "From: no-reply@example.com";

    mail($email, $subject, $message, $headers);
}

try {
    registerUser('john_doe', 'john@example.com');
    echo "User registered successfully.";
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
