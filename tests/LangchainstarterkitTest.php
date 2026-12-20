<?php
/**
 * Tests for langchainstarterkit
 */

use PHPUnit\Framework\TestCase;
use Langchainstarterkit\Langchainstarterkit;

class LangchainstarterkitTest extends TestCase {
    private Langchainstarterkit $instance;

    protected function setUp(): void {
        $this->instance = new Langchainstarterkit(['verbose' => false]);
    }

    public function testCanCreateInstance(): void {
        $this->assertInstanceOf(Langchainstarterkit::class, $this->instance);
    }

    public function testExecuteReturnsSuccess(): void {
        $result = $this->instance->execute();
        $this->assertTrue($result['success']);
        $this->assertArrayHasKey('message', $result);
    }
}
