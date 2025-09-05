<?php 

// Check if the class is already declared
if (!class_exists('Register_user')) {
    class Register_user{
        public function register($username, $email) : string {
            $validator = new ValidateInput();
            $saver = new Save_to_file();
            $emailer = new Email_confirmation();

            try {
                $validator->validate($username, $email);
                $saver->save($username, $email);
                $emailer->send($username, $email);
                return "User registered successfully.";
            } catch (Exception $e) {
                return "Error: " . $e->getMessage();
            }
        }
    }
}

// Instantiate the class and call a method
$user = new Register_user();
$user->register("johndoe", "john@example.com");