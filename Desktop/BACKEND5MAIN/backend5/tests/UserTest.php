<?php
namespace Tests;

use PHPUnit\Framework\TestCase;
use Models\User;
use Core\Database;

class UserTest extends TestCase {
    protected function setUp(): void {
        Database::getConnection()->query("DELETE FROM users WHERE email LIKE 'test_%'");
    }

    public function testCreateAndAuthenticate(): void {
        User::create('Test User', 'test_1@mail.ru', 'pass123');
        
        $user = User::authenticate('test_1@mail.ru', 'pass123');
        $this->assertNotNull($user);
        $this->assertEquals('Test User', $user['name']);
    }

    public function testWrongPasswordReturnsNull(): void {
        User::create('Test User', 'test_2@mail.ru', 'pass123');
        $user = User::authenticate('test_2@mail.ru', 'wrong');
        $this->assertNull($user);
    }

    public function testDuplicateEmailThrows(): void {
        User::create('Test User', 'test_3@mail.ru', 'pass123');
        $this->expectException(\mysqli_sql_exception::class);
        User::create('Another', 'test_3@mail.ru', 'pass456');
    }
}