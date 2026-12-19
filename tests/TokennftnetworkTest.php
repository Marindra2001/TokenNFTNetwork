<?php
/**
 * Tests for TokenNFTNetwork
 */

use PHPUnit\Framework\TestCase;
use Tokennftnetwork\Tokennftnetwork;

class TokennftnetworkTest extends TestCase {
    private Tokennftnetwork $instance;

    protected function setUp(): void {
        $this->instance = new Tokennftnetwork(['verbose' => false]);
    }

    public function testCanCreateInstance(): void {
        $this->assertInstanceOf(Tokennftnetwork::class, $this->instance);
    }

    public function testExecuteReturnsSuccess(): void {
        $result = $this->instance->execute();
        $this->assertTrue($result['success']);
        $this->assertArrayHasKey('message', $result);
    }
}
