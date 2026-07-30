<?php
/**
 * Tests for DataStream
 */

use PHPUnit\Framework\TestCase;
use Datastream\Datastream;

class DatastreamTest extends TestCase {
    private Datastream $instance;

    protected function setUp(): void {
        $this->instance = new Datastream(['verbose' => false]);
    }

    public function testCanCreateInstance(): void {
        $this->assertInstanceOf(Datastream::class, $this->instance);
    }

    public function testExecuteReturnsSuccess(): void {
        $result = $this->instance->execute();
        $this->assertTrue($result['success']);
        $this->assertArrayHasKey('message', $result);
    }
}
