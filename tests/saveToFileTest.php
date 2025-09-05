<?php 

use PHPUnit\Framework\TestCase;

class Save_to_fileTest extends TestCase{
    public function testSave(){
        $saver = new Save_to_file();
        $saver->save("johndoe", "johndoe@example.com");

        // $this->assertNotSameSize()
    }
}