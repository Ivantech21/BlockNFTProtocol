<?php
/**
 * Tests for BlockNFTProtocol
 */

use PHPUnit\Framework\TestCase;
use Blocknftprotocol\Blocknftprotocol;

class BlocknftprotocolTest extends TestCase {
    private Blocknftprotocol $instance;

    protected function setUp(): void {
        $this->instance = new Blocknftprotocol(['verbose' => false]);
    }

    public function testCanCreateInstance(): void {
        $this->assertInstanceOf(Blocknftprotocol::class, $this->instance);
    }

    public function testExecuteReturnsSuccess(): void {
        $result = $this->instance->execute();
        $this->assertTrue($result['success']);
        $this->assertArrayHasKey('message', $result);
    }
}
