<?php 

class Save_to_file{
    public function save($username, $email){
        file_put_contents('users.txt', "$username,$email\n", FILE_APPEND);
    }
}