<?php 

class Email_confirmation{
    public function send($username, $email): void{
        $subject = "Welcome to Our Platform!";
        $message = "Hi $username, thanks for registering.";
        $headers = "From: no-reply@example.com";

        mail($email, $subject, $message, $headers);
    }
}