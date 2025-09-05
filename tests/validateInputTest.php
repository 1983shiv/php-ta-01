<?php 

use PHPUnit\Framework\TestCase;


// If not using Composer autoload, require the class file directly:
require_once __DIR__ . '/../src/ValidateInput.php';

class ValidateInputTest extends TestCase{
    public function testValidateInput(){
        $validator = new ValidateInput();
        $this->assertTrue($validator->validate("johndoe", "johndoe@example.com"));
    }
    // 1. make declaration
    // 2. define the business logic
    // 3. make the assertion to test the logic

}