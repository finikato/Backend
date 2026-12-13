<?php
namespace Tests;

use PHPUnit\Framework\TestCase;
use Models\Fixture;
use Core\Database;

class FixtureTest extends TestCase {
    protected function setUp(): void {
        // Очищаем таблицу перед каждым тестом
        Database::getConnection()->query("TRUNCATE TABLE fixtures");
    }

    public function testGenerateCreates60Records(): void {
        $count = Fixture::generate(60);
        $this->assertEquals(60, $count);

        $stats = Fixture::getStats();
        $this->assertEquals(60, $stats['total']);
    }

    public function testEmailsAreUnique(): void {
        Fixture::generate(60);
        $db = Database::getConnection();
        $result = $db->query("SELECT COUNT(DISTINCT email) c FROM fixtures")->fetch_assoc();
        $this->assertEquals(60, (int)$result['c']);
    }

    public function testAmountInRange(): void {
        Fixture::generate(10);
        $db = Database::getConnection();
        $result = $db->query("SELECT MIN(amount) mn, MAX(amount) mx FROM fixtures")->fetch_assoc();
        $this->assertGreaterThanOrEqual(100, (float)$result['mn']);
        $this->assertLessThanOrEqual(100000, (float)$result['mx']);
    }
}