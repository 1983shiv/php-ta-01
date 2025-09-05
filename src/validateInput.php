<?php

class ValidateInput{
    public function validate($username, $email) : bool | string {
        if (empty($username) || empty($email)) {
            throw new Exception("Username and Email are required.");
        } else {
            return true;
        }
    }
}